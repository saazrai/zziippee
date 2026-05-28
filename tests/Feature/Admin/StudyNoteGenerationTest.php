<?php

namespace Tests\Feature\Admin;

use App\Exceptions\AIGenerationException;
use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Course;
use App\Models\Domain;
use App\Models\Lesson;
use App\Models\Objective;
use App\Models\Product;
use App\Models\StudyNote;
use App\Models\StudyNoteBlock;
use App\Models\Topic;
use App\Models\User;
use App\Services\StudyNoteGenerationService;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
        VerifyCsrfToken::class,
        ValidateCsrfToken::class,
    ]);

    Permission::create(['name' => 'access admin panel']);
    Permission::create(['name' => 'manage catalog']);

    $this->adminRole = Role::create(['name' => 'admin']);
    $this->adminRole->givePermissionTo(['access admin panel', 'manage catalog']);

    $this->adminUser = User::factory()->create(['is_active' => true]);
    $this->adminUser->assignRole('admin');

    $this->regularUser = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);
});

// ── Generate Form ─────────────────────────────────────────────────────────────

test('guest is redirected to login when visiting generate form', function () {
    $response = $this->get(route('admin.content.study-notes.generate'));

    $response->assertRedirect(route('login'));
});

test('non-admin user cannot access generate form', function () {
    $response = $this->actingAs($this->regularUser)->get(route('admin.content.study-notes.generate'));

    // AdminAccess middleware returns 404 to non-admins to hide route existence
    $response->assertNotFound();
});

test('admin can access generate form', function () {
    $response = $this->actingAs($this->adminUser)->get(route('admin.content.study-notes.generate'));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('admin/study-notes/Generate')
        ->has('courses')
        ->has('providers')
        ->has('defaultProvider')
        ->has('providerModels')
    );
});

test('generate form with course_id loads course outline', function () {
    $course = Course::factory()->create();

    $response = $this->actingAs($this->adminUser)->get(
        route('admin.content.study-notes.generate', ['course_id' => $course->id])
    );

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->has('course')
    );
});

// ── Workspace Generate Form ───────────────────────────────────────────────────

test('admin can access workspace generate form', function () {
    $product = Product::factory()->create();
    $course = $product->course;
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    $objective = Objective::factory()->create(['domain_id' => $domain->id]);
    $topic = Topic::factory()->create(['objective_id' => $objective->id]);

    $response = $this->actingAs($this->adminUser)->get(
        route('admin.learn.study-notes.workspace.generate', [
            'product' => $product->slug,
            'topicSlug' => $topic->slug,
        ])
    );

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('admin/study-notes/Generate')
        ->has('selectedTopic.id')
        ->has('selectedTopic.name')
        ->has('selectedTopic.slug')
        ->where('productSlug', $product->slug)
    );
});

test('workspace generate form returns 404 for unknown topic slug', function () {
    $product = Product::factory()->create();

    $response = $this->actingAs($this->adminUser)->get(
        route('admin.learn.study-notes.workspace.generate', [
            'product' => $product->slug,
            'topicSlug' => 'does-not-exist',
        ])
    );

    $response->assertNotFound();
});

// ── Generate Tree ─────────────────────────────────────────────────────────────

test('admin can fetch the domain-lesson-topic navigation tree', function () {
    $course = Course::factory()->create();

    $response = $this->actingAs($this->adminUser)->getJson(
        route('admin.content.study-notes.generate.tree', ['course_id' => $course->id])
    );

    $response->assertOk();
    $response->assertJsonStructure([]);
});

test('generate tree requires a valid course_id', function () {
    $response = $this->actingAs($this->adminUser)->getJson(
        route('admin.content.study-notes.generate.tree', ['course_id' => 99999])
    );

    $response->assertUnprocessable();
    $response->assertJsonValidationErrors(['course_id']);
});

test('non-admin cannot fetch generate tree', function () {
    $course = Course::factory()->create();

    $response = $this->actingAs($this->regularUser)->getJson(
        route('admin.content.study-notes.generate.tree', ['course_id' => $course->id])
    );

    // AdminAccess middleware returns 404 to non-admins to hide route existence
    $response->assertNotFound();
});

