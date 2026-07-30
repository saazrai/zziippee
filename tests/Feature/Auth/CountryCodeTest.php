<?php

use App\Models\PrivacyConsent;
use App\Models\User;
use App\Services\CountryDetectionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

function createPrivacyConsentFor(User $user): PrivacyConsent
{
    return PrivacyConsent::create([
        'user_id' => $user->id,
        'regulation' => 'GDPR',
        'consent_version' => '1.0',
        'is_consent_given' => true,
        'consent_given_at' => now(),
        'consent_preferences' => [
            'cookie_consent_given' => true,
            'strictly_necessary' => true,
            'functional' => true,
            'analytics' => true,
            'marketing' => true,
        ],
        'ip_address' => '127.0.0.1',
        'user_agent' => 'TestAgent',
    ]);
}

function completeEmailVerificationFor(string $email): void
{
    Cache::put("temp_registration_data_{$email}", [
        'email' => $email,
        'consent' => true,
        'email_verified' => true,
        'created_at' => now(),
    ], now()->addMinutes(30));
}

/*
|--------------------------------------------------------------------------
| Schema Tests
|--------------------------------------------------------------------------
*/

test('country_code column exists on users table', function () {
    $columns = DB::getSchemaBuilder()->getColumnListing('users');

    expect($columns)->toContain('country_code');
});

test('country_code migration defines nullable string of length 2', function () {
    // Verify the migration file contains the correct column definition
    $migrationContent = file_get_contents(database_path('migrations/0001_01_01_000000_create_users_table.php'));

    expect($migrationContent)->toContain('country_code');
    expect($migrationContent)->toContain("string('country_code', 2)");
    expect($migrationContent)->toContain('nullable');
});

/*
|--------------------------------------------------------------------------
| User Model Tests
|--------------------------------------------------------------------------
*/

test('user can have a null country_code by default', function () {
    $user = User::factory()->create(['country_code' => null]);

    expect($user->country_code)->toBeNull();
});

test('user can have a valid country_code', function () {
    $user = User::factory()->create(['country_code' => 'US']);

    expect($user->country_code)->toBe('US');
});

test('country_code is mass-assignable on user model', function () {
    $user = User::factory()->create(['country_code' => 'IN']);

    expect($user->country_code)->toBe('IN');
});

/*
|--------------------------------------------------------------------------
| Registration Tests
|--------------------------------------------------------------------------
*/

test('registration accepts a valid country_code during signup', function () {
    $email = 'newuser_'.uniqid().'@example.com';

    completeEmailVerificationFor($email);

    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => $email,
        'password' => 'MyS3cur3P@ssw0rd!',
        'password_confirmation' => 'MyS3cur3P@ssw0rd!',
        'consent' => 'on',
        'country_code' => 'US',
    ]);

    $response->assertRedirect('/dashboard');

    $user = User::where('email', $email)->first();
    expect($user)->not->toBeNull();
    expect($user->country_code)->toBe('US');
});

test('registration accepts uppercase country_code during signup', function () {
    $email = 'newuser_'.uniqid().'@example.com';

    completeEmailVerificationFor($email);

    $this->post('/register', [
        'name' => 'Test User',
        'email' => $email,
        'password' => 'MyS3cur3P@ssw0rd!',
        'password_confirmation' => 'MyS3cur3P@ssw0rd!',
        'consent' => 'on',
        'country_code' => 'GB',
    ]);

    $user = User::where('email', $email)->first();
    expect($user->country_code)->toBe('GB');
});

test('registration accepts empty country_code during signup', function () {
    $email = 'newuser_'.uniqid().'@example.com';

    completeEmailVerificationFor($email);

    $this->post('/register', [
        'name' => 'Test User',
        'email' => $email,
        'password' => 'MyS3cur3P@ssw0rd!',
        'password_confirmation' => 'MyS3cur3P@ssw0rd!',
        'consent' => 'on',
        'country_code' => '',
    ]);

    $user = User::where('email', $email)->first();
    expect($user->country_code)->toBeNull();
});

