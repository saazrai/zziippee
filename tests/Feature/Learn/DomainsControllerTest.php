<?php

namespace Tests\Feature\Learn;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Assessment;
use App\Models\Domain;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
    ]);
});

function domainsEnrolledUser(Product $product): User
{
    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);
    $order = Order::factory()->create(['user_id' => $user->id, 'status' => 'paid']);
    OrderItem::factory()->create(['order_id' => $order->id, 'product_id' => $product->id]);

    return $user;
}

test('guest is redirected to login when visiting domains index', function () {
    $product = Product::factory()->create();

    $response = $this->get(route('learn.domains.index', $product->slug));

    $response->assertRedirect(route('login'));
});

test('unenrolled user cannot access domains index', function () {
    $product = Product::factory()->create();
    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);

    $response = $this->actingAs($user)->get(route('learn.domains.index', $product->slug));

    $response->assertRedirect();
    $response->assertSessionHas('error');
});

test('enrolled user can access domains index', function () {
    $product = Product::factory()->create();
    $user = domainsEnrolledUser($product);

    $response = $this->actingAs($user)->get(route('learn.domains.index', $product->slug));

    $response->assertOk();
});

test('domains index returns correct inertia component and props', function () {
    $product = Product::factory()->create();
    $user = domainsEnrolledUser($product);

    $response = $this->actingAs($user)->get(route('learn.domains.index', $product->slug));

    $response->assertInertia(fn ($page) => $page
        ->component('learn/domains/Index')
        ->has('product.id')
        ->has('product.name')
        ->has('product.slug')
        ->has('course.id')
        ->has('course.name')
        ->has('course.code')
        ->has('domains')
        ->has('latestAssessments')
    );
});

test('domains index lists all domains for the product course', function () {
    $product = Product::factory()->create();
    $course = $product->course;
    Domain::factory()->count(4)->create(['course_id' => $course->id]);
    $user = domainsEnrolledUser($product);

    $response = $this->actingAs($user)->get(route('learn.domains.index', $product->slug));

    $response->assertInertia(fn ($page) => $page
        ->has('domains', 4)
    );
});

test('domain entries contain expected fields', function () {
    $product = Product::factory()->create();
    $course = $product->course;
    Domain::factory()->create(['course_id' => $course->id]);
    $user = domainsEnrolledUser($product);

    $response = $this->actingAs($user)->get(route('learn.domains.index', $product->slug));

    $response->assertInertia(fn ($page) => $page
        ->has('domains.0.id')
        ->has('domains.0.number')
        ->has('domains.0.name')
        ->has('domains.0.slug')
        ->has('domains.0.lessons')
    );
});

test('attempts page lists every attempt for the domain newest first with summary stats', function () {
    $product = Product::factory()->create();
    $course = $product->course;
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    $user = domainsEnrolledUser($product);

    $baseAttempt = [
        'user_id' => $user->id,
        'product_id' => $product->id,
        'type' => 'domain',
        'answered_questions' => 10,
        'correct_answers' => 0,
        'metadata' => ['domain_id' => $domain->id, 'question_ids' => []],
    ];

    $oldest = createAssessmentAt($baseAttempt + [
        'status' => 'completed',
        'total_questions' => 10,
        'score' => 60,
        'started_at' => now()->subDays(2),
        'completed_at' => now()->subDays(2),
    ], now()->subDays(2));
    $newest = createAssessmentAt($baseAttempt + [
        'status' => 'completed',
        'total_questions' => 10,
        'score' => 90,
        'started_at' => now()->subDay(),
        'completed_at' => now()->subDay(),
    ], now()->subDay());
    $paused = createAssessmentAt($baseAttempt + [
        'status' => 'paused',
        'total_questions' => 10,
        'score' => null,
        'started_at' => now(),
    ], now());

    $response = $this->actingAs($user)->get(route('learn.domains.test.attempts', [$product->slug, $domain->slug]));

    $response->assertOk();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('learn/domains/Attempts')
        ->has('attempts', 3)
        ->where('attempts.0.id', $paused->id)
        ->where('attempts.0.can_resume', true)
        ->where('attempts.1.id', $newest->id)
        ->where('attempts.2.id', $oldest->id)
        ->where('summary.count', 2)
        ->where('summary.bestScore', fn ($score) => (float) $score === 90.0)
        ->where('summary.latestScore', fn ($score) => (float) $score === 90.0)
        ->where('summary.hasPrevious', true)
    );
});

test('domain attempts page does not leak another users assessments for the same domain', function () {
    $product = Product::factory()->create();
    $course = $product->course;
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    $owner = domainsEnrolledUser($product);

    $otherUser = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);
    Assessment::create([
        'user_id' => $otherUser->id,
        'product_id' => $product->id,
        'type' => 'domain',
        'status' => 'completed',
        'total_questions' => 10,
        'answered_questions' => 10,
        'correct_answers' => 10,
        'score' => 100,
        'started_at' => now(),
        'completed_at' => now(),
        'metadata' => ['domain_id' => $domain->id, 'question_ids' => []],
    ]);

    $response = $this->actingAs($owner)->get(route('learn.domains.test.attempts', [$product->slug, $domain->slug]));

    $response->assertOk();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('learn/domains/Attempts')
        ->has('attempts', 0)
        ->where('summary.count', 0)
    );
});

test('submit grades every answer against correct_options and finalizes the assessment score', function () {
    $product = Product::factory()->create();
    $course = $product->course;
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    $user = domainsEnrolledUser($product);

    $correctQuestion = Question::factory()->create(['correct_options' => ['A']]);
    $wrongQuestion = Question::factory()->create(['correct_options' => ['B']]);

    $assessment = Assessment::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'type' => 'domain',
        'status' => 'in_progress',
        'total_questions' => 2,
        'answered_questions' => 0,
        'correct_answers' => 0,
        'started_at' => now(),
        'metadata' => ['domain_id' => $domain->id, 'question_ids' => [$correctQuestion->id, $wrongQuestion->id]],
    ]);

    $response = $this->actingAs($user)->post(route('learn.domains.test.submit', [$product->slug, $domain->slug, $assessment->id]), [
        'answers' => [
            ['question_id' => $correctQuestion->id, 'selected_options' => ['A']],
            ['question_id' => $wrongQuestion->id, 'selected_options' => ['A']],
        ],
    ]);

    $response->assertRedirect(route('learn.domains.test.review', [$product->slug, $domain->slug, $assessment->id]));

    $assessment->refresh();
    expect($assessment->status)->toBe('completed');
    expect($assessment->answered_questions)->toBe(2);
    expect($assessment->correct_answers)->toBe(1);
    expect((float) $assessment->score)->toBe(50.0);
    expect($assessment->completed_at)->not->toBeNull();
});
