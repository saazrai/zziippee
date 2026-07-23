<?php

use App\Services\ConceptMasteryService;

beforeEach(function (): void {
    $this->service = new ConceptMasteryService;
});

test('conceptWeakness with no attempts falls back to the cold-start prior', function () {
    $weakness = $this->service->conceptWeakness([], priorMean: 0.7);

    expect(round($weakness, 6))->toBe(0.3);
});

test('conceptWeakness for recent all-correct attempts is low but floored at epsilon', function () {
    $attempts = [
        ['correct' => true, 'age_days' => 0.0],
        ['correct' => true, 'age_days' => 0.0],
        ['correct' => true, 'age_days' => 0.0],
    ];

    $weakness = $this->service->conceptWeakness($attempts);

    expect($weakness)->toBeGreaterThanOrEqual(0.05);
    expect($weakness)->toBeLessThan(0.3);
});

test('conceptWeakness for recent all-incorrect attempts is high', function () {
    $attempts = [
        ['correct' => false, 'age_days' => 0.0],
        ['correct' => false, 'age_days' => 0.0],
        ['correct' => false, 'age_days' => 0.0],
    ];

    $weakness = $this->service->conceptWeakness($attempts);

    expect($weakness)->toBeGreaterThan(0.6);
});

test('conceptWeakness never drops below the epsilon floor even at perfect accuracy', function () {
    $attempts = array_fill(0, 20, ['correct' => true, 'age_days' => 0.0]);

    $weakness = $this->service->conceptWeakness($attempts, epsilon: 0.05);

    expect($weakness)->toBe(0.05);
});

test('conceptWeakness decays old wrong answers back toward the prior', function () {
    $recentWrong = $this->service->conceptWeakness([
        ['correct' => false, 'age_days' => 0.0],
    ]);

    $oldWrong = $this->service->conceptWeakness([
        ['correct' => false, 'age_days' => 200.0],
    ], halfLifeDays: 14.0);

    // An old miss should carry far less weight than a recent one, so its
    // weakness should sit much closer to the neutral 1-priorMean baseline.
    expect($oldWrong)->toBeLessThan($recentWrong);
    expect($oldWrong)->toBeLessThan(0.35);
});

test('conceptWeakness shrinks a single wrong attempt instead of spiking to 1.0', function () {
    $weakness = $this->service->conceptWeakness([
        ['correct' => false, 'age_days' => 0.0],
    ]);

    expect($weakness)->toBeLessThan(1.0);
    expect($weakness)->toBeGreaterThan(0.3);
});

test('conceptWeakness ranks a concept with worse recent performance higher than one with better performance', function () {
    $weakConcept = $this->service->conceptWeakness([
        ['correct' => false, 'age_days' => 1.0],
        ['correct' => false, 'age_days' => 2.0],
        ['correct' => true, 'age_days' => 3.0],
    ]);

    $strongConcept = $this->service->conceptWeakness([
        ['correct' => true, 'age_days' => 1.0],
        ['correct' => true, 'age_days' => 2.0],
        ['correct' => false, 'age_days' => 3.0],
    ]);

    expect($weakConcept)->toBeGreaterThan($strongConcept);
});
