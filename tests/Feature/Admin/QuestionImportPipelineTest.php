<?php

use App\Imports\QuestionsImport;
use App\Models\Bloom;
use App\Models\Course;
use App\Models\DifficultyLevel;
use App\Models\Domain;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\QuestionType;
use App\Models\Topic;
use App\Models\Usage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

function importRow(array $overrides = []): array
{
    return array_merge([
        'uuid' => null,
        'content' => 'What is CIA triad?',
        'type_id' => 1,
        'difficulty_id' => 1,
        'bloom_id' => 1,
        'options' => '["Confidentiality","Integrity","Availability","All of the above"]',
        'correct_options' => '["All of the above"]',
        'justifications' => '["CIA means confidentiality, integrity, availability"]',
        'settings' => '{}',
        'topics' => '',
        'lesson_code' => '',
        'course_code' => '',
        'is_free' => 'true',
    ], $overrides);
}

function seedImportRelations(): array
{
    $course = Course::factory()->create(['code' => 'CISSP-2026']);
    $domain = Domain::factory()->create(['course_id' => $course->id]);

    $questionType = QuestionType::factory()->multipleChoice()->create(['code' => 'MC']);
    $difficulty = DifficultyLevel::factory()->create();
    $bloom = Bloom::factory()->create();

    $lesson = Lesson::query()->create([
        'course_id' => $course->id,
        'number' => 1,
        'name' => 'Lesson 1',
        'code' => 'L1.1',
        'slug' => 'lesson-1',
        'is_active' => true,
    ]);

    return [
        'course' => $course,
        'domain' => $domain,
        'questionType' => $questionType,
        'difficulty' => $difficulty,
        'bloom' => $bloom,
        'lesson' => $lesson,
    ];
}

it('is idempotent for exact duplicate imports', function () {
    $seed = seedImportRelations();
    $topicA = Topic::factory()->create(['domain_id' => $seed['domain']->id, 'lesson_id' => $seed['lesson']->id, 'order' => 11]);

    $row = importRow([
        'type_id' => $seed['questionType']->id,
        'difficulty_id' => $seed['difficulty']->id,
        'bloom_id' => $seed['bloom']->id,
        'course_code' => $seed['course']->code,
        'topic_number' => (string) $topicA->order,
    ]);

    $import = new QuestionsImport();
    $import->collection(new Collection([$row]));
    $import->collection(new Collection([$row]));

    expect(Question::count())->toBe(1);
    $question = Question::first();
    expect($question->topics()->pluck('topics.id')->all())->toBe([$topicA->id]);
});

it('creates a new version when content changes with same uuid', function () {
    $seed = seedImportRelations();
    $topicA = Topic::factory()->create(['domain_id' => $seed['domain']->id, 'lesson_id' => $seed['lesson']->id, 'order' => 12]);
    $questionUid = (string) Str::uuid();

    $baseRow = importRow([
        'uuid' => $questionUid,
        'type_id' => $seed['questionType']->id,
        'difficulty_id' => $seed['difficulty']->id,
        'bloom_id' => $seed['bloom']->id,
        'course_code' => $seed['course']->code,
        'topic_number' => (string) $topicA->order,
    ]);

    $editedRow = importRow([
        'uuid' => $questionUid,
        'content' => 'What are the security goals in CIA triad?',
        'type_id' => $seed['questionType']->id,
        'difficulty_id' => $seed['difficulty']->id,
        'bloom_id' => $seed['bloom']->id,
        'course_code' => $seed['course']->code,
        'topic_number' => (string) $topicA->order,
    ]);

    $import = new QuestionsImport();
    $import->collection(new Collection([$baseRow]));
    $import->collection(new Collection([$editedRow]));

    expect(Question::where('uuid', $questionUid)->count())->toBe(2);
    expect(Question::where('uuid', $questionUid)->distinct('hash')->count('hash'))->toBe(2);
});