// ── Generate Prompt ───────────────────────────────────────────────────────────

test('admin can fetch the raw prompt for a topic', function () {
    $this->withoutMiddleware();

    $course = Course::factory()->create();
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    $lesson = Lesson::factory()->create(['domain_id' => $domain->id]);
    $objective = Objective::factory()->create(['domain_id' => $domain->id]);
    $topic = Topic::factory()->create(['objective_id' => $objective->id]);

    $this->mock(StudyNoteGenerationService::class, function ($mock) {
        $mock->shouldReceive('buildPrompt')->once()->andReturn('You are an expert...');
    });

    $token = csrf_token();
    $response = $this->actingAs($this->adminUser)
        ->withSession(['_token' => $token])
        ->postJson(
            route('admin.content.study-notes.generate.prompt'),
            [
                'course_id' => $course->id,
                'domain' => $domain->name,
                'lesson' => $lesson->name,
                'topic' => $topic->name,
            ],
            [
                'X-CSRF-TOKEN' => $token,
                'X-Requested-With' => 'XMLHttpRequest',
            ]
        );

    $response->assertOk();
    $response->assertJsonStructure(['prompt', 'provider', 'model']);
    $response->assertJsonPath('prompt', 'You are an expert...');
});

// ── Generate (blocking preview) ───────────────────────────────────────────────

test('admin can generate a study note preview', function () {
    $this->withoutMiddleware();

    $course = Course::factory()->create();
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    $lesson = Lesson::factory()->create(['domain_id' => $domain->id]);
    $objective = Objective::factory()->create(['domain_id' => $domain->id]);
    $topic = Topic::factory()->create(['objective_id' => $objective->id]);

    $fakeResult = [
        'title' => 'Generated Note',
        'blocks' => [],
        'prompt' => 'test prompt',
    ];

    $this->mock(StudyNoteGenerationService::class, function ($mock) use ($fakeResult) {
        $mock->shouldReceive('generatePreview')->once()->andReturn($fakeResult);
    });

    $token = csrf_token();
    $response = $this->actingAs($this->adminUser)
        ->withSession(['_token' => $token])
        ->postJson(
            route('admin.content.study-notes.generate.run'),
            [
                'course_id' => $course->id,
                'domain' => $domain->name,
                'lesson' => $lesson->name,
                'topic' => $topic->name,
            ],
            [
                'X-CSRF-TOKEN' => $token,
                'X-Requested-With' => 'XMLHttpRequest',
            ]
        );

    $response->assertOk();
    $response->assertJsonPath('title', 'Generated Note');
});

test('generate returns 422 when ai generation fails', function () {
    $this->withoutMiddleware();

    $course = Course::factory()->create();
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    $lesson = Lesson::factory()->create(['domain_id' => $domain->id]);
    $topic = Topic::factory()->create(['domain_id' => $domain->id]);

    $this->mock(StudyNoteGenerationService::class, function ($mock) {
        $mock->shouldReceive('generatePreview')
            ->once()
            ->andThrow(new AIGenerationException('AI failed', 'detail', 'prompt', 'raw'));
    });

    $token = csrf_token();
    $response = $this->actingAs($this->adminUser)
        ->withSession(['_token' => $token])
        ->postJson(
            route('admin.content.study-notes.generate.run'),
            [
                'course_id' => $course->id,
                'domain' => $domain->name,
                'lesson' => $lesson->name,
                'topic' => $topic->name,
            ],
            [
                'X-CSRF-TOKEN' => $token,
                'X-Requested-With' => 'XMLHttpRequest',
            ]
        );

    $response->assertUnprocessable();
    $response->assertJsonStructure(['message', 'detail', 'prompt', 'raw_output']);
});

// ── Save Generated ─────────────────────────────────────────────────────────────

