<?php

namespace Tests\Feature\Learn;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\Domain;
use App\Models\Objective;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StudyNote;
use App\Models\StudyNoteBlock;
use App\Models\StudyNoteBlockCompletion;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
    ]);
});

function studyNotesEnrolledUser(Product $product): User
{
    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);
    $order = Order::factory()->create(['user_id' => $user->id, 'status' => 'paid']);
    OrderItem::factory()->create(['order_id' => $order->id, 'product_id' => $product->id]);

    return $user;
}

// ── Index ────────────────────────────────────────────────────────────────────

test('guest is redirected to login when visiting study notes index', function () {
    $product = Product::factory()->create();

    $response = $this->get(route('learn.study-notes.index', $product->slug));

    $response->assertRedirect(route('login'));
});

test('unenrolled user cannot access study notes index', function () {
    $product = Product::factory()->create();
    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);

    $response = $this->actingAs($user)->get(route('learn.study-notes.index', $product->slug));

    $response->assertRedirect();
    $response->assertSessionHas('error');
});

test('enrolled user can access study notes index', function () {
    $product = Product::factory()->create();
    $user = studyNotesEnrolledUser($product);

    $response = $this->actingAs($user)->get(route('learn.study-notes.index', $product->slug));

    $response->assertOk();
});

test('study notes index returns correct inertia component and props', function () {
    $product = Product::factory()->create();
    $user = studyNotesEnrolledUser($product);

    $response = $this->actingAs($user)->get(route('learn.study-notes.index', $product->slug));

    $response->assertInertia(fn ($page) => $page
        ->component('learn/study-notes/Index')
        ->has('product.id')
        ->has('product.name')
        ->has('product.slug')
        ->has('course')
    );
});

// ── Show ─────────────────────────────────────────────────────────────────────

test('enrolled user can view a study note by topic slug', function () {
    $product = Product::factory()->create();
    $course = $product->course;
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    $objective = Objective::factory()->create(['domain_id' => $domain->id]);
    $topic = Topic::factory()->create(['objective_id' => $objective->id]);
    $user = studyNotesEnrolledUser($product);

    $response = $this->actingAs($user)->get(route('learn.study-notes.slug', [
        'product' => $product->slug,
        'topicSlug' => $topic->slug,
    ]));

    $response->assertOk();
});

test('study note show returns needsGeneration true when no note exists', function () {
    $product = Product::factory()->create();
    $course = $product->course;
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    $objective = Objective::factory()->create(['domain_id' => $domain->id]);
    $topic = Topic::factory()->create(['objective_id' => $objective->id]);
    $user = studyNotesEnrolledUser($product);

    $response = $this->actingAs($user)->get(route('learn.study-notes.slug', [
        'product' => $product->slug,
        'topicSlug' => $topic->slug,
    ]));

    $response->assertInertia(fn ($page) => $page
        ->where('needsGeneration', true)
    );
});

test('study note show returns blocks when note exists', function () {
    $product = Product::factory()->create();
    $course = $product->course;
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    $objective = Objective::factory()->create(['domain_id' => $domain->id]);
    $topic = Topic::factory()->create(['objective_id' => $objective->id]);

    $studyNote = StudyNote::factory()->create(['topic_id' => $topic->id, 'is_active' => true]);
    StudyNoteBlock::factory()->count(2)->create([
        'study_note_id' => $studyNote->id,
        'is_active' => true,
    ]);

    $user = studyNotesEnrolledUser($product);

    $response = $this->actingAs($user)->get(route('learn.study-notes.slug', [
        'product' => $product->slug,
        'topicSlug' => $topic->slug,
    ]));

    $response->assertInertia(fn ($page) => $page
        ->where('needsGeneration', false)
        ->has('blocks', 2)
    );
});

test('study note show redirects when topic slug does not exist', function () {
    $product = Product::factory()->create();
    $user = studyNotesEnrolledUser($product);

    $response = $this->actingAs($user)->get(route('learn.study-notes.slug', [
        'product' => $product->slug,
        'topicSlug' => 'non-existent-slug',
    ]));

    $response->assertRedirect(route('learn.study-notes.index', $product->slug));
});

test('study note show returns navigation with previous and next topics', function () {
    $product = Product::factory()->create();
    $course = $product->course;
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    $objective = Objective::factory()->create(['domain_id' => $domain->id]);

    $topicA = Topic::factory()->create(['objective_id' => $objective->id, 'order' => 1]);
    $topicB = Topic::factory()->create(['objective_id' => $objective->id, 'order' => 2]);
    $topicC = Topic::factory()->create(['objective_id' => $objective->id, 'order' => 3]);

    $user = studyNotesEnrolledUser($product);

    $response = $this->actingAs($user)->get(route('learn.study-notes.slug', [
        'product' => $product->slug,
        'topicSlug' => $topicB->slug,
    ]));

    $response->assertInertia(fn ($page) => $page
        ->has('previousNote')
        ->has('nextNote')
    );
});

