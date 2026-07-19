<?php

use App\Models\Assessment;
use App\Models\Course;
use App\Models\Domain;
use App\Models\Objective;
use App\Models\Question;
use App\Models\QuestionType;
use App\Models\Topic;
use App\Services\ExamQuestionSelectionService;
use App\Services\ExamSessionService;
use Illuminate\Support\Str;

function createTestQuestionForDomain(Domain $domain, string $suffix = '1'): Question
{
    $objective = Objective::factory()->create(['domain_id' => $domain->id]);
    $topic = Topic::factory()->create(['objective_id' => $objective->id]);
    $type = QuestionType::factory()->create();

    $question = Question::query()->create([
        'uuid' => (string) Str::uuid(),
        'hash' => hash('sha256', "q-{$suffix}-".Str::random(12)),
        'type_id' => $type->id,
        'content' => "Question {$suffix}",
        'options' => ['A' => 'Option A', 'B' => 'Option B'],
        'correct_options' => ['A'],
        'justifications' => ['Because A is correct'],
        'settings' => [],
        'status' => 'published',
    ]);

    $question->topics()->attach($topic->id);

    return $question;
}

test('computeAuthoritativeElapsedSeconds returns duration_seconds when started_at is null', function () {
    $service = new ExamSessionService;
    $assessment = new Assessment;
    $assessment->started_at = null;
    $assessment->duration_seconds = 120;

    expect($service->computeAuthoritativeElapsedSeconds($assessment))->toBe(120);
});

test('computeAuthoritativeElapsedSeconds computes elapsed time since started_at when present', function () {
    $service = new ExamSessionService;
    $assessment = new Assessment;
    $assessment->started_at = now()->subSeconds(300);
    $assessment->duration_seconds = 60;

    $elapsed = $service->computeAuthoritativeElapsedSeconds($assessment);
    expect($elapsed)->toBeGreaterThanOrEqual(300)
        ->toBeLessThanOrEqual(302);
});

test('isAssessmentExpired returns true when session elapsed exceeds limit', function () {
    $service = new ExamSessionService;
    $assessment = new Assessment;
    $assessment->started_at = now();

    expect($service->isAssessmentExpired($assessment, 3600, 3600))->toBeTrue()
        ->and($service->isAssessmentExpired($assessment, 3599, 3600))->toBeFalse();
});

test('isAssessmentExpired returns true when started_at elapsed exceeds limit', function () {
    $service = new ExamSessionService;
    $assessment = new Assessment;
    $assessment->started_at = now()->subSeconds(3605);

    expect($service->isAssessmentExpired($assessment, 100, 3600))->toBeTrue();
});

test('isAssessmentExpired returns false when limit is zero or negative', function () {
    $service = new ExamSessionService;
    $assessment = new Assessment;
    $assessment->started_at = now()->subSeconds(10000);

    expect($service->isAssessmentExpired($assessment, 5000, 0))->toBeFalse();
});

test('extendQuestionPoolIfNeeded appends question when weighted selection requires more questions', function () {
    $service = new ExamSessionService;
    $selectionService = app(ExamQuestionSelectionService::class);

    $course = Course::factory()->create();
    $domain = Domain::factory()->create(['course_id' => $course->id, 'weight_percentage' => 100]);
    $question1 = createTestQuestionForDomain($domain, 'w1');
    $question2 = createTestQuestionForDomain($domain, 'w2');

    $state = [
        'use_weighted_selection' => true,
        'current_index' => 1,
        'question_ids' => [$question1->id],
        'target_question_count' => 2,
        'weighted_domains' => [
            ['id' => $domain->id, 'weight' => 100],
        ],
        'exam_pool_only' => false,
    ];

    $extended = $service->extendQuestionPoolIfNeeded($course->id, $state, $selectionService);

    expect($extended)->toBeTrue()
        ->and($state['question_ids'])->toHaveCount(2)
        ->and($state['question_ids'][1])->toBe($question2->id);
});

test('extendQuestionPoolIfNeeded does not extend when not using weighted selection or already at target', function () {
    $service = new ExamSessionService;

    $state = [
        'use_weighted_selection' => false,
        'current_index' => 1,
        'question_ids' => [10],
        'target_question_count' => 2,
    ];

    expect($service->extendQuestionPoolIfNeeded(1, $state))->toBeFalse();
});
