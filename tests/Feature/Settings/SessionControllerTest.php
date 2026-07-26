<?php

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

const SESSION_TEST_PASSWORD = 'correct-password-123456';

beforeEach(function () {
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
    ]);
});

test('index only lists the authenticated users own sessions', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();

    DB::table('sessions')->insert([
        ['id' => 'session-mine', 'user_id' => $user->id, 'ip_address' => '127.0.0.1', 'user_agent' => 'a', 'payload' => 'x', 'last_activity' => now()->timestamp],
        ['id' => 'session-other', 'user_id' => $other->id, 'ip_address' => '127.0.0.1', 'user_agent' => 'a', 'payload' => 'x', 'last_activity' => now()->timestamp],
    ]);

    $response = $this->actingAs($user)->get(route('settings.sessions'));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->has('sessions', 1)
        ->where('sessions.0.id', 'session-mine')
    );
});

test('destroy requires the current password', function () {
    $user = User::factory()->create(['password' => bcrypt(SESSION_TEST_PASSWORD)]);
    DB::table('sessions')->insert([
        'id' => 'session-1', 'user_id' => $user->id, 'ip_address' => '127.0.0.1', 'user_agent' => 'a', 'payload' => 'x', 'last_activity' => now()->timestamp,
    ]);

    $response = $this->actingAs($user)->delete(route('settings.sessions.destroy', 'session-1'), ['password' => 'wrong-password']);

    $response->assertSessionHasErrors('password');
    expect(DB::table('sessions')->where('id', 'session-1')->exists())->toBeTrue();
});

test('destroy only deletes a session belonging to the authenticated user', function () {
    $user = User::factory()->create(['password' => bcrypt(SESSION_TEST_PASSWORD)]);
    $other = User::factory()->create();
    DB::table('sessions')->insert([
        'id' => 'session-not-mine', 'user_id' => $other->id, 'ip_address' => '127.0.0.1', 'user_agent' => 'a', 'payload' => 'x', 'last_activity' => now()->timestamp,
    ]);

    $this->actingAs($user)->delete(route('settings.sessions.destroy', 'session-not-mine'), ['password' => SESSION_TEST_PASSWORD]);

    expect(DB::table('sessions')->where('id', 'session-not-mine')->exists())->toBeTrue();
});

test('destroy is rate limited after 6 attempts in a window', function () {
    // Same class of unthrottled password-verification oracle already fixed on
    // the two-factor enable/disable routes (routes/settings.php) — this
    // endpoint accepts a `password` guess with no limit otherwise.
    $user = User::factory()->create(['password' => bcrypt(SESSION_TEST_PASSWORD)]);
    DB::table('sessions')->insert([
        'id' => 'session-1', 'user_id' => $user->id, 'ip_address' => '127.0.0.1', 'user_agent' => 'a', 'payload' => 'x', 'last_activity' => now()->timestamp,
    ]);

    for ($i = 0; $i < 6; $i++) {
        $response = $this->actingAs($user)->delete(route('settings.sessions.destroy', 'session-1'), ['password' => 'wrong-password']);
        $response->assertStatus(302);
    }

    $response = $this->actingAs($user)->delete(route('settings.sessions.destroy', 'session-1'), ['password' => 'wrong-password']);
    $response->assertStatus(429);
});
