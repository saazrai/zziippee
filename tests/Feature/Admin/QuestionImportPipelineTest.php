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
        'domain_id' => $domain->id,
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
    $topicA = Topic::factory()->create(['domain_id' => $seed['domain']->id, 'lesson_id' => $seed['lesson']->id, 'code' => 'T-A']);

    $row = importRow([
        'type_id' => $seed['questionType']->id,
        'difficulty_id' => $seed['difficulty']->id,
        'bloom_id' => $seed['bloom']->id,
        'topics' => $topicA->code,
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
    $topicA = Topic::factory()->create(['domain_id' => $seed['domain']->id, 'lesson_id' => $seed['lesson']->id, 'code' => 'T-A']);
    $questionUid = (string) Str::uuid();

    $baseRow = importRow([
        'uuid' => $questionUid,
        'type_id' => $seed['questionType']->id,
        'difficulty_id' => $seed['difficulty']->id,
        'bloom_id' => $seed['bloom']->id,
        'topics' => $topicA->code,
    ]);

    $editedRow = importRow([
        'uuid' => $questionUid,
        'content' => 'What are the security goals in CIA triad?',
        'type_id' => $seed['questionType']->id,
        'difficulty_id' => $seed['difficulty']->id,
        'bloom_id' => $seed['bloom']->id,
        'topics' => $topicA->code,
    ]);

    $import = new QuestionsImport();
    $import->collection(new Collection([$baseRow]));
    $import->collection(new Collection([$editedRow]));

    expect(Question::where('uuid', $questionUid)->count())->toBe(2);
    expect(Question::where('uuid', $questionUid)->distinct('hash')->count('hash'))->toBe(2);
});

it('does not mutate topics when duplicate hash is skipped', function () {
    $seed = seedImportRelations();
    $topicA = Topic::factory()->create(['domain_id' => $seed['domain']->id, 'code' => 'T-A']);
    $topicC = Topic::factory()->create(['domain_id' => $seed['domain']->id, 'code' => 'T-C']);

    $rowWithLessonAndTopic = importRow([
        'type_id' => $seed['questionType']->id,
        'difficulty_id' => $seed['difficulty']->id,
        'bloom_id' => $seed['bloom']->id,
        'topics' => $topicA->code,
    ]);

    $rowWithOnlyTopicC = importRow([
        'type_id' => $seed['questionType']->id,
        'difficulty_id' => $seed['difficulty']->id,
        'bloom_id' => $seed['bloom']->id,
        'topics' => $topicC->code,
    ]);

    $import = new QuestionsImport();
    $import->collection(new Collection([$rowWithLessonAndTopic]));
    $import->collection(new Collection([$rowWithOnlyTopicC]));

    $question = Question::first();
    expect($question->topics()->pluck('topics.code')->sort()->values()->all())->toBe([$topicA->code]);
    expect($question->topics()->where('topics.code', $topicC->code)->count())->toBe(0);
});