test('admin can save generated note with valid block and quiz format', function () {
    $this->withoutMiddleware();

    $course = Course::factory()->create();
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    $topic = Topic::factory()->create(['domain_id' => $domain->id]);

    $payload = validGeneratedPayload($topic->id);

    $token = csrf_token();
    $response = $this->actingAs($this->adminUser)
        ->withSession(['_token' => $token])
        ->post(route('admin.content.study-notes.save-generated'), array_merge($payload, ['_token' => $token]));

    $response->assertRedirect();

    $studyNote = StudyNote::query()
        ->where('topic_id', $topic->id)
        ->latest('created_at')
        ->first();

    expect($studyNote)->not->toBeNull();
    expect($studyNote->title)->toBe('Generated Study Note Title');

    $blocks = StudyNoteBlock::query()
        ->where('study_note_id', $studyNote->study_note_id)
        ->orderBy('sort_order')
        ->get();

    expect($blocks)->toHaveCount(5);
    expect($blocks->last()->type)->toBe('quiz');
});

test('save generated rejects when quiz is not the final block', function () {
    $this->withoutMiddleware();

    $course = Course::factory()->create();
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    $topic = Topic::factory()->create(['domain_id' => $domain->id]);

    $payload = validGeneratedPayload($topic->id);
    $payload['blocks'] = [
        $payload['blocks'][4], // quiz first
        $payload['blocks'][0],
        $payload['blocks'][1],
        $payload['blocks'][2],
        $payload['blocks'][3],
    ];

    $token = csrf_token();
    $response = $this->actingAs($this->adminUser)
        ->withSession(['_token' => $token])
        ->post(route('admin.content.study-notes.save-generated'), array_merge($payload, ['_token' => $token]));

    $response->assertSessionHasErrors(['blocks']);
});

test('save generated rejects invalid quiz option and justification counts', function () {
    $this->withoutMiddleware();

    $course = Course::factory()->create();
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    $topic = Topic::factory()->create(['domain_id' => $domain->id]);

    $payload = validGeneratedPayload($topic->id);
    $payload['blocks'][4]['content']['questions'][0]['options'] = ['A', 'B', 'C'];
    $payload['blocks'][4]['content']['questions'][0]['justifications'] = ['J1', 'J2', 'J3'];

    $token = csrf_token();
    $response = $this->actingAs($this->adminUser)
        ->withSession(['_token' => $token])
        ->post(route('admin.content.study-notes.save-generated'), array_merge($payload, ['_token' => $token]));

    $response->assertSessionHasErrors();
});

function validGeneratedPayload(int $topicId): array
{
    $textBlock = static function (int $index): array {
        return [
            'type' => 'text',
            'content' => [
                'subtopic_id' => 'D1L1T1.'.$index,
                'markdown' => 'This is generated markdown content for block '.$index.'. It contains enough detail to pass minimum validation length.',
            ],
            'difficulty_levels' => ['advanced'],
        ];
    };

    return [
        'topic_id' => $topicId,
        'ai_prompt' => 'Generate advanced CISSP notes and quiz.',
        'study_note' => [
            'title' => 'Generated Study Note Title',
            'level' => 'advanced',
            'description' => 'Generated and validated study note content.',
            'tags' => ['cissp', 'security'],
        ],
        'blocks' => [
            $textBlock(1),
            $textBlock(2),
            $textBlock(3),
            $textBlock(4),
            [
                'type' => 'quiz',
                'content' => [
                    'questions' => [
                        [
                            'content' => 'Which control best reduces phishing risk?',
                            'options' => ['MFA', 'RAID', 'NAT', 'DHCP'],
                            'correct_options' => ['MFA'],
                            'justifications' => ['Strong auth mitigates phishing impact.', 'Storage redundancy does not.', 'Address translation does not.', 'Dynamic IP assignment does not.'],
                        ],
                        [
                            'content' => 'Which security principle enforces least functionality?',
                            'options' => ['Hardening', 'Caching', 'Load balancing', 'Sharding'],
                            'correct_options' => ['Hardening'],
                            'justifications' => ['Reduces attack surface.', 'Performance concern only.', 'Availability strategy.', 'Data partitioning strategy.'],
                        ],
                        [
                            'content' => 'What is the best first response to confirmed incident?',
                            'options' => ['Containment', 'Public disclosure', 'Ignore logs', 'Delete evidence'],
                            'correct_options' => ['Containment'],
                            'justifications' => ['Limit spread and damage.', 'Not first step.', 'Loses visibility.', 'Breaks forensics chain.'],
                        ],
                    ],
                ],
                'difficulty_levels' => ['advanced'],
            ],
        ],
    ];
}
