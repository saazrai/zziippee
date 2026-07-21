<?php

use App\Models\Concept;
use App\Models\Course;
use App\Models\Domain;
use App\Models\Objective;
use App\Models\Question;
use App\Models\Topic;
use App\Services\QuestionPoolService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/** @return array{course: Course, domain: Domain, objective: Objective, topic: Topic, concept: Concept} */
function setupCurriculum(): array
{
    $course = Course::factory()->create();
    $domain = Domain::factory()->create(['course_id' => $course->id, 'weight_percentage' => 20]);
    $objective = Objective::factory()->create(['domain_id' => $domain->id]);
    $topic = Topic::factory()->create(['objective_id' => $objective->id]);
    $concept = Concept::factory()->create();
    $topic->concepts()->attach($concept->id, ['order' => 1]);

    return compact('course', 'domain', 'objective', 'topic', 'concept');
}

it('returns questions mapped directly to a domain', function () {
    ['domain' => $domain] = setupCurriculum();
    $q = Question::factory()->create(['status' => 'published']);
    $domain->questions()->attach($q->id, ['sort_order' => 0, 'priority' => 0, 'is_core' => false]);

    $pool = app(QuestionPoolService::class)->forDomain($domain->id);

    expect($pool->pluck('id'))->toContain($q->id);
});

it('returns questions mapped via concept for a domain pool', function () {
    ['domain' => $domain, 'concept' => $concept] = setupCurriculum();
    $q = Question::factory()->create(['status' => 'published']);
    $concept->questions()->attach($q->id, ['sort_order' => 0, 'priority' => 0, 'is_core' => true]);

    $pool = app(QuestionPoolService::class)->forDomain($domain->id);

    expect($pool->pluck('id'))->toContain($q->id);
});

it('returns questions mapped via objective for an objective pool', function () {
    ['objective' => $objective] = setupCurriculum();
    $q = Question::factory()->create(['status' => 'published']);
    $objective->questions()->attach($q->id, ['sort_order' => 0, 'priority' => 0, 'is_core' => false]);

    $pool = app(QuestionPoolService::class)->forObjective($objective->id);

    expect($pool->pluck('id'))->toContain($q->id);
});

it('deduplicates questions mapped at multiple levels', function () {
    ['domain' => $domain, 'concept' => $concept] = setupCurriculum();
    $q = Question::factory()->create(['status' => 'published']);
    $concept->questions()->attach($q->id, ['sort_order' => 0, 'priority' => 0, 'is_core' => true]);
    $domain->questions()->attach($q->id, ['sort_order' => 0, 'priority' => 0, 'is_core' => false]);

    $pool = app(QuestionPoolService::class)->forDomain($domain->id);

    expect($pool->where('id', $q->id)->count())->toBe(1);
});

it('excludes unpublished questions', function () {
    ['domain' => $domain] = setupCurriculum();
    $draft = Question::factory()->create(['status' => 'draft']);
    $domain->questions()->attach($draft->id, ['sort_order' => 0, 'priority' => 0, 'is_core' => false]);

    $pool = app(QuestionPoolService::class)->forDomain($domain->id);

    expect($pool->pluck('id'))->not->toContain($draft->id);
});