it('does not mutate topics when duplicate hash is skipped', function () {
    $seed = seedImportRelations();
    $topicA = Topic::factory()->create(['domain_id' => $seed['domain']->id, 'order' => 13]);
    $topicC = Topic::factory()->create(['domain_id' => $seed['domain']->id, 'order' => 14]);

    $rowWithLessonAndTopic = importRow([
        'type_id' => $seed['questionType']->id,
        'difficulty_id' => $seed['difficulty']->id,
        'bloom_id' => $seed['bloom']->id,
        'course_code' => $seed['course']->code,
        'topic_number' => (string) $topicA->order,
    ]);

    $rowWithOnlyTopicC = importRow([
        'type_id' => $seed['questionType']->id,
        'difficulty_id' => $seed['difficulty']->id,
        'bloom_id' => $seed['bloom']->id,
        'course_code' => $seed['course']->code,
        'topic_number' => (string) $topicC->order,
    ]);

    $import = new QuestionsImport();
    $import->collection(new Collection([$rowWithLessonAndTopic]));
    $import->collection(new Collection([$rowWithOnlyTopicC]));

    $question = Question::first();
    expect($question->topics()->pluck('topics.id')->sort()->values()->all())->toBe([$topicA->id]);
    expect($question->topics()->where('topics.id', $topicC->id)->count())->toBe(0);
});

it('resolves topic by topic_number and course_code', function () {
    $seed = seedImportRelations();
    $topic = Topic::factory()->create([
        'domain_id' => $seed['domain']->id,
        'order' => 18,
    ]);

    $row = importRow([
        'type_id' => $seed['questionType']->id,
        'difficulty_id' => $seed['difficulty']->id,
        'bloom_id' => $seed['bloom']->id,
        'course_code' => $seed['course']->code,
        'topic_number' => '18',
        'topics' => '',
    ]);

    $import = new QuestionsImport();
    $import->collection(new Collection([$row]));

    $question = Question::first();
    expect($question)->not->toBeNull();
    expect($question->topics()->pluck('topics.id')->all())->toBe([$topic->id]);
});

it('maps usage column to usageables through usages table', function () {
    $seed = seedImportRelations();
    $examUsage = Usage::query()->create(['name' => 'exam']);
    Usage::query()->create(['name' => 'free']);

    $row = importRow([
        'type_id' => $seed['questionType']->id,
        'difficulty_id' => $seed['difficulty']->id,
        'bloom_id' => $seed['bloom']->id,
        'course_code' => $seed['course']->code,
        'usage' => 'exam',
    ]);

    $import = new QuestionsImport();
    $import->collection(new Collection([$row]));

    $question = Question::first();
    expect($question)->not->toBeNull();
    expect($question->usages()->pluck('usages.id')->all())->toBe([$examUsage->id]);
});

it('attaches usage for duplicate hash rows without creating a new question', function () {
    $seed = seedImportRelations();
    $examUsage = Usage::query()->create(['name' => 'exam']);

    $baseRow = importRow([
        'type_id' => $seed['questionType']->id,
        'difficulty_id' => $seed['difficulty']->id,
        'bloom_id' => $seed['bloom']->id,
        'course_code' => $seed['course']->code,
    ]);

    $sameHashRowWithUsage = importRow([
        'type_id' => $seed['questionType']->id,
        'difficulty_id' => $seed['difficulty']->id,
        'bloom_id' => $seed['bloom']->id,
        'course_code' => $seed['course']->code,
        'usage' => 'exam',
    ]);

    $import = new QuestionsImport();
    $import->collection(new Collection([$baseRow]));
    $import->collection(new Collection([$sameHashRowWithUsage]));

    expect(Question::count())->toBe(1);
    $question = Question::first();
    expect($question)->not->toBeNull();
    expect($question->usages()->pluck('usages.id')->all())->toBe([$examUsage->id]);
});

it('maps usage from non-standard usage-like column key', function () {
    $seed = seedImportRelations();
    $examUsage = Usage::query()->create(['name' => 'exam']);

    $row = importRow([
        'type_id' => $seed['questionType']->id,
        'difficulty_id' => $seed['difficulty']->id,
        'bloom_id' => $seed['bloom']->id,
        'course_code' => $seed['course']->code,
    ]);
    unset($row['usage']);
    $row['Question Usage'] = 'exam';

    $import = new QuestionsImport();
    $import->collection(new Collection([$row]));

    $question = Question::first();
    expect($question)->not->toBeNull();
    expect($question->usages()->pluck('usages.id')->all())->toBe([$examUsage->id]);
});
