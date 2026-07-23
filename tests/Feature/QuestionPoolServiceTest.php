<?php

use App\Models\Concept;
use App\Models\Course;
use App\Models\DifficultyLevel;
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
    $domain->questions()->attach($q->id);

    $pool = app(QuestionPoolService::class)->forDomain($domain->id);

    expect($pool->pluck('id'))->toContain($q->id);
});

it('returns questions mapped via concept for a domain pool', function () {
    ['domain' => $domain, 'concept' => $concept] = setupCurriculum();
    $q = Question::factory()->create(['status' => 'published']);
    $concept->questions()->attach($q->id);

    $pool = app(QuestionPoolService::class)->forDomain($domain->id);

    expect($pool->pluck('id'))->toContain($q->id);
});

it('returns questions mapped via objective for an objective pool', function () {
    ['objective' => $objective] = setupCurriculum();
    $q = Question::factory()->create(['status' => 'published']);
    $objective->questions()->attach($q->id);

    $pool = app(QuestionPoolService::class)->forObjective($objective->id);

    expect($pool->pluck('id'))->toContain($q->id);
});

it('deduplicates questions mapped at multiple levels', function () {
    ['domain' => $domain, 'concept' => $concept] = setupCurriculum();
    $q = Question::factory()->create(['status' => 'published']);
    $concept->questions()->attach($q->id);
    $domain->questions()->attach($q->id);

    $pool = app(QuestionPoolService::class)->forDomain($domain->id);

    expect($pool->where('id', $q->id)->count())->toBe(1);
});

it('excludes unpublished questions', function () {
    ['domain' => $domain] = setupCurriculum();
    $draft = Question::factory()->create(['status' => 'draft']);
    $domain->questions()->attach($draft->id);

    $pool = app(QuestionPoolService::class)->forDomain($domain->id);

    expect($pool->pluck('id'))->not->toContain($draft->id);
});

// --- weightedIdForObjectiveAtDifficulty ---------------------------------

it('picks the exact candidate at each cumulative-weight boundary deterministically', function () {
    ['objective' => $objective, 'topic' => $topic] = setupCurriculum();
    $difficulty = DifficultyLevel::factory()->create(['difficulty_score' => 3]);
    $conceptA = $topic->concepts->first();
    $conceptB = Concept::factory()->create();
    $topic->concepts()->attach($conceptB->id, ['order' => 2]);

    $questionA = Question::factory()->create(['difficulty_id' => $difficulty->id]);
    $questionA->objectives()->attach($objective->id);
    $conceptA->questions()->attach($questionA->id);

    $questionB = Question::factory()->create(['difficulty_id' => $difficulty->id]);
    $questionB->objectives()->attach($objective->id);
    $conceptB->questions()->attach($questionB->id);

    // weight(A) = round(0.9 * 1000) = 900, weight(B) = round(0.1 * 1000) = 100.
    // Cumulative: A covers needles 1..900, B covers 901..1000.
    $weakness = [$conceptA->id => 0.9, $conceptB->id => 0.1];
    $pool = app(QuestionPoolService::class);

    $pickAtNeedle = fn (int $needle) => $pool->weightedIdForObjectiveAtDifficulty(
        $objective->id,
        $difficulty->id,
        [],
        $weakness,
        0.3,
        fn (int $total) => $needle,
    );

    expect($pickAtNeedle(1))->toBe($questionA->id);
    expect($pickAtNeedle(900))->toBe($questionA->id);
    expect($pickAtNeedle(901))->toBe($questionB->id);
    expect($pickAtNeedle(1000))->toBe($questionB->id);
});

it('gives a question with no concept mapping the neutral default weight', function () {
    ['objective' => $objective] = setupCurriculum();
    $difficulty = DifficultyLevel::factory()->create(['difficulty_score' => 3]);

    $unmapped = Question::factory()->create(['difficulty_id' => $difficulty->id]);
    $unmapped->objectives()->attach($objective->id);

    $pool = app(QuestionPoolService::class);

    $picked = $pool->weightedIdForObjectiveAtDifficulty($objective->id, $difficulty->id, [], [], 0.3, fn (int $total) => 1);

    expect($picked)->toBe($unmapped->id);
});

it('excludes IDs already asked in this session from the weighted pick', function () {
    ['objective' => $objective] = setupCurriculum();
    $difficulty = DifficultyLevel::factory()->create(['difficulty_score' => 3]);

    $already = Question::factory()->create(['difficulty_id' => $difficulty->id]);
    $already->objectives()->attach($objective->id);

    $fresh = Question::factory()->create(['difficulty_id' => $difficulty->id]);
    $fresh->objectives()->attach($objective->id);

    $pool = app(QuestionPoolService::class);
    $picked = $pool->weightedIdForObjectiveAtDifficulty($objective->id, $difficulty->id, [$already->id], [], 0.3, fn (int $total) => 1);

    expect($picked)->toBe($fresh->id);
});

it('returns null when no candidate exists at the requested difficulty', function () {
    ['objective' => $objective] = setupCurriculum();
    $difficulty = DifficultyLevel::factory()->create(['difficulty_score' => 3]);

    $pool = app(QuestionPoolService::class);
    $picked = $pool->weightedIdForObjectiveAtDifficulty($objective->id, $difficulty->id, [], [], 0.3, fn (int $total) => 1);

    expect($picked)->toBeNull();
});

it('the real random draw always returns a member of the candidate set', function () {
    ['objective' => $objective] = setupCurriculum();
    $difficulty = DifficultyLevel::factory()->create(['difficulty_score' => 3]);

    $questionA = Question::factory()->create(['difficulty_id' => $difficulty->id]);
    $questionA->objectives()->attach($objective->id);
    $questionB = Question::factory()->create(['difficulty_id' => $difficulty->id]);
    $questionB->objectives()->attach($objective->id);

    $pool = app(QuestionPoolService::class);
    $picked = $pool->weightedIdForObjectiveAtDifficulty($objective->id, $difficulty->id, [], [], 0.3);

    expect([$questionA->id, $questionB->id])->toContain($picked);
});
