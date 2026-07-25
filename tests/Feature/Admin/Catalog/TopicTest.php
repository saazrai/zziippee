<?php

namespace Tests\Feature\Admin\Catalog;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Course;
use App\Models\Domain;
use App\Models\Topic;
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

    Permission::create(['name' => 'access admin panel']);
    Permission::create(['name' => 'manage catalog']);

    $this->adminRole = Role::create(['name' => 'admin']);
    $this->adminRole->givePermissionTo(['access admin panel', 'manage catalog']);

    $this->adminUser = User::factory()->create([
        'is_active' => true,
        'two_factor_confirmed_at' => now(),
        'two_factor_secret' => 'test-secret',
    ]);
    $this->adminUser->assignRole('admin');

    $this->staffRole = Role::create(['name' => 'staff']);
    $this->staffRole->givePermissionTo('access admin panel');
    $this->staffUser = User::factory()->create([
        'is_active' => true,
        'two_factor_confirmed_at' => now(),
        'two_factor_secret' => 'test-secret',
    ]);
    $this->staffUser->assignRole('staff');

    $this->userRole = Role::create(['name' => 'user']);
    $this->regularUser = User::factory()->create(['is_active' => true]);
    $this->regularUser->assignRole('user');
});

test('unauthenticated users are redirected to login', function () {
    $domain = Domain::factory()->create();

    $response = $this->post(route('admin.catalog.topics.store'), [
        'domain_id' => $domain->id,
        'name' => 'Test Topic',
    ]);

    $response->assertRedirect(route('login'));
});

test('non-admin users are forbidden', function () {
    $domain = Domain::factory()->create();

    $response = $this->actingAs($this->staffUser)
        ->post(route('admin.catalog.topics.store'), [
            'domain_id' => $domain->id,
            'name' => 'Test Topic',
        ]);

    $response->assertStatus(403);
});

test('admin users can access courses index page', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.catalog.courses.index'));

    $response->assertStatus(200);
});

test('admin users can create topic', function () {
    $domain = Domain::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.catalog.topics.store'), [
            'domain_id' => $domain->id,
            'name' => 'Introduction to PHP',
            'description' => 'Learn PHP basics',
            'sort_order' => 1,
            'is_active' => true,
        ]);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $topic = Topic::where('slug', 'introduction-to-php')->first();
    expect($topic)->not->toBeNull();
    expect($topic->name)->toEqual('Introduction to PHP');
});

test('topic creation validates required fields', function () {
    $domain = Domain::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.catalog.topics.store'), [
            'domain_id' => $domain->id,
        ]);

    $response->assertSessionHasErrors(['name']);
});

test('topic creation validates domain exists', function () {
    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.catalog.topics.store'), [
            'domain_id' => 9999,
            'name' => 'Test Topic',
        ]);

    $response->assertSessionHasErrors('domain_id');
});

test('admin users can update topic', function () {
    $domain = Domain::factory()->create();
    $topic = Topic::factory()->create([
        'domain_id' => $domain->id,
        'name' => 'Old Topic',
        'sort_order' => 1,
    ]);

    $course = Course::factory()->create();
    $domain->update(['course_id' => $course->id]);

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.catalog.topics.update', $topic->id), [
            'name' => 'Updated Topic',
            'description' => 'Updated description',
            'sort_order' => 5,
            'is_active' => true,
        ]);

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $topic->refresh();
    expect($topic->name)->toEqual('Updated Topic');
    expect($topic->sort_order)->toEqual(5);
});

test('topic update validates domain exists', function () {
    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.catalog.topics.update', 9999), [
            'name' => 'Updated',
        ]);

    $response->assertStatus(404);
});

test('admin users can delete topic', function () {
    $domain = Domain::factory()->create();
    $topic = Topic::factory()->create([
        'domain_id' => $domain->id,
        'name' => 'Test Topic',
    ]);

    $course = Course::factory()->create();
    $domain->update(['course_id' => $course->id]);

    $response = $this->actingAs($this->adminUser)
        ->delete(route('admin.catalog.topics.destroy', $topic->id));

    $response->assertRedirect();
    $response->assertSessionHas('success');

    expect($topic->fresh())->toBeNull();
});