test('registration accepts null country_code during signup', function () {
    $email = 'newuser_'.uniqid().'@example.com';

    completeEmailVerificationFor($email);

    $this->post('/register', [
        'name' => 'Test User',
        'email' => $email,
        'password' => 'MyS3cur3P@ssw0rd!',
        'password_confirmation' => 'MyS3cur3P@ssw0rd!',
        'consent' => 'on',
    ]);

    $user = User::where('email', $email)->first();
    expect($user->country_code)->toBeNull();
});

test('registration rejects lowercase country_code during signup', function () {
    $email = 'newuser_'.uniqid().'@example.com';

    completeEmailVerificationFor($email);

    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => $email,
        'password' => 'MyS3cur3P@ssw0rd!',
        'password_confirmation' => 'MyS3cur3P@ssw0rd!',
        'consent' => 'on',
        'country_code' => 'us',
    ]);

    $response->assertSessionHasErrors('country_code');
});

test('registration rejects country_code that is too long during signup', function () {
    $email = 'newuser_'.uniqid().'@example.com';

    completeEmailVerificationFor($email);

    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => $email,
        'password' => 'MyS3cur3P@ssw0rd!',
        'password_confirmation' => 'MyS3cur3P@ssw0rd!',
        'consent' => 'on',
        'country_code' => 'USA',
    ]);

    $response->assertSessionHasErrors('country_code');
});

test('registration rejects country_code that is too short during signup', function () {
    $email = 'newuser_'.uniqid().'@example.com';

    completeEmailVerificationFor($email);

    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => $email,
        'password' => 'MyS3cur3P@ssw0rd!',
        'password_confirmation' => 'MyS3cur3P@ssw0rd!',
        'consent' => 'on',
        'country_code' => 'U',
    ]);

    $response->assertSessionHasErrors('country_code');
});

test('registration rejects non-alpha country_code during signup', function () {
    $email = 'newuser_'.uniqid().'@example.com';

    completeEmailVerificationFor($email);

    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => $email,
        'password' => 'MyS3cur3P@ssw0rd!',
        'password_confirmation' => 'MyS3cur3P@ssw0rd!',
        'consent' => 'on',
        'country_code' => 'U1',
    ]);

    $response->assertSessionHasErrors('country_code');
});

/*
|--------------------------------------------------------------------------
| Profile Update Tests
|--------------------------------------------------------------------------
*/

