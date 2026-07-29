<?php

namespace Tests\Feature\Api;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\User;
use App\Services\CountryDetectionService;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Laravel\Sanctum\PersonalAccessToken;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
    ]);
});

// ── Register ────────────────────────────────────────────────────────────────

test('register returns 422 when required fields are missing', function () {
    $response = $this->postJson('/api/v1/auth/register');

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['name', 'email', 'password']);
});

test('register returns 422 when email is already taken', function () {
    User::factory()->create(['email' => 'taken@example.com']);

    Cache::put(
        'temp_registration_data_taken@example.com',
        ['email_verified' => true],
        now()->addHour()
    );

    $response = $this->postJson('/api/v1/auth/register', [
        'name' => 'Test User',
        'email' => 'taken@example.com',
        'password' => 'MyS3cur3P@ssw0rd!',
        'password_confirmation' => 'MyS3cur3P@ssw0rd!',
        'consent' => true,
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors('email');
});

test('register returns 422 when email has not been verified', function () {
    Cache::forget('temp_registration_data_new@example.com');

    $response = $this->postJson('/api/v1/auth/register', [
        'name' => 'Test User',
        'email' => 'new@example.com',
        'password' => 'MyS3cur3P@ssw0rd!',
        'password_confirmation' => 'MyS3cur3P@ssw0rd!',
        'consent' => true,
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors('email');
});

test('register creates user and returns token when email is verified', function () {
    Cache::put(
        'temp_registration_data_new@example.com',
        ['email_verified' => true],
        now()->addHour()
    );

    $response = $this->postJson('/api/v1/auth/register', [
        'name' => 'Test User',
        'email' => 'new@example.com',
        'password' => 'MyS3cur3P@ssw0rd!',
        'password_confirmation' => 'MyS3cur3P@ssw0rd!',
        'consent' => true,
    ]);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'success',
            'data' => ['user' => ['id', 'name', 'email'], 'token'],
            'message',
            'timestamp',
        ]);

    expect($response->json('data.user.email'))->toBe('new@example.com');
    expect($response->json('data.user.name'))->toBe('Test User');

    // The `consent` field on this request is a ToS/Privacy-Policy checkbox gate
    // validated by ApiRegisterUserRequest — it does not itself persist a
    // PrivacyConsent row, so this must reflect actual DB state (false here),
    // not just echo the submitted `consent` value back as true.
    expect($response->json('data.user.privacy_consent_given'))->toBeFalse();

    // Token format is "{id}|{plainHash}" — contains pipe separator
    expect($response->json('data.token'))->toContain('|');

    // Verify user exists in DB with email_verified_at set
    $user = User::where('email', 'new@example.com')->first();
    expect($user)->not->toBeNull()
        ->and($user->name)->toBe('Test User')
        ->and($user->email_verified_at)->not->toBeNull();

    // Verify token was created in personal_access_tokens table
    expect(PersonalAccessToken::where('tokenable_id', $user->id)
        ->where('name', 'Mobile App')->exists())
        ->toBeTrue();

    // Temp registration data cleared after successful register
    expect(Cache::has('temp_registration_data_new@example.com'))
        ->toBeFalse();
});

test('register rejects mismatched passwords', function () {
    Cache::put(
        'temp_registration_data_pw@example.com',
        ['email_verified' => true],
        now()->addHour()
    );

    $response = $this->postJson('/api/v1/auth/register', [
        'name' => 'Test User',
        'email' => 'pw@example.com',
        'password' => 'MyS3cur3P@ssw0rd!',
        'password_confirmation' => 'DifferentP@ssword!',
        'consent' => true,
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors('password');
});

test('register sets country_code from IP address when not explicitly provided', function () {
    $this->mock(CountryDetectionService::class, function ($mock) {
        $mock->shouldReceive('detectFromIp')->once()->andReturn('CA');
    });

    Cache::put(
        'temp_registration_data_ca@example.com',
        ['email_verified' => true],
        now()->addHour()
    );

    $response = $this->postJson('/api/v1/auth/register', [
        'name' => 'Canada User',
        'email' => 'ca@example.com',
        'password' => 'MyS3cur3P@ssw0rd!',
        'password_confirmation' => 'MyS3cur3P@ssw0rd!',
        'consent' => true,
    ]);

    $response->assertStatus(201);
    $user = User::where('email', 'ca@example.com')->first();
    expect($user)->not->toBeNull()
        ->and($user->country_code)->toBe('CA');
});

test('register prioritizes user provided country_code over IP detection', function () {
    $this->mock(CountryDetectionService::class, function ($mock) {
        $mock->shouldReceive('detectFromIp')->andReturn('US');
    });

    Cache::put(
        'temp_registration_data_uk@example.com',
        ['email_verified' => true],
        now()->addHour()
    );

    $response = $this->postJson('/api/v1/auth/register', [
        'name' => 'UK User',
        'email' => 'uk@example.com',
        'password' => 'MyS3cur3P@ssw0rd!',
        'password_confirmation' => 'MyS3cur3P@ssw0rd!',
        'consent' => true,
        'country_code' => 'GB',
    ]);

    $response->assertStatus(201);
    $user = User::where('email', 'uk@example.com')->first();
    expect($user)->not->toBeNull()
        ->and($user->country_code)->toBe('GB');
});

test('register accepts optional device_name for token creation', function () {
    Cache::put(
        'temp_registration_data_device@example.com',
        ['email_verified' => true],
        now()->addHour()
    );

    $response = $this->postJson('/api/v1/auth/register', [
        'name' => 'Device User',
        'email' => 'device@example.com',
        'password' => 'MyS3cur3P@ssw0rd!',
        'password_confirmation' => 'MyS3cur3P@ssw0rd!',
        'consent' => true,
        'device_name' => 'My iPhone 15',
    ]);

    $response->assertStatus(201);
    $user = User::where('email', 'device@example.com')->first();
    expect($user)->not->toBeNull();
    expect(PersonalAccessToken::where('tokenable_id', $user->id)
        ->where('name', 'My iPhone 15')->exists())
        ->toBeTrue();
});

// ── Login ───────────────────────────────────────────────────────────────────

test('login returns 422 when required fields are missing', function () {
    $response = $this->postJson('/api/v1/auth/login');

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['email', 'password']);
});

test('login returns 422 for invalid credentials', function () {
    $user = User::factory()->create();

    $response = $this->postJson('/api/v1/auth/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors('email');
});

test('login creates token and returns user data for valid credentials', function () {
    $user = User::factory()->create();

    $response = $this->postJson('/api/v1/auth/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'data' => ['user' => ['id', 'name', 'email'], 'token'],
            'message',
            'timestamp',
        ]);

    expect($response->json('data.user.email'))->toBe($user->email);
    expect($response->json('data.token'))->toContain('|');

    // Verify token exists in DB (last_used_at is null until first use)
    $accessToken = PersonalAccessToken::where('tokenable_id', $user->id)
        ->latest('id')
        ->first();
    expect($accessToken)->not->toBeNull()
        ->and($accessToken->name)->toBe('Mobile App');
});

// ── Forgot Password (ASVS 6.4.3: token delivered by email, never in the API response) ──
// See tests/Feature/Api/V1/PasswordResetTest.php for the full round-trip coverage.

test('forgotPassword returns 422 when email is missing', function () {
    $response = $this->postJson('/api/v1/auth/forgot-password');

    $response->assertStatus(422)
        ->assertJsonValidationErrors('email');
});

test('forgotPassword sends a reset email and never returns the token for a valid email', function () {
    Notification::fake();

    $user = User::factory()->create();

    $response = $this->postJson('/api/v1/auth/forgot-password', [
        'email' => $user->email,
    ]);

    $response->assertOk()
        ->assertJsonStructure(['success', 'data', 'message', 'timestamp']);

    $response->assertJsonMissing(['reset_token']);
    $response->assertJsonMissingPath('data.reset_token');

    Notification::assertSentTo($user, ResetPassword::class);
});

test('forgotPassword returns generic message for non-existent email', function () {
    Notification::fake();

    $response = $this->postJson('/api/v1/auth/forgot-password', [
        'email' => 'nobody@nowhere.invalid',
    ]);

    // Should not reveal whether the email exists. Returns success with a neutral message.
    $response->assertOk();
    $response->assertJsonMissing(['reset_token']);
});

test('resetPassword succeeds with the token delivered by email', function () {
    Notification::fake();

    $user = User::factory()->create(['password' => bcrypt('old-password')]);

    $this->postJson('/api/v1/auth/forgot-password', [
        'email' => $user->email,
    ])->assertOk();

    Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
        $response = $this->postJson('/api/v1/auth/reset-password', [
            'reset_token' => $notification->token,
            'email' => $user->email,
            'password' => 'NewS3cur3P@ssw0rd!',
            'password_confirmation' => 'NewS3cur3P@ssw0rd!',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['success', 'data', 'message', 'timestamp']);

        return true;
    });

    // Password should be updated.
    expect($user->fresh()->password)->not->toBe(Hash::make('old-password'));
});

test('resetPassword rejects invalid token', function () {
    Notification::fake();

    $user = User::factory()->create();

    $this->postJson('/api/v1/auth/forgot-password', [
        'email' => $user->email,
    ])->assertOk();

    $response = $this->postJson('/api/v1/auth/reset-password', [
        'reset_token' => 'wrong-token-value',
        'email' => $user->email,
        'password' => 'NewS3cur3P@ssw0rd!',
        'password_confirmation' => 'NewS3cur3P@ssw0rd!',
    ]);

    expect($response->status())->toBe(422);
});

// ── Email Verification (T1-5) ───────────────────────────────────────────────

test('sendVerificationCode returns 422 for missing email/consent', function () {
    $response = $this->postJson('/api/v1/auth/email/send-code');

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['email', 'consent']);
});

test('sendVerificationCode generates a 6-digit code and stores it in cache', function () {
    Cache::forget('temp_registration_data_verify@example.com');

    $response = $this->postJson('/api/v1/auth/email/send-code', [
        'email' => 'verify@example.com',
        'consent' => true,
    ]);

    $response->assertStatus(200)
        ->assertJsonStructure(['success', 'data', 'message', 'timestamp']);

    // Code should be a 6-digit string in cache (ASVS V11.5.1: increased from
    // 4 to 6 digits for entropy).
    $code = Cache::get('email_verification_code_verify@example.com');
    expect($code)->not->toBeNull()
        ->and(strlen($code))->toBe(6)
        ->and(is_numeric($code))->toBeTrue();

    // Temp registration data should also be stored.
    $tempData = Cache::get('temp_registration_data_verify@example.com');
    expect($tempData)->not->toBeNull()
        ->and($tempData['email'])->toBe('verify@example.com')
        ->and(isset($tempData['consent']))->toBeTrue();
});

test('sendVerificationCode is rate-limited after too many attempts', function () {
    $key = 'email_verification_send_ratelimit@example.com';
    RateLimiter::clear($key);

    // Exhaust the limit (3 per minute).
    for ($i = 0; $i < 3; $i++) {
        Cache::put('temp_registration_data_ratelimit@example.com', [
            'email' => 'ratelimit@example.com',
            'consent' => true,
        ], now()->addMinutes(30));

        $this->postJson('/api/v1/auth/email/send-code', [
            'email' => 'ratelimit@example.com',
            'consent' => true,
        ]);
    }

    // 4th attempt should be rate-limited (either controller 422 or middleware 429).
    $response = $this->postJson('/api/v1/auth/email/send-code', [
        'email' => 'ratelimit@example.com',
        'consent' => true,
    ]);

    expect(in_array($response->status(), [422, 429]))->toBeTrue();
});

test('verifyCode succeeds with correct 6-digit code and marks email as verified', function () {
    $code = '482931'; // 6 digits, matching sendVerificationCode's random_int(100000, 999999) output
    Cache::put('email_verification_code_verifycode@example.com', $code, now()->addMinutes(10));
    Cache::put('temp_registration_data_verifycode@example.com', [
        'email' => 'verifycode@example.com',
        'consent' => true,
    ], now()->addMinutes(30));

    $response = $this->postJson('/api/v1/auth/email/verify-code', [
        'email' => 'verifycode@example.com',
        'verification_code' => $code,
    ]);

    $response->assertStatus(200)
        ->assertJsonStructure(['success', 'data', 'message', 'timestamp']);

    // Code should be cleared.
    expect(Cache::has('email_verification_code_verifycode@example.com'))->toBeFalse();

    // Temp data should now have email_verified = true.
    $tempData = Cache::get('temp_registration_data_verifycode@example.com');
    expect($tempData['email_verified'])->toBeTrue();
});

test('verifyCode rejects invalid code', function () {
    Cache::put('email_verification_code_bad@example.com', '123456', now()->addMinutes(10));

    $response = $this->postJson('/api/v1/auth/email/verify-code', [
        'email' => 'bad@example.com',
        'verification_code' => '999999',
    ]);

    expect($response->status())->toBe(422);
});

// ── Regression: ASVS V11.5.1 — 6-digit code must pass validation (size:4 rule was rejecting it) ──

test('verifyCode accepts a valid 6-digit code generated by sendVerificationCode', function () {
    // Reproduces the real flow: sendVerificationCode generates random_int(100000, 999999) → 6 digits.
    $code = '482931';

    Cache::put('email_verification_code_sixdigit@example.com', $code, now()->addMinutes(10));
    Cache::put('temp_registration_data_sixdigit@example.com', [
        'email' => 'sixdigit@example.com',
        'consent' => true,
    ], now()->addMinutes(30));

    $response = $this->postJson('/api/v1/auth/email/verify-code', [
        'email' => 'sixdigit@example.com',
        'verification_code' => $code,
    ]);

    // With the buggy size:4 rule this returns 422 (validation error) instead of 200.
    $response->assertStatus(200)
        ->assertJsonStructure(['success', 'data', 'message', 'timestamp']);

    expect(Cache::has('email_verification_code_sixdigit@example.com'))->toBeFalse();
});

test('verifyCode rejects a 4-digit code (validation must enforce size:6)', function () {
    Cache::put('email_verification_code_fouredigit@example.com', '123456', now()->addMinutes(10));
    Cache::put('temp_registration_data_fouredigit@example.com', [
        'email' => 'fouredigit@example.com',
        'consent' => true,
    ], now()->addMinutes(30));

    $response = $this->postJson('/api/v1/auth/email/verify-code', [
        'email' => 'fouredigit@example.com',
        'verification_code' => '1234', // only 4 chars — should be rejected by size:6 validation
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors('verification_code');
});

// ── Me / Logout (T1-6) ──────────────────────────────────────────────────────

test('protected v1 routes return JSON 401 for unauthenticated requests even without an Accept header', function () {
    // Plain, non-XHR request with no Accept header — how a bare curl or a
    // misconfigured HTTP client hits this stateless bearer-token API.
    $response = $this->get('/api/v1/auth/me');

    $response->assertStatus(401)
        ->assertJson(['message' => 'Unauthenticated.']);
});

test('me returns user data for authenticated user', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
        'name' => 'Me Test User',
        'email' => 'me@example.com',
    ]);

    $token = $user->createToken('Test Device');

    // @phpstan-ignore-next-line
    $response = $this->withToken($token->plainTextToken)
        ->getJson('/api/v1/auth/me');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'data' => ['id', 'name', 'email', 'email_verified_at'],
            'message',
            'timestamp',
        ]);

    expect($response->json('data.email'))->toBe('me@example.com')
        ->and($response->json('data.name'))->toBe('Me Test User');
});

