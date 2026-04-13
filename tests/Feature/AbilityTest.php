<?php

use App\Models\Ability;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
});

test('regular user cannot access abilities', function () {
    $abilities = Ability::all();

    expect($abilities)->toHaveCount(0);
});

test('ability can be created with required fields', function () {
    $ability = Ability::create([
        'user_id' => $this->user->id,
        'domain_id' => null,
        'score' => 0.75,
        'questions_answered' => 10,
    ]);

    expect($ability)->toBeInstanceOf(Ability::class);
    expect($ability->id)->toBeGreaterThan(0);
    expect($ability->user_id)->toBe($this->user->id);
    expect($ability->domain_id)->toBeNull();
    expect((float) $ability->score)->toBe(0.75);
    expect($ability->questions_answered)->toBe(10);
});

test('ability belongs to user', function () {
    $ability = Ability::create([
        'user_id' => $this->user->id,
        'domain_id' => null,
        'score' => 0.75,
        'questions_answered' => 10,
    ]);

    $ability->refresh();
    expect($ability->user->id)->toBe($this->user->id);
});

test('ability has correct fillable fields', function () {
    $ability = Ability::make();

    expect($ability->getFillable())->toContain('user_id');
    expect($ability->getFillable())->toContain('domain_id');
    expect($ability->getFillable())->toContain('score');
    expect($ability->getFillable())->toContain('questions_answered');
});

test('ability has correct casts', function () {
    $ability = Ability::make();

    expect($ability->getCasts())->toHaveKey('score');
    expect($ability->getCasts()['score'])->toBe('decimal:4');
});

test('ability can be updated', function () {
    $ability = Ability::create([
        'user_id' => $this->user->id,
        'domain_id' => null,
        'score' => 0.75,
        'questions_answered' => 10,
    ]);

    $ability->update([
        'score' => 0.85,
        'questions_answered' => 15,
    ]);

    $ability->refresh();

    expect((float) $ability->score)->toBe(0.85);
    expect($ability->questions_answered)->toBe(15);
});

test('ability can be deleted', function () {
    $ability = Ability::create([
        'user_id' => $this->user->id,
        'domain_id' => null,
        'score' => 0.75,
        'questions_answered' => 10,
    ]);

    $ability->delete();

    expect(Ability::find($ability->id))->toBeNull();
});
