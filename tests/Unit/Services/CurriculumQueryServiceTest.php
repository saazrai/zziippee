<?php

namespace Tests\Unit\Services;

use App\Models\Assessment;
use App\Models\Concept;
use App\Models\Course;
use App\Models\Domain;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Objective;
use App\Models\Product;
use App\Models\StudyNote;
use App\Models\Topic;
use App\Models\User;
use App\Services\CurriculumQueryService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('getActiveEnrollments and getDashboardData return correct structure for enrolled user', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create(['name' => 'Course 1', 'code' => 'C1']);
    $product = Product::factory()->for($course)->create(['name' => 'Product 1', 'slug' => 'p-1']);

    Enrollment::create([
        'user_id' => $user->id,
        'course_id' => $course->id,
        'product_id' => $product->id,
        'status' => 'active',
    ]);

    // Create completed exam
    Assessment::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'type' => 'exam',
        'status' => 'completed',
        'score' => 85,
        'correct_answers' => 85,
        'total_questions' => 100,
        'completed_at' => now(),
    ]);

    $service = app(CurriculumQueryService::class);
    $enrollments = $service->getActiveEnrollments($user);

    expect($enrollments)->toHaveCount(1)
        ->and($enrollments[0]['course']['name'])->toBe('Course 1')
        ->and($enrollments[0]['product']['slug'])->toBe('p-1');

    $dashboardNoUrls = $service->getDashboardData($user, withUrls: false);
    expect($dashboardNoUrls['stats']['enrolledCourses'])->toBe(1)
        ->and($dashboardNoUrls['stats']['examsCompleted'])->toBe(1)
        ->and($dashboardNoUrls['stats']['bestScore'])->toBe(85)
        ->and($dashboardNoUrls['recentResults'][0])->not->toHaveKey('url');

    $dashboardWithUrls = $service->getDashboardData($user, withUrls: true);
    expect($dashboardWithUrls['recentResults'][0])->toHaveKey('url')
        ->and($dashboardWithUrls['recentResults'][0]['url'])->toContain('p-1');
});

test('getDomainsList and getLatestDomainAssessments return domains and assessments', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $domain = Domain::factory()->for($course)->create(['number' => 1, 'name' => 'Domain 1']);
    $lesson = Lesson::factory()->for($course)->create(['number' => 1, 'name' => 'Lesson 1']);
    $objective = Objective::factory()->for($domain)->create();
    $topic = Topic::factory()->for($objective)->create();
    $lesson->topics()->attach($topic->id, ['order' => 1]);
    $concept = Concept::factory()->create();
    $topic->concepts()->attach($concept->id, ['order' => 1]);

    $product = Product::factory()->for($course)->create();

    Assessment::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'type' => 'domain',
        'status' => 'completed',
        'score' => 90,
        'total_questions' => 10,
        'metadata' => ['domain_id' => $domain->id],
    ]);

    $service = app(CurriculumQueryService::class);
    $domains = $service->getDomainsList($product, includeObjectives: false);
    expect($domains)->toHaveCount(1)
        ->and($domains[0]['name'])->toBe('Domain 1')
        ->and($domains[0]['lessons'])->toHaveCount(1)
        ->and($domains[0]['objectives_count'])->toBe(1)
        ->and($domains[0]['topics_count'])->toBe(1)
        ->and($domains[0]['concepts_count'])->toBe(1)
        ->and($domains[0])->not->toHaveKey('objectives');

    $domainsWithObjs = $service->getDomainsList($product, includeObjectives: true);
    expect($domainsWithObjs[0])->toHaveKey('objectives')
        ->and($domainsWithObjs[0]['objectives'])->toHaveCount(1);

    $latest = $service->getLatestDomainAssessments($product, $user, includeSelectedOptions: false);
    expect($latest)->toHaveCount(1)
        ->and((float) $latest[0]['score'])->toBe(90.0)
        ->and($latest[0]['responses'])->toBeArray();
});