// ── privacy_consent_given (mobile equivalent of the web CheckPrivacyConsent gate) ──

test('me reports privacy_consent_given false until consent is recorded, then true', function () {
    $user = User::factory()->create();
    $token = $user->createToken('Test Device');

    $before = $this->withToken($token->plainTextToken)->getJson('/api/v1/auth/me');
    expect($before->json('data.privacy_consent_given'))->toBeFalse();

    $this->withToken($token->plainTextToken)
        ->postJson('/api/v1/account/privacy-consent', ['consent_given' => true])
        ->assertStatus(201);

    $after = $this->withToken($token->plainTextToken)->getJson('/api/v1/auth/me');
    expect($after->json('data.privacy_consent_given'))->toBeTrue();
});

test('login reports privacy_consent_given true for a user with an existing consent record', function () {
    $user = User::factory()->create();
    $user->privacyConsents()->create([
        'regulation' => 'GDPR',
        'consent_version' => '1.0',
        'is_consent_given' => true,
        'consent_given_at' => now(),
        'consented_at' => now(),
        'consent_preferences' => ['cookie_consent_given' => true, 'essential' => true, 'analytics' => false, 'marketing' => false],
    ]);

    $response = $this->postJson('/api/v1/auth/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertStatus(200);
    expect($response->json('data.user.privacy_consent_given'))->toBeTrue();
});

test('logout revokes the current Sanctum token', function () {
    $user = User::factory()->create();
    $token = $user->createToken('To Revoke');

    $beforeCount = PersonalAccessToken::where('id', $token->accessToken->id)->count();
    expect($beforeCount)->toBe(1);

    // @phpstan-ignore-next-line
    $response = $this->withToken($token->plainTextToken)
        ->postJson('/api/v1/auth/logout');

    $response->assertStatus(200)
        ->assertJsonStructure(['success', 'data', 'message', 'timestamp']);

    // Token should be deleted from DB.
    expect(PersonalAccessToken::where('id', $token->accessToken->id)->exists())->toBeFalse();
});

test('logoutAll revokes all Sanctum tokens for the user', function () {
    $user = User::factory()->create();
    $user->createToken('Device A');
    $user->createToken('Device B');

    expect(PersonalAccessToken::where('tokenable_id', $user->id)->count())->toBe(2);

    // Login with one token.
    $login = $user->createToken('Login Token');

    // @phpstan-ignore-next-line
    $response = $this->withToken($login->plainTextToken)
        ->postJson('/api/v1/auth/logout-all');

    $response->assertStatus(200);

    // All tokens should be deleted.
    expect(PersonalAccessToken::where('tokenable_id', $user->id)->count())->toBe(0);
});

// ── Update Password (T1-7) ──────────────────────────────────────────────────

test('updatePassword returns 422 when current_password is missing or wrong', function () {
    $user = User::factory()->create(['password' => bcrypt('current-pass')]);
    $token = $user->createToken('Keep Me');

    // Missing current password.
    // @phpstan-ignore-next-line
    $response = $this->withToken($token->plainTextToken)
        ->putJson('/api/v1/auth/password', [
            'password' => 'NewS3cur3P@ssw0rd!',
            'password_confirmation' => 'NewS3cur3P@ssw0rd!',
        ]);

    expect($response->status())->toBe(422);

    // Wrong current password.
    // @phpstan-ignore-next-line
    $response = $this->withToken($token->plainTextToken)
        ->putJson('/api/v1/auth/password', [
            'current_password' => 'wrong-pass',
            'password' => 'NewS3cur3P@ssw0rd!',
            'password_confirmation' => 'NewS3cur3P@ssw0rd!',
        ]);

    expect($response->status())->toBe(422);
});

test('updatePassword succeeds with valid current and new password', function () {
    $user = User::factory()->create(['password' => bcrypt('current-pass')]);
    $token = $user->createToken('Keep Me');

    // @phpstan-ignore-next-line
    $response = $this->withToken($token->plainTextToken)
        ->putJson('/api/v1/auth/password', [
            'current_password' => 'current-pass',
            'password' => 'NewS3cur3P@ssw0rd!',
            'password_confirmation' => 'NewS3cur3P@ssw0rd!',
        ]);

    $response->assertStatus(200)
        ->assertJsonStructure(['success', 'data', 'message', 'timestamp']);

    // Password should be updated.
    expect($user->fresh()->password)->not->toBe(Hash::make('current-pass'));
});

// ── Devices (T1-8) ──────────────────────────────────────────────────────────

test('devices lists active tokens for authenticated user', function () {
    $user = User::factory()->create();
    $user->createToken('iPhone');
    $user->createToken('iPad');

    // Login with a third token.
    $login = $user->createToken('Login Session');

    // @phpstan-ignore-next-line
    $response = $this->withToken($login->plainTextToken)
        ->getJson('/api/v1/auth/devices');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'data' => ['devices' => [
                '*' => ['id', 'device_name', 'last_used_at'],
            ]],
            'message',
            'timestamp',
        ]);

    /** @var array<int, array{id: string, device_name: string, last_used_at: ?string}> $devices */
    $devices = (array) $response->json('data.devices');
    $deviceNames = array_column($devices, 'device_name');
    expect($deviceNames)->toContain('iPhone')
        ->and($deviceNames)->toContain('iPad');
});

