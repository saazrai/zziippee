<?php

namespace Tests\Feature\Admin\Catalog;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Concept;
use App\Models\Course;
use App\Models\Domain;
use App\Models\Objective;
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

    // Minimal curriculum fixture: Course → Domain → Objective → Topic
    $this->course = Course::factory()->create();
    $this->domain = Domain::factory()->create(['course_id' => $this->course->id]);
    $this->objective = Objective::factory()->create(['domain_id' => $this->domain->id]);
    $this->topic = Topic::factory()->create(['objective_id' => $this->objective->id]);
});

// 1. Index returns 200
test('index returns 200', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.catalog.concepts.index'));

    $response->assertStatus(200);
});

// 2. Create returns 200
test('create returns 200', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.catalog.concepts.create'));

    $response->assertStatus(200);
});

// 3. Store creates concept and redirects
test('store creates concept and redirects', function () {
    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.catalog.concepts.store'), [
            'name' => 'Access Control Basics',
            'is_active' => true,
        ]);

    $response->assertRedirect(route('admin.catalog.concepts.index'));
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('concepts', [
        'name' => 'Access Control Basics',
        'slug' => 'access-control-basics',
        'is_active' => true,
    ]);
});

// 4. Store with topic_ids attaches topics via pivot
test('store with topic_ids attaches topics via pivot', function () {
    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.catalog.concepts.store'), [
            'name' => 'Encryption Fundamentals',
            'is_active' => true,
            'topic_ids' => [$this->topic->id],
        ]);

    $response->assertRedirect(route('admin.catalog.concepts.index'));

    $concept = Concept::where('name', 'Encryption Fundamentals')->firstOrFail();
    $this->assertDatabaseHas('topic_concept', [
        'concept_id' => $concept->id,
        'topic_id' => $this->topic->id,
    ]);
});

// 5. Edit returns 200
test('edit returns 200', function () {
    $concept = Concept::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->get(route('admin.catalog.concepts.edit', $concept));

    $response->assertStatus(200);
});

// 6. Update changes name
test('update changes name', function () {
    $concept = Concept::factory()->create(['name' => 'Old Name']);

    $response = $this->actingAs($this->adminUser)
        ->put(route('admin.catalog.concepts.update', $concept), [
            'name' => 'New Name',
            'is_active' => true,
        ]);

    $response->assertRedirect(route('admin.catalog.concepts.index'));
    $response->assertSessionHas('success');

    $concept->refresh();
    expect($concept->name)->toBe('New Name');
    expect($concept->slug)->toBe('new-name');
});

// 7. Update syncs topics (detach removed, attach new)
test('update syncs topics: detaches removed and attaches new', function () {
    $topicA = $this->topic;
    $topicB = Topic::factory()->create(['objective_id' => $this->objective->id]);
    $concept = Concept::factory()->create();
    // Start with topicA attached
    $concept->topics()->attach($topicA->id, ['order' => 1]);

    // Update: remove topicA, add topicB
    $this->actingAs($this->adminUser)
        ->put(route('admin.catalog.concepts.update', $concept), [
            'name' => $concept->name,
            'is_active' => true,
            'topic_ids' => [$topicB->id],
        ]);

    $this->assertDatabaseMissing('topic_concept', [
        'concept_id' => $concept->id,
        'topic_id' => $topicA->id,
    ]);
    $this->assertDatabaseHas('topic_concept', [
        'concept_id' => $concept->id,
        'topic_id' => $topicB->id,
    ]);
});

// 8. Destroy soft-deletes concept
test('destroy soft-deletes concept', function () {
    $concept = Concept::factory()->create();

    $response = $this->actingAs($this->adminUser)
        ->delete(route('admin.catalog.concepts.destroy', $concept));

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $this->assertSoftDeleted('concepts', ['id' => $concept->id]);
});

// 9. Toggle status flips is_active
test('toggle status flips is_active', function () {
    $concept = Concept::factory()->create(['is_active' => true]);

    $response = $this->actingAs($this->adminUser)
        ->post(route('admin.catalog.concepts.toggle-status', $concept));

    $response->assertRedirect();
    $response->assertSessionHas('success');

    $concept->refresh();
    expect($concept->is_active)->toBeFalse();

    // Toggle back
    $this->actingAs($this->adminUser)
        ->post(route('admin.catalog.concepts.toggle-status', $concept));

    $concept->refresh();
    expect($concept->is_active)->toBeTrue();
});
