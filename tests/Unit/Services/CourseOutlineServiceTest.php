<?php

namespace Tests\Unit\Services;

use App\Models\Course;
use App\Models\Domain;
use App\Models\Lesson;
use App\Models\Objective;
use App\Models\Product;
use App\Models\StudyNote;
use App\Models\Topic;
use App\Services\CourseOutlineService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('forProduct returns course outline with all active study notes grouped by topic', function () {
    $course = Course::factory()->create(['name' => 'Test Course', 'code' => 'TC-101']);
    $product = Product::factory()->for($course)->create();

    $domain = Domain::factory()->for($course)->create(['number' => 1, 'name' => 'Domain 1']);
    $lesson = Lesson::factory()->for($course)->create(['number' => 1, 'code' => 'L-1', 'name' => 'Lesson 1']);
    $objective = Objective::factory()->for($domain)->create();
    $topic = Topic::factory()->for($objective)->create(['name' => 'Topic 1', 'slug' => 'topic-1']);

    $lesson->topics()->attach($topic->id, ['order' => 1]);

    StudyNote::factory()->create([
        'topic_id' => $topic->id,
        'title' => 'Note 1',
        'is_active' => true,
        'sort_order' => 1,
    ]);
    StudyNote::factory()->create([
        'topic_id' => $topic->id,
        'title' => 'Note 2',
        'is_active' => true,
        'sort_order' => 2,
    ]);
    StudyNote::factory()->create([
        'topic_id' => $topic->id,
        'title' => 'Inactive Note',
        'is_active' => false,
        'sort_order' => 3,
    ]);

    $service = app(CourseOutlineService::class);
    $outline = $service->forProduct($product);

    expect($outline)->toHaveKeys(['id', 'name', 'code', 'domains'])
        ->and($outline['id'])->toBe($course->id)
        ->and($outline['domains'])->toHaveCount(1)
        ->and($outline['domains'][0]['lessons'])->toHaveCount(1)
        ->and($outline['domains'][0]['lessons'][0]['topics'])->toHaveCount(1)
        ->and($outline['domains'][0]['lessons'][0]['topics'][0]['study_notes'])->toHaveCount(2)
        ->and($outline['domains'][0]['lessons'][0]['topics'][0]['study_notes'][0]['title'])->toBe('Note 1')
        ->and($outline['domains'][0]['lessons'][0]['topics'][0]['study_notes'][1]['title'])->toBe('Note 2');
});