test('getDomainDetailData returns detail data for domain', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $domain = Domain::factory()->for($course)->create();
    $product = Product::factory()->for($course)->create();

    Assessment::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'type' => 'domain',
        'status' => 'completed',
        'score' => 75,
        'total_questions' => 10,
        'duration_seconds' => 300,
        'metadata' => ['domain_id' => $domain->id],
    ]);

    $service = app(CurriculumQueryService::class);
    $data = $service->getDomainDetailData($product, $domain, $user, includeSelectedOptions: false);

    expect($data['totalQuestions'])->toBe(0)
        ->and($data['completedCount'])->toBe(1)
        ->and($data['bestScore'])->toBe(75.0)
        ->and((float) $data['assessmentData']['score'])->toBe(75.0);
});

test('getObjectivesList and getObjectiveDetailData return objective information', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $domain = Domain::factory()->for($course)->create();
    $objective = Objective::factory()->for($domain)->create(['number' => '1.1', 'name' => 'Obj 1']);
    $product = Product::factory()->for($course)->create();

    Assessment::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'type' => 'objective',
        'status' => 'completed',
        'score' => 80,
        'total_questions' => 5,
        'metadata' => ['objective_id' => $objective->id],
    ]);

    $service = app(CurriculumQueryService::class);
    $list = $service->getObjectivesList($product, $user);
    expect($list['domainsWithObjectives'])->toHaveCount(1)
        ->and($list['domainsWithObjectives'][0]['objectives'])->toHaveCount(1)
        ->and($list['latestAssessmentsWithResponses'])->toHaveCount(1);

    $detail = $service->getObjectiveDetailData($product, $objective, $user);
    expect($detail['bestScore'])->toBe(80.0)
        ->and($detail['completedCount'])->toBe(1)
        ->and($detail['topics'])->toBeArray();
});

test('getObjectivesList keeps a completed attempt reviewable even after a newer attempt is started', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();
    $domain = Domain::factory()->for($course)->create();
    $objective = Objective::factory()->for($domain)->create(['number' => '1.1']);
    $product = Product::factory()->for($course)->create();

    $completed = Assessment::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'type' => 'objective',
        'status' => 'completed',
        'score' => 80,
        'total_questions' => 5,
        'created_at' => now()->subHour(),
        'metadata' => ['objective_id' => $objective->id],
    ]);

    $resumable = Assessment::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'type' => 'objective',
        'status' => 'in_progress',
        'total_questions' => 8,
        'created_at' => now(),
        'metadata' => ['objective_id' => $objective->id],
    ]);

    $service = app(CurriculumQueryService::class);
    $list = $service->getObjectivesList($product, $user);

    expect($list['latestAssessmentsWithResponses'][$objective->id]['id'])->toBe($resumable->id)
        ->and($list['latestAssessmentsWithResponses'][$objective->id]['status'])->toBe('in_progress')
        ->and($list['latestCompletedAssessmentsWithResponses'][$objective->id]['id'])->toBe($completed->id)
        ->and((float) $list['latestCompletedAssessmentsWithResponses'][$objective->id]['score'])->toBe(80.0);
});

test('getProductCourseStats and getStudyIndexData return product stats and study notes listing', function () {
    $course = Course::factory()->create();
    $domain = Domain::factory()->for($course)->create();
    $objective = Objective::factory()->for($domain)->create();
    $topic = Topic::factory()->for($objective)->create(['name' => 'Topic A', 'slug' => 'topic-a']);
    $product = Product::factory()->for($course)->create();

    StudyNote::factory()->create([
        'topic_id' => $topic->id,
        'title' => 'Study Note A',
        'is_active' => true,
    ]);

    $service = app(CurriculumQueryService::class);
    $stats = $service->getProductCourseStats($product);
    expect($stats['totalDomains'])->toBe(1)
        ->and($stats['totalStudyNotes'])->toBe(1);

    $studyIndex = $service->getStudyIndexData($product);
    expect($studyIndex)->toHaveKey('topic-a')
        ->and($studyIndex['topic-a']['studyNote']['title'])->toBe('Study Note A');
});
