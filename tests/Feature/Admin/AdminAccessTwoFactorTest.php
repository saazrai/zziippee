<?php

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    // Matches the convention used across tests/Feature/Admin/ (e.g. RefundTest.php): these
    // middlewares are orthogonal to admin-panel/MFA access control and would otherwise
    // intercept the request before it reaches AdminAccess.
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
    ]);
});

test('admin without MFA enabled is redirected to enroll instead of reaching the admin panel', function () {
    Permission::firstOrCreate(['name' => 'access admin panel']);
    $role = Role::firstOrCreate(['name' => 'test-admin']);
    $role->givePermissionTo('access admin panel');

    $admin = User::factory()->create();
    $admin->assignRole('test-admin');

    $response = $this->actingAs($admin)->get('/admin/dashboard');

    $response->assertRedirect(route('settings.two-factor'));
});

test('admin with MFA enabled reaches the admin panel normally', function () {
    Permission::firstOrCreate(['name' => 'access admin panel']);
    $role = Role::firstOrCreate(['name' => 'test-admin']);
    $role->givePermissionTo('access admin panel');

    $admin = User::factory()->create();
    $admin->assignRole('test-admin');
    $admin->forceFill(['two_factor_confirmed_at' => now(), 'two_factor_secret' => 'x'])->save();

    $response = $this->actingAs($admin)->get('/admin/dashboard');

    $response->assertOk();
});

test('non-admin users are unaffected by the MFA enforcement check', function () {
    // Spatie's hasPermissionTo() throws PermissionDoesNotExist if the permission has never
    // been created system-wide (independent of whether this user has it) — matches the
    // convention in every other tests/Feature/Admin/ file's beforeEach.
    Permission::firstOrCreate(['name' => 'access admin panel']);

    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/admin/dashboard');

    $response->assertNotFound(); // existing behavior: no admin permission => 404, not an MFA redirect
});