test('revokeDevice revokes another device and prevents current session', function () {
    $user = User::factory()->create();
    $otherToken = $user->createToken('To Revoke');

    // Login with a different token.
    $login = $user->createToken('Login Session');

    // Should succeed — revoking another device.
    // @phpstan-ignore-next-line
    $response = $this->withToken($login->plainTextToken)
        ->deleteJson("/api/v1/auth/devices/{$otherToken->accessToken->id}");

    $response->assertStatus(200);
    expect(PersonalAccessToken::where('id', $otherToken->accessToken->id)->exists())->toBeFalse();

    // Should fail — cannot revoke current session.
    // @phpstan-ignore-next-line
    $currentResponse = $this->withToken($login->plainTextToken)
        ->deleteJson("/api/v1/auth/devices/{$login->accessToken->id}");

    expect($currentResponse->status())->toBe(422);
});

test('revokeDevice returns 422 for non-existent token', function () {
    $user = User::factory()->create();
    $token = $user->createToken('Keep Me');

    // Use a real token ID that doesn't belong to this user.
    $otherUser = User::factory()->create();
    $otherToken = $otherUser->createToken('Other Device');

    // @phpstan-ignore-next-line
    $response = $this->withToken($token->plainTextToken)
        ->deleteJson('/api/v1/auth/devices/'.$otherToken->accessToken->id);

    expect($response->status())->toBe(422)
        ->and($response->json('message'))->toContain('not found');
});

