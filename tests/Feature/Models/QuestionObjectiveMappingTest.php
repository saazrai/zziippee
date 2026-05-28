<?php

use App\Models\Objective;
use App\Models\Question;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a question can be attached to an objective', function () {
    $question = Question::factory()->create();
    $objective = Objective::factory()->create();

    $question->objectives()->attach($objective);

    expect($question->objectives)->toHaveCount(1)
        ->and($question->objectives->first()->id)->toBe($objective->id);
});

test('an objective can retrieve its questions', function () {
    $objective = Objective::factory()->create();
    $questions = Question::factory()->count(3)->create();

    $objective->questions()->attach($questions);

    expect($objective->questions)->toHaveCount(3);
});

test('a question can reach its domain through objectives', function () {
    $question = Question::factory()->create();
    $objective = Objective::factory()->create();
    $question->objectives()->attach($objective);

    $domain = $question->objectives()->with('domain')->first()->domain;

    expect($domain->id)->toBe($objective->domain_id);
});

test('a question can reach its course through objectives', function () {
    $question = Question::factory()->create();
    $objective = Objective::factory()->create();
    $question->objectives()->attach($objective);

    $course = $question->objectives()->with('domain.course')->first()->domain->course;

    expect($course->id)->toBe($objective->domain->course_id);
});

test('a question can be attached to objectives across different domains', function () {
    $question = Question::factory()->create();
    $objectives = Objective::factory()->count(2)->create();

    $question->objectives()->attach($objectives);

    expect($question->objectives)->toHaveCount(2);
});

test('duplicate objective attachments are prevented', function () {
    $question = Question::factory()->create();
    $objective = Objective::factory()->create();

    $question->objectives()->attach($objective);

    expect(fn () => $question->objectives()->attach($objective))
        ->toThrow(QueryException::class);
});
