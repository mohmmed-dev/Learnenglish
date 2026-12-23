/**
 * LearnEnglishAudio - Global UI behavior
 * --------------------------------------
 * This file centralizes client-side UX behavior that was previously inline in the layout:
 * - Theme preference (system / light / dark)
 * - PWA standalone detection (used to hide footer in app mode)
 * - Global loading indicator for navigation / Livewire requests
 * - Online/offline status banner
 * - Notification permission handling
 *
 * Keep this file small and dependency-free (no heavy libraries) for fast loading.
 */

const App = {
  config() {
    return window.AppConfig || {};
  },

  t(key, fallback = '') {
    const messages = this.config().messages || {};
    return typeof messages[key] === 'string' ? messages[key] : fallback;
  },

  /* ------------------------------------------
   * Theme
   * ------------------------------------------ */
  resolveTheme(preference) {
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    return preference === 'system' ? (prefersDark ? 'dark' : 'light') : preference;
  },

  applyThemePreference(preference) {
    const next = ['light', 'dark', 'system'].includes(preference) ? preference : 'system';
    const resolved = this.resolveTheme(next);

    localStorage.setItem('theme-preference', next);
    localStorage.setItem('theme', resolved);
    document.documentElement.setAttribute('data-theme-preference', next);
    document.documentElement.setAttribute('data-theme', resolved);
    document.documentElement.classList.toggle('dark', resolved === 'dark');

    // Update settings page buttons state (if present)
    document.querySelectorAll('[data-theme-choice]').forEach((el) => {
      const active = el.getAttribute('data-theme-choice') === next;
      el.classList.toggle('btn-primary', active);
      el.classList.toggle('btn-outline', !active);
      el.setAttribute('aria-pressed', active ? 'true' : 'false');
    });

    // Keep legacy daisyUI theme-controller checkboxes in sync
    document.querySelectorAll('.theme-controller').forEach((controller) => {
      controller.checked = resolved === 'dark';
    });
  },

  toggleTheme() {
    const current = localStorage.getItem('theme-preference') || 'system';
    const resolved = this.resolveTheme(current);
    this.applyThemePreference(resolved === 'dark' ? 'light' : 'dark');
  },

  initTheme() {
    window.applyThemePreference = (pref) => this.applyThemePreference(pref);
    window.toggleTheme = () => this.toggleTheme();

    // Apply saved preference on load
    this.applyThemePreference(localStorage.getItem('theme-preference') || 'system');

    // Follow device theme changes only when preference is "system"
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener?.('change', () => {
      if ((localStorage.getItem('theme-preference') || 'system') === 'system') {
        this.applyThemePreference('system');
      }
    });
  },

  /* ------------------------------------------
   * PWA standalone mode
   * Used to hide footer / adjust UI in installed app mode.
   * ------------------------------------------ */
  isStandalone() {
    return window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
  },

  initPwaMode() {
    const sync = () => document.documentElement.classList.toggle('is-pwa', this.isStandalone());
    sync();
    window.matchMedia('(display-mode: standalone)').addEventListener?.('change', sync);
  },

  /* ------------------------------------------
   * Global loading indicator
   * ------------------------------------------ */
  initLoadingBar() {
    const bar = document.getElementById('app-loading-bar');
    if (!bar) return;

    let timer;
    const start = () => {
      clearTimeout(timer);
      bar.style.width = '18%';
      bar.classList.add('active');
      requestAnimationFrame(() => { bar.style.width = '72%'; });
    };
    const done = () => {
      bar.style.width = '100%';
      timer = setTimeout(() => {
        bar.classList.remove('active');
        bar.style.width = '0';
      }, 220);
    };

    // Normal browser navigations
    window.addEventListener('beforeunload', start);
    window.addEventListener('pageshow', done);

    // Form submissions (except new-tab forms)
    document.addEventListener('submit', (e) => {
      if (e.target && e.target.target === '_blank') return;
      start();
    }, true);

    // Livewire request/navigation hooks
    document.addEventListener('livewire:init', () => {
      if (!window.Livewire || !window.Livewire.hook) return;
      window.Livewire.hook('request', ({ respond, fail }) => {
        start();
        respond(() => done());
        fail(() => done());
      });
      window.Livewire.hook('navigate', ({ succeed, fail }) => {
        start();
        succeed(() => done());
        fail(() => done());
      });
    });
  },

  /* ------------------------------------------
   * Network status banner
   * ------------------------------------------ */
  initNetworkStatus() {
    const wrap = document.getElementById('network-status');
    const inner = document.getElementById('network-status-inner');
    if (!wrap || !inner) return;

    let hideTimer;
    const show = (message, online) => {
      clearTimeout(hideTimer);
      inner.textContent = message;
      inner.className = 'mx-auto max-w-md rounded-2xl px-4 py-3 text-sm font-semibold shadow-lg backdrop-blur text-center ' +
        (online ? 'bg-emerald-600 text-white' : 'bg-amber-500 text-white');
      wrap.classList.remove('hidden');
      if (online) hideTimer = setTimeout(() => wrap.classList.add('hidden'), 2200);
    };

    window.addEventListener('offline', () => show(this.t('offline', 'You are offline.'), false));
    window.addEventListener('online', () => show(this.t('online', 'Back online.'), true));

    if (!navigator.onLine) show(this.t('offline', 'You are offline.'), false);
  },

  /* ------------------------------------------
   * Notifications
   * ------------------------------------------ */
  initNotifications() {
    const buttons = () => document.querySelectorAll('[data-notification-toggle]');
    const supported = 'Notification' in window && 'serviceWorker' in navigator;

    const labelForPermission = (permission) => {
      if (!supported) return this.t('notifications_unsupported', 'Notifications not supported');
      if (permission === 'granted') return this.t('notifications_enabled', 'Notifications enabled');
      if (permission === 'denied') return this.t('notifications_blocked', 'Notifications blocked');
      return this.t('notifications_enable', 'Enable notifications');
    };

    const refresh = () => {
      const text = labelForPermission(supported ? Notification.permission : 'unsupported');
      buttons().forEach((btn) => {
        btn.textContent = text;
        btn.disabled = !supported || Notification.permission === 'denied';
        btn.classList.toggle('opacity-50', btn.disabled);
        btn.classList.toggle('cursor-not-allowed', btn.disabled);
      });
    };

    const enableNotifications = async () => {
      if (!supported) return;
      const permission = await Notification.requestPermission();
      refresh();
      if (permission !== 'granted') return;

      const registration = await navigator.serviceWorker.ready;
      if (registration?.showNotification) {
        await registration.showNotification(this.config().appName || 'Learn English Audio', {
          body: this.t('notifications_enabled_body', 'Notifications are enabled.'),
          icon: '/logo.png',
          badge: '/logo.png',
          tag: 'notifications-enabled'
        });
      }
    };

    document.addEventListener('click', (event) => {
      const btn = event.target.closest('[data-notification-toggle]');
      if (!btn) return;
      event.preventDefault();
      enableNotifications();
    });

    refresh();
  },

  init() {
    this.initPwaMode();
    this.initTheme();
    this.initLoadingBar();
    this.initNetworkStatus();
    this.initNotifications();
  }
};

document.addEventListener('DOMContentLoaded', () => App.init());
