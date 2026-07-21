<?php

use App\Imports\QuestionsImport;
use App\Models\Bloom;
use App\Models\Course;
use App\Models\DifficultyLevel;
use App\Models\Domain;
use App\Models\Lesson;
use App\Models\Objective;
use App\Models\Question;
use App\Models\QuestionType;
use App\Models\Topic;
use App\Models\Usage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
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

/** @return array{course: Course, domain: Domain, questionType: QuestionType, difficulty: DifficultyLevel, bloom: Bloom, lesson: Lesson} */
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
    $objective = Objective::factory()->create(['domain_id' => $seed['domain']->id]);
    $topicA = Topic::factory()->create(['objective_id' => $objective->id, 'lesson_id' => $seed['lesson']->id, 'order' => 11]);

    $row = importRow([
        'type_id' => $seed['questionType']->id,
        'difficulty_id' => $seed['difficulty']->id,
        'bloom_id' => $seed['bloom']->id,
        'course_code' => $seed['course']->code,
        'topic_number' => (string) $topicA->order,
    ]);

    $import = new QuestionsImport;
    $import->collection(new Collection([$row]));
    $import->collection(new Collection([$row]));

    expect(Question::count())->toBe(1);
    $question = Question::first();
    expect($question->topics()->pluck('topics.id')->all())->toBe([$topicA->id]);
});

it('creates a new version when content changes with same uuid', function () {
    $seed = seedImportRelations();
    $objective = Objective::factory()->create(['domain_id' => $seed['domain']->id]);
    $topicA = Topic::factory()->create(['objective_id' => $objective->id, 'lesson_id' => $seed['lesson']->id, 'order' => 12]);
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

    $import = new QuestionsImport;
    $import->collection(new Collection([$baseRow]));
    $import->collection(new Collection([$editedRow]));

    expect(Question::where('uuid', $questionUid)->count())->toBe(2);
    expect(Question::where('uuid', $questionUid)->distinct('hash')->count('hash'))->toBe(2);
});

it('does not mutate topics when duplicate hash is skipped', function () {
    $seed = seedImportRelations();
    $objective = Objective::factory()->create(['domain_id' => $seed['domain']->id]);
    $topicA = Topic::factory()->create(['objective_id' => $objective->id, 'order' => 13]);
    $topicC = Topic::factory()->create(['objective_id' => $objective->id, 'order' => 14]);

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

    $import = new QuestionsImport;
    $import->collection(new Collection([$rowWithLessonAndTopic]));
    $import->collection(new Collection([$rowWithOnlyTopicC]));

    $question = Question::first();
    expect($question->topics()->pluck('topics.id')->sort()->values()->all())->toBe([$topicA->id]);
    expect($question->topics()->where('topics.id', $topicC->id)->count())->toBe(0);
});

