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

    expect($band['level'])->toBe($expectedLevel);
    expect($band['label'])->toBe($expectedLabel);
})->with('score bands');

test('bandForScore includes the canonical color for its level', function (float $score, int $expectedLevel) {
    $band = $this->service->bandForScore($score);

    expect($band['color'])->toBe($this->service->colorsForLevel($expectedLevel));
})->with('score bands');

test('colorsForLevel returns light and dark hex variants for every level, split at the exam-ready line', function () {
    // Below 70% (Foundational/Emerging/Developing): red or amber.
    expect($this->service->colorsForLevel(1))->toBe([
        'light' => ['text' => '#B91C1C', 'bg' => '#FEF2F2', 'border' => '#FECACA', 'dot' => '#B91C1C'],
        'dark' => ['text' => '#FCA5A5', 'bg' => '#450A0A', 'border' => '#991B1B', 'dot' => '#FCA5A5'],
    ]);
    expect($this->service->colorsForLevel(2))->toBe([
        'light' => ['text' => '#EF4444', 'bg' => '#FEF2F2', 'border' => '#FECACA', 'dot' => '#EF4444'],
        'dark' => ['text' => '#F87171', 'bg' => '#450A0A', 'border' => '#991B1B', 'dot' => '#F87171'],
    ]);
    expect($this->service->colorsForLevel(3))->toBe([
        'light' => ['text' => '#D97706', 'bg' => '#FFFBEB', 'border' => '#FDE68A', 'dot' => '#D97706'],
        'dark' => ['text' => '#FBBF24', 'bg' => '#451A03', 'border' => '#92400E', 'dot' => '#FBBF24'],
    ]);

    // At/above 70% (Proficient/Advanced): green. Expert alone: blue.
    expect($this->service->colorsForLevel(4))->toBe([
        'light' => ['text' => '#10B981', 'bg' => '#ECFDF5', 'border' => '#A7F3D0', 'dot' => '#10B981'],
        'dark' => ['text' => '#6EE7B7', 'bg' => '#022C22', 'border' => '#065F46', 'dot' => '#6EE7B7'],
    ]);
    expect($this->service->colorsForLevel(5))->toBe([
        'light' => ['text' => '#047857', 'bg' => '#ECFDF5', 'border' => '#A7F3D0', 'dot' => '#047857'],
        'dark' => ['text' => '#34D399', 'bg' => '#022C22', 'border' => '#065F46', 'dot' => '#34D399'],
    ]);
    expect($this->service->colorsForLevel(6))->toBe([
        'light' => ['text' => '#2563EB', 'bg' => '#EFF6FF', 'border' => '#BFDBFE', 'dot' => '#2563EB'],
        'dark' => ['text' => '#60A5FA', 'bg' => '#172554', 'border' => '#1E40AF', 'dot' => '#60A5FA'],
    ]);
});

test('colorsForLevel falls back to a neutral gray for a null or out-of-range level', function () {
    $neutral = [
        'light' => ['text' => '#9CA3AF', 'bg' => '#F9FAFB', 'border' => '#E5E7EB', 'dot' => '#9CA3AF'],
        'dark' => ['text' => '#6B7280', 'bg' => '#1F2937', 'border' => '#374151', 'dot' => '#6B7280'],
    ];

    expect($this->service->colorsForLevel(null))->toBe($neutral);
    expect($this->service->colorsForLevel(0))->toBe($neutral);
    expect($this->service->colorsForLevel(7))->toBe($neutral);
});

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
