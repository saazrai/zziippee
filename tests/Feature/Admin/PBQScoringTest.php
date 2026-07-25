<?php

namespace Tests\Feature\Admin;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\PBQ;
use App\Models\PBQAttempt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
    ]);

    Permission::create(['name' => 'access admin panel']);
    Permission::create(['name' => 'manage pbqs']);

    $this->adminRole = Role::create(['name' => 'admin']);
    $this->adminRole->givePermissionTo(['manage pbqs']);

    $this->adminUser = User::factory()->create([
        'is_active' => true,
        'two_factor_confirmed_at' => now(),
        'two_factor_secret' => 'test-secret',
    ]);
    $this->adminUser->assignRole('admin');

    $this->userRole = Role::create(['name' => 'user']);
    $this->regularUser = User::factory()->create(['is_active' => true]);
    $this->regularUser->assignRole('user');
});

test('PBQAttempt calculates score correctly for correct answers', function () {
    $pbqConfig = [
        'components' => [
            [
                'id' => 'comp_1',
                'type' => 'text_input',
                'label' => 'Question 1',
                'correct_answers' => ['correct'],
                'scorable' => true,
            ],
            [
                'id' => 'comp_2',
                'type' => 'text_input',
                'label' => 'Question 2',
                'correct_answers' => ['answer1', 'answer2'],
                'scorable' => true,
            ],
        ],
        'scoring' => [
            'per_component_correct' => 10,
        ],
        'constraints' => [],
    ];

    $attempt = PBQAttempt::factory()->create([
        'answers' => [
            'comp_1' => ['correct'],
            'comp_2' => ['answer1', 'answer2'],
        ],
    ]);

    $result = $attempt->calculateScore($pbqConfig);

    expect($result['score'])->toEqual(100);
    expect($result['total'])->toEqual(20);
    expect($result['totalScore'])->toEqual(20);
    expect($result['correct'])->toEqual(2);
    expect($result['incorrect'])->toEqual(0);
});

test('PBQAttempt calculates score correctly for incorrect answers', function () {
    $pbqConfig = [
        'components' => [
            [
                'id' => 'comp_1',
                'type' => 'text_input',
                'label' => 'Question 1',
                'correct_answers' => ['correct'],
                'scorable' => true,
            ],
        ],
        'scoring' => [
            'per_component_correct' => 10,
        ],
        'constraints' => [],
    ];

    $attempt = PBQAttempt::factory()->create([
        'answers' => [
            'comp_1' => ['wrong'],
        ],
    ]);

    $result = $attempt->calculateScore($pbqConfig);

    expect($result['score'])->toEqual(0);
    expect($result['total'])->toEqual(10);
    expect($result['totalScore'])->toEqual(0);
    expect($result['correct'])->toEqual(0);
    expect($result['incorrect'])->toEqual(1);
});

test('PBQAttempt calculates partial score for partially correct answers', function () {
    $pbqConfig = [
        'components' => [
            [
                'id' => 'comp_1',
                'type' => 'text_input',
                'label' => 'Question 1',
                'correct_answers' => ['answer1', 'answer2', 'answer3'],
                'scorable' => true,
            ],
        ],
        'scoring' => [
            'per_component_correct' => 10,
        ],
        'constraints' => [],
    ];

    $attempt = PBQAttempt::factory()->create([
        'answers' => [
            'comp_1' => ['answer1', 'answer2'], // 2 out of 3 correct
        ],
    ]);

    $result = $attempt->calculateScore($pbqConfig);

    expect($result['score'])->toEqual(66.67);
    expect($result['total'])->toEqual(10);
    expect($result['totalScore'])->toEqual(6.67);
});

test('PBQAttempt calculates ordered drag sequence score correctly', function () {
    $pbqConfig = [
        'components' => [
            [
                'id' => 'comp_1',
                'type' => 'drag_target',
                'label' => 'Order these items',
                'correct_answers' => ['first', 'second', 'third'],
                'scorable' => true,
            ],
        ],
        'scoring' => [
            'per_component_correct' => 10,
        ],
        'constraints' => [],
    ];

    // Correct ordered sequence
    $attempt = PBQAttempt::factory()->create([
        'answers' => [
            'comp_1' => ['first', 'second', 'third'],
        ],
    ]);

    $result = $attempt->calculateScore($pbqConfig);

    expect($result['score'])->toEqual(100);
    expect($result['correct'])->toEqual(1);
});

test('PBQAttempt calculates ordered drag sequence partial score', function () {
    $pbqConfig = [
        'components' => [
            [
                'id' => 'comp_1',
                'type' => 'drag_target',
                'label' => 'Order these items',
                'correct_answers' => ['first', 'second', 'third'],
                'scorable' => true,
            ],
        ],
        'scoring' => [
            'per_component_correct' => 10,
        ],
        'constraints' => [],
    ];

    // Partially correct ordered sequence
    $attempt = PBQAttempt::factory()->create([
        'answers' => [
            'comp_1' => ['first', 'wrong', 'third'],
        ],
    ]);

    $result = $attempt->calculateScore($pbqConfig);

    // 2 out of 3 in correct positions
    expect($result['score'])->toEqual(66.67);
    expect($result['incorrect'])->toEqual(1);
});

