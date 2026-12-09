<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class SocialAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_google_callback_logs_user_in_and_persists_session(): void
    {
        $socialiteUser = Mockery::mock(SocialiteUser::class);
        $socialiteUser->shouldReceive('getId')->andReturn('google-123');
        $socialiteUser->shouldReceive('getName')->andReturn('Test User');
        $socialiteUser->shouldReceive('getNickname')->andReturn(null);
        $socialiteUser->shouldReceive('getEmail')->andReturn('test@example.com');
        $socialiteUser->token = 'token-123';
        $socialiteUser->refreshToken = 'refresh-123';

        Socialite::shouldReceive('driver')->with('google')->andReturnSelf();
        Socialite::shouldReceive('stateless')->andReturnSelf();
        Socialite::shouldReceive('user')->andReturn($socialiteUser);

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('home', ['locale' => 'en']));
        $this->assertAuthenticated();

        $user = User::where('email', 'test@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('google', $user->provider_name);
        $this->assertSame('google-123', $user->provider_id);

        $this->get('/en')->assertOk();
        $this->assertAuthenticatedAs($user);
    }

    public function test_google_callback_links_existing_email_account(): void
    {
        $existing = User::factory()->create([
            'email' => 'test@example.com',
            'provider_name' => null,
            'provider_id' => null,
        ]);

        $socialiteUser = Mockery::mock(SocialiteUser::class);
        $socialiteUser->shouldReceive('getId')->andReturn('google-999');
        $socialiteUser->shouldReceive('getName')->andReturn('Test User');
        $socialiteUser->shouldReceive('getNickname')->andReturn(null);
        $socialiteUser->shouldReceive('getEmail')->andReturn('test@example.com');
        $socialiteUser->token = 'token-999';
        $socialiteUser->refreshToken = 'refresh-999';

        Socialite::shouldReceive('driver')->with('google')->andReturnSelf();
        Socialite::shouldReceive('stateless')->andReturnSelf();
        Socialite::shouldReceive('user')->andReturn($socialiteUser);

        $this->get('/auth/google/callback')->assertRedirect(route('home', ['locale' => 'en']));

        $this->assertAuthenticatedAs($existing);
        $existing->refresh();
        $this->assertSame('google', $existing->provider_name);
        $this->assertSame('google-999', $existing->provider_id);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_failed_google_callback_redirects_home_without_authenticating(): void
    {
        Socialite::shouldReceive('driver')->with('google')->andReturnSelf();
        Socialite::shouldReceive('stateless')->andReturnSelf();
        Socialite::shouldReceive('user')->andThrow(new \RuntimeException('State mismatch'));

        $this->get('/auth/google/callback')
            ->assertRedirect(route('home', ['locale' => 'en']))
            ->assertSessionHas('error');

        $this->assertGuest();
    }
}