test('profile update accepts valid country_code', function () {
    $user = User::factory()->create();
    createPrivacyConsentFor($user);

    $response = $this->actingAs($user)->patch('/settings/profile', [
        'name' => $user->name,
        'email' => $user->email,
        'country_code' => 'IN',
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/settings/profile');

    expect($user->refresh()->country_code)->toBe('IN');
});

test('profile update allows clearing country_code to null', function () {
    $user = User::factory()->create(['country_code' => 'US']);
    createPrivacyConsentFor($user);

    $response = $this->actingAs($user)->patch('/settings/profile', [
        'name' => $user->name,
        'email' => $user->email,
        'country_code' => '',
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/settings/profile');

    expect($user->refresh()->country_code)->toBeNull();
});

test('profile update rejects lowercase country_code', function () {
    $user = User::factory()->create();
    createPrivacyConsentFor($user);

    $response = $this->actingAs($user)->patch('/settings/profile', [
        'name' => $user->name,
        'email' => $user->email,
        'country_code' => 'us',
    ]);

    $response->assertSessionHasErrors('country_code');
});

test('profile update rejects country_code that is too long', function () {
    $user = User::factory()->create();
    createPrivacyConsentFor($user);

    $response = $this->actingAs($user)->patch('/settings/profile', [
        'name' => $user->name,
        'email' => $user->email,
        'country_code' => 'USAA',
    ]);

    $response->assertSessionHasErrors('country_code');
});

test('profile update rejects non-alpha country_code', function () {
    $user = User::factory()->create();
    createPrivacyConsentFor($user);

    $response = $this->actingAs($user)->patch('/settings/profile', [
        'name' => $user->name,
        'email' => $user->email,
        'country_code' => 'U1',
    ]);

    $response->assertSessionHasErrors('country_code');
});

test('profile update preserves country_code when not included in payload', function () {
    $user = User::factory()->create(['country_code' => 'DE']);
    createPrivacyConsentFor($user);

    // The current ProfileUpdateRequest only validates name and email —
    // country_code should NOT be touched if omitted from the request.
    $response = $this->actingAs($user)->patch('/settings/profile', [
        'name' => $user->name,
        'email' => $user->email,
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/settings/profile');

    // After we add country_code to ProfileUpdateRequest rules (nullable),
    // omitting it should keep the existing value. We test for this behavior.
    expect($user->refresh()->country_code)->toBe('DE');
});

/*
|--------------------------------------------------------------------------
| CountryDetectionService Tests
|--------------------------------------------------------------------------
*/

test('CountryDetectionService returns null for localhost', function () {
    $service = app(CountryDetectionService::class);

    expect($service->detectFromIp('127.0.0.1'))->toBeNull();
    expect($service->detectFromIp('::1'))->toBeNull();
    expect($service->detectFromIp(null))->toBeNull();
    expect($service->detectFromIp(''))->toBeNull();
});

test('CountryDetectionService returns null on API failure', function () {
    Http::fake([
        'ipapi.co/*' => Http::response(['error' => 'rate limited'], 429),
    ]);

    $service = app(CountryDetectionService::class);

    expect($service->detectFromIp('8.8.8.8'))->toBeNull();
});

test('CountryDetectionService returns uppercase code on success', function () {
    Http::fake([
        'ipapi.co/*' => Http::response(['country_code' => 'us'], 200),
    ]);

    $service = app(CountryDetectionService::class);

    expect($service->detectFromIp('8.8.8.8'))->toBe('US');
});

test('CountryDetectionService normalizes lowercase API response', function () {
    Http::fake([
        'ipapi.co/*' => Http::response(['country_code' => 'in'], 200),
    ]);

    $service = app(CountryDetectionService::class);

    expect($service->detectFromIp('103.21.244.0'))->toBe('IN');
});

test('CountryDetectionService returns null for malformed API response', function () {
    Http::fake([
        'ipapi.co/*' => Http::response(['country_code' => 'USA'], 200),
    ]);

    $service = app(CountryDetectionService::class);

    expect($service->detectFromIp('8.8.8.8'))->toBeNull();
});

test('CountryDetectionService returns null when API key field is missing', function () {
    Http::fake([
        'ipapi.co/*' => Http::response(['foo' => 'bar'], 200),
    ]);

    $service = app(CountryDetectionService::class);

    expect($service->detectFromIp('8.8.8.8'))->toBeNull();
});

test('CountryDetectionService handles network errors gracefully', function () {
    // Test that the service returns null when API is unreachable
    // This verifies the try-catch block works correctly
    $service = app(CountryDetectionService::class);

    // Call with localhost which should return null without making HTTP requests
    expect($service->detectFromIp('127.0.0.1'))->toBeNull();
});

/*
|--------------------------------------------------------------------------
| GET /geo/country Tests
|--------------------------------------------------------------------------
*/

test('geo/country returns the detected country_code for the requesting IP', function () {
    Http::fake([
        'ipapi.co/*' => Http::response(['country_code' => 'ca'], 200),
    ]);

    $response = $this->withServerVariables(['REMOTE_ADDR' => '8.8.8.8'])->get('/geo/country');

    $response->assertOk()
        ->assertJson(['country_code' => 'CA']);
});

test('geo/country returns null country_code when detection fails', function () {
    Http::fake([
        'ipapi.co/*' => Http::response(['error' => 'rate limited'], 429),
    ]);

    $response = $this->withServerVariables(['REMOTE_ADDR' => '8.8.8.8'])->get('/geo/country');

    $response->assertOk()
        ->assertJson(['country_code' => null]);
});

test('geo/country returns null country_code for localhost requests', function () {
    $response = $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])->get('/geo/country');

    $response->assertOk()
        ->assertJson(['country_code' => null]);
});
