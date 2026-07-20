<?php

use App\Models\Course;
use App\Models\Domain;
use App\Models\LearnerProficiency;
use App\Models\Objective;
use App\Models\Product;
use App\Models\User;
use App\Services\LearnerProficiencyService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->service = new LearnerProficiencyService;
});

dataset('score bands', [
    'Expert floor' => [90.0, 6, 'Expert'],
    'Expert ceiling' => [100.0, 6, 'Expert'],
    'just below Expert' => [89.99, 5, 'Advanced'],
    'Advanced floor' => [80.0, 5, 'Advanced'],
    'just below Advanced' => [79.99, 4, 'Proficient'],
    'Proficient floor' => [70.0, 4, 'Proficient'],
    'just below Proficient' => [69.99, 3, 'Developing'],
    'Developing floor' => [60.0, 3, 'Developing'],
    'just below Developing' => [59.99, 2, 'Emerging'],
    'Emerging floor' => [40.0, 2, 'Emerging'],
    'just below Emerging' => [39.99, 1, 'Foundational'],
    'zero score' => [0.0, 1, 'Foundational'],
]);

test('bandForScore maps score to canonical six-band level and label', function (float $score, int $expectedLevel, string $expectedLabel) {
    $band = $this->service->bandForScore($score);

    expect($band)->toBe(['level' => $expectedLevel, 'label' => $expectedLabel]);
})->with('score bands');

test('recomputeForObjective derives level and label from the assessment score, not an adaptive mastery level', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $domain = Domain::factory()->for($course)->create();
    $objective = Objective::factory()->for($domain)->create();
    $product = Product::factory()->for($course)->create();

    // A high adaptive difficulty tier reached must NOT drive the label when the score is low.
    $this->service->recomputeForObjective(
        $user->id,
        $product->id,
        $objective->id,
        (string) Str::uuid(),
        55.56,
    );

    $proficiency = LearnerProficiency::where('user_id', $user->id)
        ->where('product_id', $product->id)
        ->where('scope_type', 'objective')
        ->where('scope_id', $objective->id)
        ->first();

    expect($proficiency->proficiency_level)->toBe(2)
        ->and($proficiency->proficiency_label)->toBe('Emerging')
        ->and((float) $proficiency->proficiency_score)->toBe(55.56);
});

test('recomputeForObjective cascades a score-derived band up to domain and course scope', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $domain = Domain::factory()->for($course)->create(['weight_percentage' => 100]);
    $objective = Objective::factory()->for($domain)->create();
    $product = Product::factory()->for($course)->create();

    $this->service->recomputeForObjective(
        $user->id,
        $product->id,
        $objective->id,
        (string) Str::uuid(),
        82.0,
    );

    $domainRow = LearnerProficiency::where('user_id', $user->id)
        ->where('product_id', $product->id)
        ->where('scope_type', 'domain')
        ->where('scope_id', $domain->id)
        ->first();

    $courseRow = LearnerProficiency::where('user_id', $user->id)
        ->where('product_id', $product->id)
        ->where('scope_type', 'course')
        ->where('scope_id', $course->id)
        ->first();

    expect($domainRow->proficiency_level)->toBe(5)
        ->and($domainRow->proficiency_label)->toBe('Advanced')
        ->and($courseRow->proficiency_level)->toBe(5)
        ->and($courseRow->proficiency_label)->toBe('Advanced');
});

test('recomputeForObjective tracks best_level as the highest score band ever achieved', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $domain = Domain::factory()->for($course)->create();
    $objective = Objective::factory()->for($domain)->create();
    $product = Product::factory()->for($course)->create();

    $this->service->recomputeForObjective($user->id, $product->id, $objective->id, (string) Str::uuid(), 95.0);
    $this->service->recomputeForObjective($user->id, $product->id, $objective->id, (string) Str::uuid(), 45.0);

    $proficiency = LearnerProficiency::where('user_id', $user->id)
        ->where('scope_type', 'objective')
        ->where('scope_id', $objective->id)
        ->first();

    expect($proficiency->best_level)->toBe(6)
        ->and($proficiency->proficiency_level)->toBe(2)
        ->and($proficiency->attempts_count)->toBe(2);
});