test('PBQAttempt skips non-scorable components', function () {
    $pbqConfig = [
        'components' => [
            [
                'id' => 'comp_1',
                'type' => 'text_input',
                'label' => 'Scorable',
                'correct_answers' => ['correct'],
                'scorable' => true,
            ],
            [
                'id' => 'comp_2',
                'type' => 'info_panel',
                'label' => 'Not scorable',
                'scorable' => false,
            ],
        ],
        'scoring' => [
            'per_component_correct' => 10,
        ],
        'constraints' => [],
    ];

    $attempt = PBQAttempt::factory()->create([
        'answers' => [
            'comp_1' => ['correct'],
        ],
    ]);

    $result = $attempt->calculateScore($pbqConfig);

    expect($result['total'])->toEqual(10);
    expect($result['score'])->toEqual(100);
    expect($result['correct'])->toEqual(1);
});

test('PBQAttempt handles skipped answers when min_answers is set', function () {
    $pbqConfig = [
        'components' => [
            [
                'id' => 'comp_1',
                'type' => 'text_input',
                'label' => 'Question 1',
                'correct_answers' => ['correct'],
                'scorable' => true,
            ],
            [
                'id' => 'comp_2',
                'type' => 'text_input',
                'label' => 'Question 2',
                'correct_answers' => ['answer'],
                'scorable' => true,
            ],
        ],
        'scoring' => [
            'per_component_correct' => 10,
        ],
        'constraints' => [
            'min_answers' => 1,
        ],
    ];

    $attempt = PBQAttempt::factory()->create([
        'answers' => [
            'comp_1' => ['correct'],
            'comp_2' => [], // Unanswered
        ],
    ]);

    $result = $attempt->calculateScore($pbqConfig);

    expect($result['skipped'])->toEqual(1);
    expect($result['correct'])->toEqual(1);
    expect($result['details'])->toHaveCount(2);

    $skippedComponent = collect((array) $result['details'])->firstWhere('component_id', 'comp_2');
    expect($skippedComponent['is_skipped'])->toBeTrue();
});

test('PBQAttempt returns empty result for empty answers', function () {
    $pbqConfig = [
        'components' => [
            [
                'id' => 'comp_1',
                'type' => 'text_input',
                'label' => 'Question 1',
                'correct_answers' => ['correct'],
                'scorable' => true,
            ],
        ],
        'scoring' => [
            'per_component_correct' => 10,
        ],
        'constraints' => [],
    ];

    $attempt = PBQAttempt::factory()->create([
        'answers' => [],
    ]);

    $result = $attempt->calculateScore($pbqConfig);

    expect($result['score'])->toEqual(0);
    expect($result['incorrect'])->toEqual(1);
});

test('PBQAttempt handles null answers gracefully', function () {
    $pbqConfig = [
        'components' => [
            [
                'id' => 'comp_1',
                'type' => 'text_input',
                'label' => 'Question 1',
                'correct_answers' => ['correct'],
                'scorable' => true,
            ],
        ],
        'scoring' => [
            'per_component_correct' => 10,
        ],
        'constraints' => [],
    ];

    $attempt = PBQAttempt::factory()->create([
        'answers' => null,
    ]);

    $result = $attempt->calculateScore($pbqConfig);

    expect($result['score'])->toEqual(0);
});

test('PBQAttempt saveResult persists scoring data', function () {
    $attempt = PBQAttempt::factory()->create([
        'answers' => ['comp_1' => ['correct']],
    ]);

    $result = [
        'score' => 100,
        'total' => 10,
        'totalScore' => 10,
        'correct' => 1,
        'incorrect' => 0,
        'skipped' => 0,
        'details' => [
            [
                'component_id' => 'comp_1',
                'component_label' => 'Question 1',
                'correct_answers' => ['correct'],
                'user_answers' => ['correct'],
                'is_correct' => true,
                'is_skipped' => false,
                'is_not_scored' => false,
                'score' => 10,
            ],
        ],
    ];

    $attempt->saveResult($result);

    $attempt->refresh();

    expect($attempt->score)->toEqual(100);
    expect($attempt->total)->toEqual(10);
    expect($attempt->correct)->toEqual(1);
    expect($attempt->incorrect)->toEqual(0);
    expect($attempt->result)->toBeArray();
    expect($attempt->component_details)->toBeArray();
});

test('PBQ model has many attempts relationship', function () {
    $pbq = PBQ::factory()->create();
    PBQAttempt::factory()->count(3)->create([
        'pbq_id' => $pbq->id,
    ]);

    expect($pbq->attempts)->toHaveCount(3);
});

test('PBQAttempt belongs to user relationship', function () {
    $attempt = PBQAttempt::factory()->create();

    expect($attempt->user)->not->toBeNull();
    expect($attempt->user)->toBeInstanceOf(User::class);
});

test('PBQAttempt belongs to PBQ relationship', function () {
    $attempt = PBQAttempt::factory()->create();

    expect($attempt->pbq)->not->toBeNull();
    expect($attempt->pbq)->toBeInstanceOf(PBQ::class);
});

test('PBQAttempt scopes work correctly', function () {
    $pbq = PBQ::factory()->create();

    PBQAttempt::factory()->inProgress()->create([
        'user_id' => $this->regularUser->id,
        'pbq_id' => $pbq->id,
    ]);

    PBQAttempt::factory()->submitted()->create([
        'user_id' => $this->regularUser->id,
        'pbq_id' => $pbq->id,
    ]);

    $inProgress = PBQAttempt::inProgress()->forUser($this->regularUser->id)->get();
    expect($inProgress)->toHaveCount(1);

    $submitted = PBQAttempt::submitted()->forUser($this->regularUser->id)->get();
    expect($submitted)->toHaveCount(1);
});