it('resolves topic by topic_number and course_code', function () {
    $seed = seedImportRelations();
    $objective = Objective::factory()->create(['domain_id' => $seed['domain']->id]);
    $topic = Topic::factory()->create([
        'objective_id' => $objective->id,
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

    $import = new QuestionsImport;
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

    $import = new QuestionsImport;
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

    $import = new QuestionsImport;
    $import->collection(new Collection([$baseRow]));
    $import->collection(new Collection([$sameHashRowWithUsage]));

    expect(Question::count())->toBe(1);
    $question = Question::first();
    expect($question)->not->toBeNull();
    expect($question->usages()->pluck('usages.id')->all())->toBe([$examUsage->id]);
});

it('parses options with smart/curly quotes copied from Word or AI tools', function () {
    $seed = seedImportRelations();

    // U+2018/U+2019 are the curly single quotes that Word, PDFs, and AI tools produce.
    // They look identical to straight quotes on screen but break the regex.
    $row = importRow([
        'type_id' => $seed['questionType']->id,
        'difficulty_id' => $seed['difficulty']->id,
        'bloom_id' => $seed['bloom']->id,
        'options' => "[\u{2018}Threat modeling\u{2019}, \u{2018}Impact assessment\u{2019}, \u{2018}Vulnerability analysis\u{2019}, \u{2018}Control analysis\u{2019}]",
        'correct_options' => "[\u{2018}Threat modeling\u{2019}]",
    ]);

    $import = new QuestionsImport;
    $import->collection(new Collection([$row]));

    $question = Question::first();
    expect($question)->not->toBeNull();
    expect($question->options)->toHaveCount(4)
        ->and($question->options)->toBe([
            'Threat modeling',
            'Impact assessment',
            'Vulnerability analysis',
            'Control analysis',
        ]);
    expect($question->correct_options)->toBe(['Threat modeling']);
});

it('parses options with low-9 and high-reversed-9 Unicode quote variants', function () {
    $seed = seedImportRelations();

    // U+201A (SINGLE LOW-9 QUOTATION MARK ‚) opening + U+2019 closing is common from
    // locale-specific keyboards and some text editors. Our previous fix only normalised
    // U+2018/U+2019, leaving ‚ unnormalised and causing the regex to capture garbage.
    $row = importRow([
        'type_id' => $seed['questionType']->id,
        'difficulty_id' => $seed['difficulty']->id,
        'bloom_id' => $seed['bloom']->id,
        'options' => "[\u{201A}Identify data ownership\u{2019}, \u{201A}Determine data sensitivity\u{2019}, \u{201A}Assess business impact\u{2019}, \u{201A}Apply appropriate protection\u{2019}]",
        'correct_options' => "[\u{201A}Identify data ownership\u{2019}]",
    ]);

    $import = new QuestionsImport;
    $import->collection(new Collection([$row]));

    $question = Question::first();
    expect($question)->not->toBeNull();
    expect($question->options)->toHaveCount(4)
        ->and($question->options)->toBe([
            'Identify data ownership',
            'Determine data sensitivity',
            'Assess business impact',
            'Apply appropriate protection',
        ]);
    expect($question->correct_options)->toBe(['Identify data ownership']);
});

it('parses options in unquoted comma-separated bracket format', function () {
    $seed = seedImportRelations();

    // Some AI tools output [A, B, C, D] with no surrounding quotes per item.
    // The regex path finds nothing; the comma-split fallback must handle it.
    $row = importRow([
        'type_id' => $seed['questionType']->id,
        'difficulty_id' => $seed['difficulty']->id,
        'bloom_id' => $seed['bloom']->id,
        'options' => '[Identify data ownership, Determine data sensitivity, Assess business impact, Apply appropriate protection]',
        'correct_options' => '[Identify data ownership]',
    ]);

    $import = new QuestionsImport;
    $import->collection(new Collection([$row]));

    $question = Question::first();
    expect($question)->not->toBeNull();
    expect($question->options)->toHaveCount(4)
        ->and($question->options)->toBe([
            'Identify data ownership',
            'Determine data sensitivity',
            'Assess business impact',
            'Apply appropriate protection',
        ]);
    expect($question->correct_options)->toBe(['Identify data ownership']);
});

it('preserves apostrophes within option text without splitting at them', function () {
    $seed = seedImportRelations();

    // Possessive apostrophes (e.g. "Owner's") normalise to U+0027 — the same char
    // used as the item delimiter. The lazy regex closes the match at the apostrophe,
    // truncating the item. Splitting on the ', ' inter-item boundary instead avoids this.
    $row = importRow([
        'type_id' => $seed['questionType']->id,
        'difficulty_id' => $seed['difficulty']->id,
        'bloom_id' => $seed['bloom']->id,
        'options' => "['The owner\u{2019}s responsibility', 'The custodian\u{2019}s role', 'It\u{2019}s a policy matter', 'The data steward\u{2019}s duty']",
        'correct_options' => "['The owner\u{2019}s responsibility']",
    ]);

    $import = new QuestionsImport;
    $import->collection(new Collection([$row]));

    $question = Question::first();
    expect($question)->not->toBeNull();
    expect($question->options)->toHaveCount(4)
        ->and($question->options[0])->toBe("The owner's responsibility")
        ->and($question->options[1])->toBe("The custodian's role")
        ->and($question->options[2])->toBe("It's a policy matter")
        ->and($question->options[3])->toBe("The data steward's duty");
    expect($question->correct_options)->toBe(["The owner's responsibility"]);
});

it('parses options when a non-breaking space or BOM precedes the bracket', function () {
    $seed = seedImportRelations();

    // Excel cells pasted from Word/AI often carry invisible leading characters
    // (NBSP U+00A0, BOM U+FEFF, ZWSP U+200B) that PHP trim() does not strip.
    // str_starts_with('[') then returns false and the whole string falls through
    // to the newline-split, producing a single-element array with the raw string.
    $row = importRow([
        'type_id' => $seed['questionType']->id,
        'difficulty_id' => $seed['difficulty']->id,
        'bloom_id' => $seed['bloom']->id,
        'options' => "\u{00A0}['Identify data ownership', 'Determine data sensitivity', 'Assess business impact', 'Apply appropriate protection']",
        'correct_options' => "\u{00A0}['Identify data ownership']",
    ]);

    $import = new QuestionsImport;
    $import->collection(new Collection([$row]));

    $question = Question::first();
    expect($question)->not->toBeNull();
    expect($question->options)->toHaveCount(4)
        ->and($question->options)->toBe([
            'Identify data ownership',
            'Determine data sensitivity',
            'Assess business impact',
            'Apply appropriate protection',
        ]);
    expect($question->correct_options)->toBe(['Identify data ownership']);
});

it('only extracts rows marked production_ready and skips the rest', function () {
    $seed = seedImportRelations();

    $readyRow = importRow([
        'content' => 'Ready question one',
        'type_id' => $seed['questionType']->id,
        'difficulty_id' => $seed['difficulty']->id,
        'bloom_id' => $seed['bloom']->id,
        'course_code' => $seed['course']->code,
        'production_ready' => 'Yes',
    ]);
    $blankRow = importRow([
        'content' => 'Not yet reviewed question',
        'type_id' => $seed['questionType']->id,
        'difficulty_id' => $seed['difficulty']->id,
        'bloom_id' => $seed['bloom']->id,
        'course_code' => $seed['course']->code,
        'production_ready' => '',
    ]);
    $noRow = importRow([
        'content' => 'Explicitly rejected question',
        'type_id' => $seed['questionType']->id,
        'difficulty_id' => $seed['difficulty']->id,
        'bloom_id' => $seed['bloom']->id,
        'course_code' => $seed['course']->code,
        'production_ready' => 'No — needs rework',
    ]);

    $import = new QuestionsImport;
    $import->collection(new Collection([$readyRow, $blankRow, $noRow]));

    expect(Question::count())->toBe(1);
    expect(Question::first()->content)->toBe('Ready question one');
    expect(Question::first()->status)->toBe('published');
    expect($import->createdCount)->toBe(1);
    expect($import->notReadyCount)->toBe(2);
});

it('imports everything via is_free fallback when no production_ready column is present', function () {
    $seed = seedImportRelations();

    $row = importRow([
        'type_id' => $seed['questionType']->id,
        'difficulty_id' => $seed['difficulty']->id,
        'bloom_id' => $seed['bloom']->id,
        'course_code' => $seed['course']->code,
        'is_free' => 'false',
    ]);

    $import = new QuestionsImport;
    $import->collection(new Collection([$row]));

    expect(Question::count())->toBe(1);
    expect(Question::first()->status)->toBe('draft');
    expect($import->notReadyCount)->toBe(0);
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

    $import = new QuestionsImport;
    $import->collection(new Collection([$row]));

    $question = Question::first();
    expect($question)->not->toBeNull();
    expect($question->usages()->pluck('usages.id')->all())->toBe([$examUsage->id]);
});
