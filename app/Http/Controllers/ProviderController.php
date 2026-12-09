<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class ProviderController extends Controller
{
    /**
     * @var list<string>
     */
    protected array $providers = ['google'];

    public function providerRedirect(Request $request, string $provider): RedirectResponse
    {
        $locale = $this->locale($request);

        if (! in_array($provider, $this->providers, true)) {
            return redirect()->route('home', ['locale' => $locale]);
        }

        $request->session()->put('url.intended', url()->previous(route('home', ['locale' => $locale])));

        try {
            return Socialite::driver($provider)->stateless()->redirect();
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('home', ['locale' => $locale])
                ->with('error', __('Unable to connect to :provider. Please try again.', ['provider' => ucfirst($provider)]));
        }
    }

    public function providerCallback(Request $request, string $provider): RedirectResponse
    {
        $locale = $this->locale($request);

        if (! in_array($provider, $this->providers, true)) {
            return redirect()->route('home', ['locale' => $locale]);
        }

        try {
            $socialUser = Socialite::driver($provider)->stateless()->user();
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('home', ['locale' => $locale])
                ->with('error', __('Unable to sign in. Please try again.'));
        }

        $email = $socialUser->getEmail();
        $name = $socialUser->getName() ?: $socialUser->getNickname() ?: __('Learner');

        $user = User::query()
            ->where('provider_name', $provider)
            ->where('provider_id', $socialUser->getId())
            ->first();

        if (! $user && $email) {
            $user = User::query()->where('email', $email)->first();
        }

        $payload = [
            'name' => $name,
            'email' => $email,
            'provider' => $provider,
            'provider_id' => $socialUser->getId(),
            'provider_name' => $provider,
            'provider_token' => $socialUser->token,
            'provider_refresh_token' => $socialUser->refreshToken,
            'email_verified_at' => now(),
        ];

        if ($user) {
            $user->fill($payload);
            $user->save();
        } else {
            $user = User::query()->create($payload);
        }

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return redirect()->intended(route('home', ['locale' => $locale]));
    }

    private function locale(Request $request): string
    {
        $locale = $request->cookie('locale', config('app.locale', 'en'));

        return in_array($locale, ['en', 'ar'], true) ? $locale : config('app.locale', 'en');
    }
}
