<?php

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
    ]);
});

test('guests are redirected from PBQ builder', function () {
    $this->get(route('admin.pbq-builder'))
        ->assertRedirect(route('login'));
});

test('users without access admin panel get 404 on PBQ builder', function () {
    Permission::create(['name' => 'access admin panel']);
    Role::create(['name' => 'user']);

    $user = User::factory()->create(['is_active' => true]);
    $user->assignRole('user');

    $this->actingAs($user)
        ->get(route('admin.pbq-builder'))
        ->assertStatus(404);
});
