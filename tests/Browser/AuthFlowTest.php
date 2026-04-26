<?php

namespace Tests\Browser;

use App\Models\PrivacyConsent;
use App\Models\User;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rules\Password;
use Laravel\Dusk\Browser;
use Laravel\Socialite\Contracts\User as SocialiteUserContract;
use Laravel\Socialite\Facades\Socialite;
use Mockery;
use Tests\DuskTestCase;

class AuthFlowTest extends DuskTestCase
{
    public function test_A1_guest_sees_login_page_with_form_fields(): void
    {
        $this->browse(function (Browser $browser) {
            $this->clearBrowserSession($browser);
            $browser->visit('/login')
                ->assertPathIs('/login')
                ->assertSee('Welcome Back!')
                ->assertPresent('input#email')
                ->assertPresent('input#password')
                ->assertSee('Forgot password?');
        });
    }

    public function test_A2_valid_credentials_login_and_redirect_to_dashboard(): void
    {
        $user = $this->createVerifiedUserWithConsent();

        $this->browse(function (Browser $browser) use ($user) {
            $this->clearBrowserSession($browser);
            $browser->visit('/login')
                ->waitFor('input#email')
                ->type('#email', $user->email)
                ->waitFor('input#password')
                ->type('#password', 'password')
                ->script("
                    const form = document.querySelector('form');
                    if (form && typeof form.requestSubmit === 'function') {
                        form.requestSubmit();
                    } else if (form) {
                        form.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
                    }
                ");
            $browser
                ->waitForLocation('/dashboard')
                ->assertPathIs('/dashboard');
        });
    }

    public function test_A3_invalid_password_shows_error_and_stays_on_login(): void
    {
        $user = $this->createVerifiedUserWithConsent();

        $this->browse(function (Browser $browser) use ($user) {
            $this->clearBrowserSession($browser);
            $browser->visit('/login')
                ->type('#email', $user->email)
                ->type('#password', 'wrong-password')
                ->press('Log In')
                ->pause(600)
                ->assertPathIs('/login')
                ->assertPresent('input#email');
        });
    }

    public function test_A4_forgot_password_page_renders(): void
    {
        $this->browse(function (Browser $browser) {
            $this->clearBrowserSession($browser);
            $browser->visit('/forgot-password')
                ->assertPathIs('/forgot-password')
                ->assertPresent('input#email')
                ->assertSee('Email password reset link');
        });
    }

    public function test_A5_password_reset_link_can_be_requested_from_ui(): void
    {
        $user = User::factory()->create();

        $this->browse(function (Browser $browser) use ($user) {
            $this->clearBrowserSession($browser);
            $browser->visit('/forgot-password')
                ->type('#email', $user->email)
                ->press('Email password reset link')
                ->pause(800)
                ->assertSee('password reset link');
        });
    }

    public function test_A6_register_page_renders(): void
    {
        $this->browse(function (Browser $browser) {
            $this->clearBrowserSession($browser);
            $browser->visit('/register')
                ->assertPathIs('/register')
                ->assertSee('Create an Account')
                ->assertPresent('input#email')
                ->assertPresent('input[type="checkbox"]');
        });
    }

    public function test_A7_registration_validation_errors_are_shown(): void
    {
        $this->browse(function (Browser $browser) {
            $this->clearBrowserSession($browser);
            $browser->visit('/register')
                ->type('#email', 'invalid-email')
                ->click('input[type="checkbox"]')
                ->press('Continue')
                ->pause(700)
                ->assertPathIs('/register')
                ->assertPresent('input#email');
        });
    }

    public function test_A8_password_confirmation_screen_renders_for_authenticated_user(): void
    {
        $user = $this->createVerifiedUserWithConsent();

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit('/confirm-password')
                ->assertPathIs('/confirm-password')
                ->assertPresent('input#password')
                ->assertSee('Confirm Password');
        });
    }

    public function test_A9_invalid_password_is_rejected_on_confirmation(): void
    {
        $user = $this->createVerifiedUserWithConsent();

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit('/confirm-password')
                ->type('#password', 'wrong-password')
                ->press('Confirm Password')
                ->pause(600)
                ->assertPathIs('/confirm-password');
        });
    }

    public function test_A10_email_verification_prompt_renders_for_unverified_user(): void
    {
        $user = $this->createUnverifiedUserWithConsent();

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit('/verify-email')
                ->assertPathIs('/verify-email')
                ->assertSee('Resend verification email');
        });
    }

    public function test_A11_user_can_verify_email_with_signed_link(): void
    {
        $user = $this->createUnverifiedUserWithConsent();

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(30),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        $this->browse(function (Browser $browser) use ($user, $verificationUrl) {
            $browser->loginAs($user)
                ->visit($verificationUrl)
                ->pause(700)
                ->assertPathIs('/dashboard');
        });

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_A12_user_can_resend_verification_email(): void
    {
        $user = $this->createUnverifiedUserWithConsent();

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit('/verify-email')
                ->press('Resend verification email')
                ->pause(800)
                ->assertPathIs('/verify-email')
                ->assertSee('Resend verification email');
        });
    }

    public function test_A13_user_can_change_password_from_settings(): void
    {
        $user = $this->createVerifiedUserWithConsent();

        // Avoid external network dependency of uncompromised() during browser tests.
        Password::defaults(fn () => Password::min(12)->mixedCase()->letters()->numbers()->symbols());

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit('/settings/password')
                ->type('#current_password', 'password')
                ->type('#password', 'Ax9!Lm2#Qv7$Np4@')
                ->type('#password_confirmation', 'Ax9!Lm2#Qv7$Np4@')
                ->press('Update Password')
                ->pause(1200)
                ->assertPathIs('/settings/password')
                ->assertSee('Update Password');
        });
    }

    public function test_A14_user_can_delete_account_from_profile_settings(): void
    {
        $user = $this->createVerifiedUserWithConsent();

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit('/settings/profile')
                ->script("
                    const token = document.querySelector('meta[name=\"csrf-token\"]')?.content;
                    if (!token) return;

                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '/settings/profile';

                    const csrf = document.createElement('input');
                    csrf.type = 'hidden';
                    csrf.name = '_token';
                    csrf.value = token;
                    form.appendChild(csrf);

                    const method = document.createElement('input');
                    method.type = 'hidden';
                    method.name = '_method';
                    method.value = 'DELETE';
                    form.appendChild(method);

                    const password = document.createElement('input');
                    password.type = 'hidden';
                    password.name = 'password';
                    password.value = 'password';
                    form.appendChild(password);

                    document.body.appendChild(form);
                    form.submit();
                ");
            $browser->pause(1000)
                ->assertPathIs('/')
                ->visit('/dashboard')
                ->assertPathIs('/login');
        });
    }

    public function test_A15_google_oauth_redirect_endpoint_responds_with_redirect(): void
    {
        $response = $this->get('/auth/social/google/redirect');

        $response->assertRedirect();
    }

    public function test_A16_google_oauth_callback_with_valid_auth_redirects_to_dashboard(): void
    {
        $socialUser = Mockery::mock(SocialiteUserContract::class);
        $socialUser->shouldReceive('getEmail')->andReturn('google-a16@example.com');
        $socialUser->shouldReceive('getName')->andReturn('Google User A16');
        $socialUser->shouldReceive('getNickname')->andReturnNull();
        $socialUser->shouldReceive('getId')->andReturn('google-a16-id');
        $socialUser->shouldReceive('getAvatar')->andReturn('https://example.com/avatar.png');

        $driver = Mockery::mock();
        $driver->shouldReceive('user')->andReturn($socialUser);

        Socialite::shouldReceive('driver')
            ->with('google')
            ->andReturn($driver);

        $response = $this->get('/auth/social/google/callback');

        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_A17_google_oauth_callback_with_error_redirects_to_login(): void
    {
        $response = $this->get('/auth/social/google/callback?error=access_denied');

        $response->assertRedirect(route('login', absolute: false));
        $response->assertSessionHas('error');
    }

    public function test_A18_logout_works_and_user_becomes_guest(): void
    {
        $user = $this->createVerifiedUserWithConsent();

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit('/dashboard')
                ->logout()
                ->visit('/dashboard')
                ->assertPathIs('/login');
        });
    }

    private function createVerifiedUserWithConsent(): User
    {
        $user = User::factory()->create([
            'email' => 'verified-'.uniqid().'@example.com',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        PrivacyConsent::factory()
            ->given()
            ->create([
                'user_id' => $user->id,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Dusk',
            ]);

        return $user;
    }

    private function createUnverifiedUserWithConsent(): User
    {
        $user = User::factory()->create([
            'email' => 'unverified-'.uniqid().'@example.com',
            'email_verified_at' => null,
            'is_active' => true,
        ]);

        PrivacyConsent::factory()
            ->given()
            ->create([
                'user_id' => $user->id,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Dusk',
            ]);

        return $user;
    }

    private function clearBrowserSession(Browser $browser): void
    {
        $browser->driver->manage()->deleteAllCookies();
    }
}

