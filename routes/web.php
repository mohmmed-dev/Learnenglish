<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\InstallController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TranslationController;
use App\Livewire\Admin\ManageCategories;
use App\Livewire\Admin\ManageLessons;
use App\Livewire\Admin\ManagePlaylists;
use App\Livewire\Admin\ManageTags;
use App\Livewire\Admin\ManageUsers;
use App\Livewire\MyFlashcards;
use Illuminate\Support\Facades\Route;

// Language switching
Route::get('set-locale/{locale}', LanguageController::class)
    ->where(['locale' => 'ar|en|es|pt'])
    ->name('set.locale');
Route::get('sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('sitemap', [SitemapController::class, 'index']);
Route::get('sitemaps/static.xml', [SitemapController::class, 'static'])->name('sitemap.static');
Route::get('sitemaps/lessons-{page}.xml', [SitemapController::class, 'lessons'])->whereNumber('page')->name('sitemap.lessons');
Route::get('sitemaps/playlists.xml', [SitemapController::class, 'playlists'])->name('sitemap.playlists');
Route::get('sitemaps/categories.xml', [SitemapController::class, 'categories'])->name('sitemap.categories');

Route::view('offline', 'offline')->name('offline');
Route::get('install', [InstallController::class, 'show'])->name('install.root');

Route::get('/', function () {
    return redirect()->to(app()->getLocale());
});

// Social Auth
Route::get('auth/{provider}/redirect', [ProviderController::class, 'providerRedirect'])
    ->name('provider.redirect');
Route::get('auth/{provider}/callback', [ProviderController::class, 'providerCallback']);
Route::post('logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->back();
})->name('logout');

// Admin Panel
Route::prefix('admin')
    ->middleware(['web', 'admin'])
    ->name('admin.')
    ->group(function () {
        Route::get('/', function () {
            return redirect()->route('admin.lessons');
        })->name('index');

        Route::get('/lessons', ManageLessons::class)->name('lessons');
        Route::get('/categories', ManageCategories::class)->name('categories');
        Route::get('/playlists', ManagePlaylists::class)->name('playlists');
        Route::get('/tags', ManageTags::class)->name('tags');
        Route::get('/users', ManageUsers::class)->name('users');
    });

// App Frontend Routes
Route::prefix('{locale}')
    ->where(['locale' => 'ar|en|es|pt'])
    ->group(function () {
        Route::get('/', HomeController::class)->name('home');

        // Install App (PWA guide)
        Route::get('install', [InstallController::class, 'show'])->name('install');

        // Lessons
        Route::get('lessons', [LessonController::class, 'index'])->name('lessons.index');
        Route::get('lesson/{slug}', [LessonController::class, 'show'])->name('lessons.show');
        Route::get('lesson-alias/{slug}', [LessonController::class, 'show'])->name('lesson.show');
        Route::get('lesson/{slug}/quiz', [LessonController::class, 'quiz'])->name('lessons.quiz');
        Route::get('lesson-alias/{slug}/quiz', [LessonController::class, 'quiz'])->name('lesson.quiz');

        // Playlists
        Route::get('playlists', [PlaylistController::class, 'index'])->name('playlists.index');
        Route::get('playlist/{slug}', [PlaylistController::class, 'show'])->name('playlists.show');
        Route::get('playlist-alias/{slug}', [PlaylistController::class, 'show'])->name('playlist.show');

        // Categories
        Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('category/{slug}', [CategoryController::class, 'show'])->name('categories.show');
        Route::get('category-alias/{slug}', [CategoryController::class, 'show'])->name('category.show');
        // Info Routes
        Route::get('/privacy-policy', [InfoController::class, 'privacyPolicy'])->name('privacy.policy');
        Route::get('/terms-of-use', [InfoController::class, 'termsOfUse'])->name('terms.of.use');
        Route::get('/contact-us', [InfoController::class, 'contactUs'])->name('contact.us');
        Route::post('/contact-us', [InfoController::class, 'handleContact'])->name('contact.submit');

        // Settings
        Route::get('/settings', [SettingsController::class, 'show'])->name('settings.show');
        Route::middleware('auth')->group(function () {
            Route::patch('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile.update');
            Route::delete('/settings/account', [SettingsController::class, 'destroyAccount'])->name('settings.account.destroy');
        });

        // Translation API
        Route::post('translate', [TranslationController::class, 'translate'])
            ->name('translate')
            ->middleware('throttle:30,1');

        // Flashcards (Carts)
        Route::middleware('auth')->group(function () {
            Route::post('carts', [CartController::class, 'store'])->name('carts.store');
            Route::delete('carts/{cart}', [CartController::class, 'destroy'])->name('carts.destroy');
            Route::get('my-flashcards', MyFlashcards::class)->name('carts.index');
        });
    });
