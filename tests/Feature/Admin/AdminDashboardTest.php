<?php

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Disable problematic middleware for testing
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
    ]);

    // Create permission first
    Permission::create(['name' => 'access admin panel']);

    // Create admin role with permissions
    $this->adminRole = Role::create(['name' => 'admin']);
    $this->adminRole->givePermissionTo(['access admin panel']);

    // Create admin user
    $this->adminUser = User::factory()->create([
        'email' => 'admin@example.com',
        'is_active' => true,
        'two_factor_confirmed_at' => now(),
        'two_factor_secret' => 'test-secret',
    ]);
    $this->adminUser->assignRole('admin');

    // Create regular user role and user
    $this->userRole = Role::create(['name' => 'user']);
    $this->regularUser = User::factory()->create([
        'email' => 'user@example.com',
        'is_active' => true,
    ]);
    $this->regularUser->assignRole('user');
});

test('admin dashboard requires authentication', function () {
    $response = $this->get(route('admin.dashboard'));

    $response->assertRedirect(route('login'));
});

test('admin dashboard requires admin permission', function () {
    $response = $this->actingAs($this->regularUser)
        ->get(route('admin.dashboard'));

    $response->assertStatus(404); // AdminAccess middleware returns 404 for unauthorized access
});

test('admin dashboard displays correctly for admin user', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.dashboard'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->component('admin/Dashboard')
        ->has('stats')
        ->has('recentUsers')
    );
});

test('admin dashboard stats are calculated correctly', function () {
    // Create test data
    $additionalUsers = User::factory()->count(5)->create(['is_active' => true]);
    User::factory()->count(2)->create(['is_active' => false]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.dashboard'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('stats')
        ->where('stats.total_users', 9) // adminUser + regularUser + 5 additional + 2 inactive
        ->where('stats.active_users', 7) // adminUser + regularUser + 5 additional (not the 2 inactive)
    );
});

test('admin dashboard shows recent users', function () {
    // Create some recent users
    $recentUsers = User::factory()->count(3)->create();

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.dashboard'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('recentUsers', 5) // Should have 5 recent users (including existing ones)
        ->has('recentUsers.0', fn ($user) => $user->has('id')
            ->has('name')
            ->has('email')
            ->has('created_at')
            ->has('last_login_at')
        )
    );
});

test('admin dashboard handles inactive user account', function () {
    // Re-enable CheckUserActive middleware for this specific test
    $this->withMiddleware([
        CheckUserActive::class,
    ]);

    // Make admin user inactive
    $this->adminUser->update(['is_active' => false]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.dashboard'));

    $response->assertRedirect(route('login'));
    $response->assertSessionHas('error', 'Your account has been deactivated. Please contact support.');

    // User should be logged out
    $this->assertGuest();
});

test('admin dashboard role distribution is calculated', function () {
    // Create users with different roles
    $moderatorRole = Role::create(['name' => 'moderator']);
    $moderatorRole->givePermissionTo('access admin panel');

    $moderatorUser = User::factory()->create();
    $moderatorUser->assignRole('moderator');

    $userWithoutRole = User::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.dashboard'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('roleDistribution')
    );
});

test('admin dashboard rate limits unauthorized access attempts', function () {
    // Try to access admin dashboard multiple times with regular user
    for ($i = 0; $i < 6; $i++) {
        $response = $this->actingAs($this->regularUser)
            ->get(route('admin.dashboard'));

        if ($i < 5) {
            $response->assertStatus(404);
        } else {
            // 6th attempt should be rate limited
            $response->assertStatus(429);
        }
    }
});

test('admin dashboard logs unauthorized access attempts', function () {
    // Mock the Log facade to verify logging
    Log::shouldReceive('channel')->with('security')->andReturnSelf();
    Log::shouldReceive('warning')->once();
    // Allow Laravel's exception handler to log errors without failing
    Log::shouldReceive('error')->zeroOrMoreTimes();
    Log::shouldReceive('debug')->zeroOrMoreTimes();
    Log::shouldReceive('info')->zeroOrMoreTimes();

    $response = $this->actingAs($this->regularUser)
        ->get(route('admin.dashboard'));

    $response->assertStatus(404);
});