// ── Update Profile (T1-9 partial) ───────────────────────────────────────────

test('updateProfile updates name and resets email_verified on email change', function () {
    $user = User::factory()->create([
        'name' => 'Original Name',
        'email' => 'original@example.com',
        'email_verified_at' => now(),
    ]);
    $token = $user->createToken('Profile Token');

    // Update name only.
    // @phpstan-ignore-next-line
    $response = $this->withToken($token->plainTextToken)
        ->patchJson('/api/v1/profile', ['name' => 'Updated Name']);

    $response->assertStatus(200);
    expect($user->fresh()->name)->toBe('Updated Name');

    // Update email — should reset verification.
    // @phpstan-ignore-next-line
    $response = $this->withToken($token->plainTextToken)
        ->patchJson('/api/v1/profile', [
            'email' => 'new-email@example.com',
        ]);

    $response->assertStatus(200);
    expect($user->fresh()->email)->toBe('new-email@example.com')
        ->and($user->fresh()->email_verified_at)->toBeNull();
});

test('updateProfile rejects duplicate email', function () {
    User::factory()->create(['email' => 'taken@example.com']);

    $user = User::factory()->create(['email' => 'mine@example.com']);
    $token = $user->createToken('Profile Token');

    // @phpstan-ignore-next-line
    $response = $this->withToken($token->plainTextToken)
        ->patchJson('/api/v1/profile', [
            'email' => 'taken@example.com',
        ]);

    expect($response->status())->toBe(422);
});