// ── Track Interaction ────────────────────────────────────────────────────────

test('guest cannot track study note interaction', function () {
    $product = Product::factory()->create();
    $course = $product->course;
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    $objective = Objective::factory()->create(['domain_id' => $domain->id]);
    $topic = Topic::factory()->create(['objective_id' => $objective->id]);
    $studyNote = StudyNote::factory()->create(['topic_id' => $topic->id, 'is_active' => true]);
    $block = StudyNoteBlock::factory()->create(['study_note_id' => $studyNote->id, 'is_active' => true]);

    $response = $this->postJson(route('api.study-note-blocks.track-interaction', [
        'product' => $product->slug,
        'block' => $block->id,
    ]), ['action' => 'view']);

    $response->assertUnauthorized();
});

test('enrolled user can track a view interaction', function () {
    $product = Product::factory()->create();
    $course = $product->course;
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    $objective = Objective::factory()->create(['domain_id' => $domain->id]);
    $topic = Topic::factory()->create(['objective_id' => $objective->id]);
    $studyNote = StudyNote::factory()->create(['topic_id' => $topic->id, 'is_active' => true]);
    $block = StudyNoteBlock::factory()->create(['study_note_id' => $studyNote->id, 'is_active' => true]);

    $user = studyNotesEnrolledUser($product);

    $response = $this->actingAs($user)->postJson(route('api.study-note-blocks.track-interaction', [
        'product' => $product->slug,
        'block' => $block->id,
    ]), ['action' => 'view']);

    $response->assertOk();
    $response->assertJson(['status' => 'ok']);
});

test('quiz answer correctness is derived server-side and ignores client is_correct', function () {
    $product = Product::factory()->create();
    $course = $product->course;
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    $objective = Objective::factory()->create(['domain_id' => $domain->id]);
    $topic = Topic::factory()->create(['objective_id' => $objective->id]);
    $studyNote = StudyNote::factory()->create(['topic_id' => $topic->id, 'is_active' => true]);
    $block = StudyNoteBlock::factory()->create(['study_note_id' => $studyNote->id, 'is_active' => true]);
    $block->update([
        'type' => 'quiz',
        'content' => [
            'questions' => [
                [
                    'text' => 'Sample?',
                    'options' => [
                        ['id' => 'a', 'text' => 'Option A'],
                        ['id' => 'b', 'text' => 'Option B'],
                    ],
                    'correct_options' => ['a'],
                    'multiple' => false,
                ],
            ],
        ],
    ]);

    $block->refresh();
    expect($block->type)->toBe('quiz');
    expect((int) $block->studyNote->topic->objective->domain->course_id)->toBe((int) $product->course_id);

    $user = studyNotesEnrolledUser($product);

    $response = $this->actingAs($user)->postJson(route('api.study-note-blocks.track-interaction', [
        'product' => $product->slug,
        'block' => $block->id,
    ]), [
        'action' => 'answer',
        'selected_options' => ['b'],
        'is_correct' => true,
    ]);

    $response->assertOk();
    $response->assertJson(['status' => 'ok', 'is_correct' => false]);

    $completion = StudyNoteBlockCompletion::query()
        ->where('user_id', $user->id)
        ->where('study_note_block_id', $block->id)
        ->first();
    expect($completion->is_correct)->toBeFalse();
});

test('study note show returns sanitized blocks (script tags and onerror stripped)', function () {
    $product = Product::factory()->create();
    $course = $product->course;
    $domain = Domain::factory()->create(['course_id' => $course->id]);
    $objective = Objective::factory()->create(['domain_id' => $domain->id]);
    $topic = Topic::factory()->create(['objective_id' => $objective->id]);

    $studyNote = StudyNote::factory()->create(['topic_id' => $topic->id, 'is_active' => true]);
    StudyNoteBlock::factory()->create([
        'study_note_id' => $studyNote->id,
        'type' => 'text',
        'is_active' => true,
        'content' => [
            'html' => '<p>Web note <script>alert("xss")</script><img src="x" onerror="alert(1)"></p>',
            'text' => 'Plain <script>bad()</script>',
        ],
    ]);

    $user = studyNotesEnrolledUser($product);

    $response = $this->actingAs($user)->get(route('learn.study-notes.slug', [
        'product' => $product->slug,
        'topicSlug' => $topic->slug,
    ]));

    $response->assertOk();

    $response->assertInertia(function ($page) {
        $blocks = $page->toArray()['props']['blocks'];
        expect($blocks[0]['content']['html'])->not->toContain('<script>')
            ->not->toContain('onerror')
            ->toContain('<p>Web note <img src="x" alt="x"></p>');
        expect($blocks[0]['content']['text'])->not->toContain('<script>')
            ->toContain('Plain ');

        return true;
    });
});
