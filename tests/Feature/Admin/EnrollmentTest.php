<?php

namespace Tests\Feature\Admin;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Course;
use App\Models\Enrollment;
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

    foreach ([
        'access admin panel',
        'view enrollments',
        'create enrollments',
        'update enrollments',
        'revoke enrollments',
        'delete enrollments',
        'reactivate enrollments',
        'expire enrollments',
    ] as $permission) {
        Permission::create(['name' => $permission]);
    }

    $this->adminRole = Role::create(['name' => 'admin']);
    $this->adminRole->givePermissionTo([
        'access admin panel',
        'view enrollments',
        'create enrollments',
        'update enrollments',
        'revoke enrollments',
        'delete enrollments',
        'reactivate enrollments',
        'expire enrollments',
    ]);

    $this->adminUser = User::factory()->create([
        'is_active' => true,
        'two_factor_confirmed_at' => now(),
        'two_factor_secret' => 'test-secret',
    ]);
    $this->adminUser->assignRole('admin');

    $this->userRole = Role::create(['name' => 'user']);
    $this->regularUser = User::factory()->create(['is_active' => true]);
    $this->regularUser->assignRole('user');
});

test('unauthenticated users are redirected to login', function () {
    $response = $this->get(route('admin.enrollments.index'));

    $response->assertRedirect(route('login'));
});

test('non-admin users cannot access enrollments index', function () {
    $response = $this->actingAs($this->regularUser)
        ->get(route('admin.enrollments.index'));

    $response->assertStatus(404);
});

test('users with admin panel access but without view enrollments cannot list enrollments', function () {
    Permission::create(['name' => 'view diagnostics']);
    $role = Role::create(['name' => 'moderator-like']);
    $role->givePermissionTo(['access admin panel', 'view diagnostics']);
    $user = User::factory()->create([
        'is_active' => true,
        'two_factor_confirmed_at' => now(),
        'two_factor_secret' => 'test-secret',
    ]);
    $user->assignRole('moderator-like');

    $this->actingAs($user)
        ->get(route('admin.enrollments.index'))
        ->assertForbidden();

    $this->actingAs($user)
        ->get(route('api.enrollments.index'))
        ->assertForbidden();
});

test('api enrollments index is not reachable without admin panel access', function () {
    $this->actingAs($this->regularUser)
        ->get(route('api.enrollments.index'))
        ->assertStatus(404);
});

test('admin users can access enrollments index page', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.enrollments.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('enrollments'));
});

test('admin users can filter enrollments by search', function () {
    $course = Course::factory()->create();
    $enrollmentUser = User::factory()->create(['name' => 'John Doe']);
    $enrollment = Enrollment::factory()->create([
        'user_id' => $enrollmentUser->id,
        'course_id' => $course->id,
        'status' => 'active',
    ]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.enrollments.index', ['search' => 'John']));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->where('filters.search', 'John'));
});

test('admin users can filter enrollments by status', function () {
    $course = Course::factory()->create();
    $enrollment = Enrollment::factory()->create([
        'course_id' => $course->id,
        'status' => 'active',
    ]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.enrollments.index', ['status' => 'active']));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->where('filters.status', 'active'));
});

test('admin users can filter enrollments by course', function () {
    $course = Course::factory()->create();
    $enrollment = Enrollment::factory()->create([
        'course_id' => $course->id,
        'status' => 'active',
    ]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.enrollments.index', ['course_id' => $course->id]));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->where('filters.course_id', (string) $course->id));
});

test('admin users can update enrollment status', function () {
    $enrollment = Enrollment::factory()->create(['status' => 'active']);

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.enrollments.update-status', $enrollment->id), [
            'status' => 'completed',
        ]);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $enrollment->refresh();
    expect($enrollment->status->value)->toEqual('completed');
    expect($enrollment->completed_at)->not->toBeNull();
});

test('enrollment status update validates status is valid', function () {
    $enrollment = Enrollment::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.enrollments.update-status', $enrollment->id), [
            'status' => 'invalid_status',
        ]);

    $response->assertSessionHasErrors(['status']);
});

test('admin users can revoke enrollment', function () {
    $enrollment = Enrollment::factory()->create(['status' => 'active']);

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.enrollments.revoke', $enrollment->id));

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $enrollment->refresh();
    expect($enrollment->status->value)->toEqual('revoked');
    expect($enrollment->revoked_at)->not->toBeNull();
});

test('admin users can reactivate revoked enrollment', function () {
    $enrollment = Enrollment::factory()->create([
        'status' => 'revoked',
        'revoked_at' => now()->subDay(),
    ]);

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.enrollments.reactivate', $enrollment->id));

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $enrollment->refresh();
    expect($enrollment->status->value)->toEqual('active');
    expect($enrollment->revoked_at)->toBeNull();
});

test('admin users can expire enrollment', function () {
    $enrollment = Enrollment::factory()->create(['status' => 'active']);

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.enrollments.expire', $enrollment->id));

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $enrollment->refresh();
    expect($enrollment->status->value)->toEqual('expired');
    expect($enrollment->expires_at)->not->toBeNull();
});

test('admin users can view single enrollment details', function () {
    $enrollment = Enrollment::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.enrollments.show', $enrollment->id));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->has('enrollment'));
});

test('admin users can export enrollments', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.enrollments.export'));

    $response->assertStatus(200);
    $response->assertJson(['message' => 'Export functionality to be implemented']);
});

test('enrollment statistics are returned correctly', function () {
    Course::factory()->count(5)->create();
    $active = Enrollment::factory()->count(3)->create(['status' => 'active']);
    $completed = Enrollment::factory()->count(2)->create(['status' => 'completed']);
    $revoked = Enrollment::factory()->count(1)->create(['status' => 'revoked']);
    $expired = Enrollment::factory()->count(1)->create(['status' => 'expired']);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.enrollments.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->where('stats.total', 7)
        ->where('stats.active', 3)
        ->where('stats.completed', 2)
        ->where('stats.revoked', 1)
        ->where('stats.expired', 1)
    );
});

test('expiring soon count is calculated correctly', function () {
    $enrollment = Enrollment::factory()->create([
        'status' => 'active',
        'expires_at' => now()->addDays(3),
    ]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.enrollments.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->where('stats.expiring_soon', 1));
});

test('admin users can see enrollments for their assigned users', function () {
    $course = Course::factory()->create();
    $enrollmentUser = User::factory()->create();
    $enrollment = Enrollment::factory()->create([
        'user_id' => $enrollmentUser->id,
        'course_id' => $course->id,
        'status' => 'active',
    ]);

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.enrollments.index', ['user_id' => $enrollmentUser->id]));

    $response->assertStatus(200);
});

test('status options are returned correctly', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.enrollments.index'));

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page->where('statusOptions.active', 'Active')
        ->where('statusOptions.completed', 'Completed')
        ->where('statusOptions.revoked', 'Revoked')
        ->where('statusOptions.expired', 'Expired')
        ->where('statusOptions.suspended', 'Suspended')
    );
});