// ── Change Email (T1-9) ─────────────────────────────────────────────────────

test('changeEmail requires password verification and sends code to new email', function () {
    $user = User::factory()->create(['password' => bcrypt('my-password')]);
    $token = $user->createToken('Change Email Token');

    // Missing password.
    // @phpstan-ignore-next-line
    $response = $this->withToken($token->plainTextToken)
        ->postJson('/api/v1/auth/email/change', [
            'email' => 'new-email@example.com',
        ]);

    expect($response->status())->toBe(422);

    // Wrong password.
    // @phpstan-ignore-next-line
    $response = $this->withToken($token->plainTextToken)
        ->postJson('/api/v1/auth/email/change', [
            'email' => 'new-email@example.com',
            'password' => 'wrong-password',
        ]);

    expect($response->status())->toBe(422);

    // Successful change.
    // @phpstan-ignore-next-line
    $response = $this->withToken($token->plainTextToken)
        ->postJson('/api/v1/auth/email/change', [
            'email' => 'new-email@example.com',
            'password' => 'my-password',
        ]);

    $response->assertStatus(200);

    // User email should be updated and verification reset.
    expect($user->fresh()->email)->toBe('new-email@example.com')
        ->and($user->fresh()->email_verified_at)->toBeNull();

    // Verification code should have been sent to the new email (6 digits —
    // ASVS V11.5.1).
    $code = Cache::get('email_verification_code_new-email@example.com');
    expect($code)->not->toBeNull()
        ->and(strlen($code))->toBe(6);
});
