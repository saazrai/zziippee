<?php

use App\Models\Concept;
use App\Models\Course;
use App\Models\Domain;
use App\Models\Objective;
use App\Models\Question;
use App\Models\Topic;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

it('can attach a question to a concept via questionables', function () {
    $course = Course::factory()->create();
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    $objective = Objective::factory()->create(['domain_id' => $domain->id]);
    $topic = Topic::factory()->create(['objective_id' => $objective->id]);
    $concept = Concept::factory()->create();
    $topic->concepts()->attach($concept->id, ['order' => 1, 'is_core' => false]);
    $question = Question::factory()->create();

    $concept->questions()->attach($question->id, ['sort_order' => 1, 'priority' => 0, 'is_core' => true]);

    expect($concept->questions)->toHaveCount(1);
    expect($concept->questions->first()->id)->toBe($question->id);
});

it('can attach a question directly to a domain', function () {
    $course = Course::factory()->create();
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    $question = Question::factory()->create();

    $domain->questions()->attach($question->id, ['sort_order' => 0, 'priority' => 0, 'is_core' => false]);

    expect($domain->questions)->toHaveCount(1);
    expect($question->fresh()->domains->first()->id)->toBe($domain->id);
});

it('question can be mapped to multiple levels simultaneously', function () {
    $course = Course::factory()->create();
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    $objective = Objective::factory()->create(['domain_id' => $domain->id]);
    $topic = Topic::factory()->create(['objective_id' => $objective->id]);
    $concept = Concept::factory()->create();
    $topic->concepts()->attach($concept->id, ['order' => 1, 'is_core' => false]);
    $question = Question::factory()->create();

    $concept->questions()->attach($question->id, ['sort_order' => 0, 'priority' => 0, 'is_core' => true]);
    $domain->questions()->attach($question->id, ['sort_order' => 0, 'priority' => 0, 'is_core' => false]);

    expect(DB::table('questionables')->where('question_id', $question->id)->count())->toBe(2);
});

it('topic can resolve its domain through objective', function () {
    $course = Course::factory()->create();
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    $objective = Objective::factory()->create(['domain_id' => $domain->id]);
    $topic = Topic::factory()->create(['objective_id' => $objective->id]);

    expect($topic->objective->domain->id)->toBe($domain->id);
});

it('can attach a question to a topic via questionables', function () {
    $course = Course::factory()->create();
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    $objective = Objective::factory()->create(['domain_id' => $domain->id]);
    $topic = Topic::factory()->create(['objective_id' => $objective->id]);
    $question = Question::factory()->create();

    $topic->questions()->attach($question->id, ['sort_order' => 0, 'priority' => 0, 'is_core' => false]);

    expect($topic->questions)->toHaveCount(1);
    expect($question->fresh()->topics->first()->id)->toBe($topic->id);
});
