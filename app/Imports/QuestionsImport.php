<?php

namespace App\Imports;

use App\Models\Bloom;
use App\Models\Lesson;
use App\Models\Objective;
use App\Models\Question;
use App\Models\QuestionType;
use App\Models\Topic;
use App\Models\Usage;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class QuestionsImport implements ToCollection, WithChunkReading, WithHeadingRow
{
    public int $createdCount = 0;

    public int $updatedCount = 0;

    public int $errorCount = 0;

    public int $skippedCount = 0;

    public int $notReadyCount = 0;

    public int $processedRows = 0;

    /** @var array<int, array{row_number: int, message: string}> */
    private array $pendingErrors = [];

    /** @var array<string, int> */
    private array $topicIdByCode = [];

    /** @var array<string, int> */
    private array $topicIdByCourseAndNumber = [];

    /** @var array<string, int> */
    private array $typeIdByCode = [];

    /** @var array<string, int> */
    private array $bloomIdByCode = [];

    /** @var array<string, int> */
    private array $usageIdByName = [];

    /** @var array<string, array<int, int>> */
    private array $lessonTopicIdsByCode = [];

    /** @var array<string, array<int, int>> */
    private array $lessonTopicIdsByCourseAndCode = [];

    /** @var array<string, bool> */
    private array $ambiguousLessonCodes = [];

    /** @var array<string, int> */
    private array $conceptIdByHierarchy = [];

    /** @var array<string, int> */
    private array $objectiveIdByCode = [];

    private bool $supportsLessonTopicLookup = false;

    public function __construct(
        private readonly ?\Closure $progressCallback = null
    ) {
        if (Schema::hasColumn('topics', 'code')) {
            $this->topicIdByCode = Topic::query()
                ->select(['id', 'code'])
                ->whereNotNull('code')
                ->get()
                ->mapWithKeys(fn (Topic $topic): array => [strtoupper(trim((string) $topic->code)) => $topic->id])
                ->all();
        }

        $objectiveRows = Objective::query()
            ->select(['id', 'code', 'number'])
            ->whereNotNull('code')
            ->get();
        foreach ($objectiveRows as $objective) {
            $this->objectiveIdByCode[strtoupper(trim((string) $objective->code))] = $objective->id;
            if ($objective->number !== null && $objective->number !== '') {
                $this->objectiveIdByCode[strtoupper(trim((string) $objective->number))] = $objective->id;
            }
        }

        // Order by objective_id then order so positional rank can be counted per objective.
        $topicRows = DB::table('topics')
            ->select(['topics.id', 'topics.objective_id', 'topics.order', 'courses.code as course_code', 'objectives.number as objective_number', 'domains.id as domain_id', 'domains.number as domain_number'])
            ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
            ->join('domains', 'domains.id', '=', 'objectives.domain_id')
            ->join('courses', 'courses.id', '=', 'domains.course_id')
            ->orderBy('domains.id')
            ->orderBy('objectives.id')
            ->orderBy('topics.order')
            ->orderBy('topics.id')
            ->get();

        $topicRankWithinObj = []; // objective_id → running count
        $topicRankWithinDom = []; // domain_id → running count
        foreach ($topicRows as $topicRow) {
            $courseCode = strtoupper(trim((string) $topicRow->course_code));
            $topicOrder = trim((string) $topicRow->order);
            if ($courseCode === '' || $topicOrder === '') {
                continue;
            }
            // Legacy key: COURSE|ORDER (global integer, keeps backward compat)
            $this->topicIdByCourseAndNumber[$courseCode.'|'.$topicOrder] = (int) $topicRow->id;
            // Hierarchical key: COURSE|OBJECTIVE_NUMBER.POSITIONAL_RANK (e.g. SY0-701|1.2.6)
            // Rank is 1-indexed position within the objective, matching the sheet's number format.
            $objectiveNumber = trim((string) $topicRow->objective_number);
            if ($objectiveNumber !== '') {
                $objId = (int) $topicRow->objective_id;
                $topicRankWithinObj[$objId] = ($topicRankWithinObj[$objId] ?? 0) + 1;
                $rank = $topicRankWithinObj[$objId];
                $this->topicIdByCourseAndNumber[$courseCode.'|'.$objectiveNumber.'.'.$rank] = (int) $topicRow->id;
            }
            // Domain hierarchical key: COURSE|DOMAIN_NUMBER.POSITIONAL_RANK (e.g. AAIA|1.1)
            $domainNumber = trim((string) $topicRow->domain_number);
            if ($domainNumber !== '') {
                $domId = (int) $topicRow->domain_id;
                $topicRankWithinDom[$domId] = ($topicRankWithinDom[$domId] ?? 0) + 1;
                $rankDom = $topicRankWithinDom[$domId];
                $this->topicIdByCourseAndNumber[$courseCode.'|'.$domainNumber.'.'.$rankDom] = (int) $topicRow->id;
            }
        }

        // Build concept lookup by hierarchy: "COURSE|3.1.11.1" or "COURSE|1.1.1" → concept_id
        // The concept_number encodes objective_code.topic_positional_rank.concept_order or domain_number.topic_positional_rank.concept_order.
        // Positional rank uses the same sort-by-topics.order algorithm as importConceptsSheet().
        $topicRankByObjAndId = [];
        $objTopicCount = [];
        $topicRankByDomainAndId = [];
        $domTopicCount = [];
        foreach (
            DB::table('topics')
                ->select(['topics.id', 'topics.objective_id', 'topics.order', 'objectives.domain_id'])
                ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
                ->join('domains', 'domains.id', '=', 'objectives.domain_id')
                ->orderBy('domains.id')
                ->orderBy('objectives.id')
                ->orderBy('topics.order')
                ->orderBy('topics.id')
                ->get() as $t
        ) {
            $objId = (int) $t->objective_id;
            $objTopicCount[$objId] = ($objTopicCount[$objId] ?? 0) + 1;
            $topicRankByObjAndId[$objId.':'.(int) $t->id] = $objTopicCount[$objId];

            $domId = (int) $t->domain_id;
            $domTopicCount[$domId] = ($domTopicCount[$domId] ?? 0) + 1;
            $topicRankByDomainAndId[$domId.':'.(int) $t->id] = $domTopicCount[$domId];
        }

        // Track alpha-only course codes (letters only, no digits) → full normalized codes.
        // Used to build a fallback lookup so sheets that store "CISSP" still match "CISSP2024".
        // Only added when the alpha code maps to exactly one full normalized course code.
        $alphaToFull = [];   // alpha-code → full normalized code (null = ambiguous)
        $seenFull = [];      // alpha-code → first full code seen (to detect dupes)

        foreach (
            DB::table('concepts')
                ->select([
                    'concepts.id',
                    'topic_concept.order as concept_order',
                    'topics.id as topic_id',
                    'topics.objective_id',
                    'objectives.number as objective_number',
                    'domains.id as domain_id',
                    'domains.number as domain_number',
                    'courses.code as course_code',
                ])
                ->join('topic_concept', 'topic_concept.concept_id', '=', 'concepts.id')
                ->join('topics', 'topics.id', '=', 'topic_concept.topic_id')
                ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
                ->join('domains', 'domains.id', '=', 'objectives.domain_id')
                ->join('courses', 'courses.id', '=', 'domains.course_id')
                ->get() as $row
        ) {
            $normalizedCourse = strtoupper((string) preg_replace('/[^a-z0-9]/i', '', (string) $row->course_code));
            $topicRankObj = $topicRankByObjAndId[$row->objective_id.':'.$row->topic_id] ?? null;
            if ($topicRankObj !== null && $row->objective_number !== null) {
                $key = $normalizedCourse.'|'.strtoupper($row->objective_number.'.'.$topicRankObj.'.'.$row->concept_order);
                $this->conceptIdByHierarchy[$key] = (int) $row->id;
            }
            $topicRankDom = $topicRankByDomainAndId[$row->domain_id.':'.$row->topic_id] ?? null;
            if ($topicRankDom !== null && $row->domain_number !== null) {
                $keyDom = $normalizedCourse.'|'.strtoupper($row->domain_number.'.'.$topicRankDom.'.'.$row->concept_order);
                $this->conceptIdByHierarchy[$keyDom] = (int) $row->id;
            }

            // Track alpha-only → full mapping for fallback (letters only, e.g. "CISSP" from "CISSP2024")
            $alphaCode = strtoupper((string) preg_replace('/[^a-z]/i', '', (string) $row->course_code));
            if ($alphaCode !== '' && $alphaCode !== $normalizedCourse) {
                if (! isset($seenFull[$alphaCode])) {
                    $seenFull[$alphaCode] = $normalizedCourse;
                    $alphaToFull[$alphaCode] = $normalizedCourse;
                } elseif ($seenFull[$alphaCode] !== $normalizedCourse) {
                    $alphaToFull[$alphaCode] = null; // ambiguous — two different full codes share this alpha
                }
            }
        }

        // Build fallback lookup keyed by alpha-only course code for unambiguous cases.
        foreach ($this->conceptIdByHierarchy as $key => $id) {
            [$fullCourse, $conceptNum] = explode('|', $key, 2);
            $alphaCode = strtoupper((string) preg_replace('/[^a-z]/i', '', $fullCourse));
            if ($alphaCode === '' || $alphaCode === $fullCourse) {
                continue; // no digits to strip, or already alpha-only
            }
            if (($alphaToFull[$alphaCode] ?? null) === $fullCourse) {
                $fallbackKey = $alphaCode.'|'.$conceptNum;
                if (! isset($this->conceptIdByHierarchy[$fallbackKey])) {
                    $this->conceptIdByHierarchy[$fallbackKey] = $id;
                }
            }
        }

        $this->typeIdByCode = QuestionType::query()
            ->select(['id', 'code'])
            ->get()
            ->mapWithKeys(fn (QuestionType $type): array => [strtoupper(trim($type->code)) => $type->id])
            ->all();

        $bloomRows = Bloom::query()->select(['id', 'code'])->get();
        foreach ($bloomRows as $bloom) {
            $this->bloomIdByCode[strtoupper(trim((string) $bloom->code))] = $bloom->id;
            // Also register the integer level string (e.g. "2" → id=2) since
            // the blooms table uses id=1..6 as the level, matching sheet bloom_level values.
            $this->bloomIdByCode[(string) $bloom->id] = $bloom->id;
        }

        $this->usageIdByName = Usage::query()
            ->select(['id', 'name'])
            ->get()
            ->mapWithKeys(fn (Usage $usage): array => [strtolower(trim((string) $usage->name)) => $usage->id])
            ->all();

        $this->supportsLessonTopicLookup = Schema::hasTable('lesson_topic');
        if ($this->supportsLessonTopicLookup) {
            $lessons = Lesson::query()
                ->select(['lessons.id', 'lessons.code', 'courses.code as course_code'])
                ->join('courses', 'courses.id', '=', 'lessons.course_id')
                ->with(['topics:id'])
                ->get();

            foreach ($lessons as $lesson) {
                $lessonCode = strtoupper(trim((string) $lesson->code));
                /** @phpstan-ignore property.notFound */
                $courseCode = strtoupper(trim((string) ((object) $lesson)->course_code));
                $topicIds = $lesson->topics->pluck('id')->map(fn ($id) => (int) $id)->all();
                if (isset($this->lessonTopicIdsByCode[$lessonCode])) {
                    $this->ambiguousLessonCodes[$lessonCode] = true;
                }
                $this->lessonTopicIdsByCode[$lessonCode] = $topicIds;
                $this->lessonTopicIdsByCourseAndCode[$courseCode.'|'.$lessonCode] = $topicIds;
            }
        }
    }

    public function collection(Collection $rows): void
    {
        if ($rows->isEmpty()) {
            return;
        }

        $preparedRows = [];

        foreach ($rows as $rowIndex => $row) {
            $normalized = $this->normalizeRow($row);
            $prepared = $this->prepareRowData($normalized, (int) $rowIndex);
            if ($prepared !== null) {
                $preparedRows[] = $prepared;
            }
            $this->processedRows++;
        }

        if (empty($preparedRows)) {
            $this->flushProgress('Chunk skipped due to validation errors.');

            return;
        }

        DB::transaction(function () use ($preparedRows): void {
            $hashes = array_column($preparedRows, 'hash');
            $uids = array_values(array_filter(array_column($preparedRows, 'uuid')));

            $existingByHash = Question::query()
                ->whereIn('hash', $hashes)
                ->get()
                ->keyBy('hash');

            $latestByUid = collect();
            if (! empty($uids)) {
                $latestByUid = Question::query()
                    ->joinSub(
                        Question::query()
                            ->selectRaw('MAX(id) as id, uuid')
                            ->whereIn('uuid', $uids)
                            ->groupBy('uuid'),
                        'latest_questions',
                        fn ($join) => $join->on('questions.id', '=', 'latest_questions.id')
                    )
                    ->select('questions.*')
                    ->get()
                    ->keyBy('uuid');
            }

            foreach ($preparedRows as $preparedRow) {
                $question = $existingByHash[$preparedRow['hash']] ?? null;

                if ($question) {
                    $wasUpdated = false;
                    if (! empty($preparedRow['questionable_ids']) &&
                        ! $question->concepts()->exists() &&
                        ! $question->topics()->exists() &&
                        ! $question->objectives()->exists()
                    ) {
                        match ($preparedRow['questionable_level']) {
                            'concept' => $question->concepts()->syncWithoutDetaching($preparedRow['questionable_ids']),
                            'topic' => $question->topics()->syncWithoutDetaching($preparedRow['questionable_ids']),
                            'objective' => $question->objectives()->syncWithoutDetaching($preparedRow['questionable_ids']),
                            default => null,
                        };
                        $wasUpdated = true;
                    }
                    if (! empty($preparedRow['usage_ids'])) {
                        $question->usages()->syncWithoutDetaching($preparedRow['usage_ids']);
                    }
                    if ($question->status !== $preparedRow['status']) {
                        $question->update(['status' => $preparedRow['status']]);
                        $wasUpdated = true;
                    }

                    if ($wasUpdated) {
                        $this->updatedCount++;
                    } else {
                        $this->skippedCount++;
                    }

                    continue;
                }

                $questionUid = $preparedRow['uuid'];
                if (! $questionUid) {
                    $questionUid = (string) Str::uuid();
                }

                $existingUidQuestion = $latestByUid[$questionUid] ?? null;
                if ($existingUidQuestion) {
                    $this->updatedCount++;
                    $existingUidQuestion->update(['status' => 'retired']);
                } else {
                    $this->createdCount++;
                }

                $question = Question::create([
                    'uuid' => $questionUid,
                    'hash' => $preparedRow['hash'],
                    'content' => $preparedRow['content'],
                    'type_id' => $preparedRow['type_id'],
                    'options' => $preparedRow['options'],
                    'correct_options' => $preparedRow['correct_options'],
                    'justifications' => $preparedRow['justifications'],
                    'settings' => $preparedRow['settings'],
                    'difficulty_id' => $preparedRow['difficulty_id'],
                    'bloom_id' => $preparedRow['bloom_id'],
                    'status' => $preparedRow['status'],
                    'is_exam' => $preparedRow['is_exam'],
                ]);

                if (! empty($preparedRow['questionable_ids'])) {
                    match ($preparedRow['questionable_level']) {
                        'concept' => $question->concepts()->sync($preparedRow['questionable_ids']),
                        'topic' => $question->topics()->sync($preparedRow['questionable_ids']),
                        'objective' => $question->objectives()->sync($preparedRow['questionable_ids']),
                        default => null,
                    };
                }
                if (! empty($preparedRow['usage_ids'])) {
                    $question->usages()->syncWithoutDetaching($preparedRow['usage_ids']);
                }
                $existingByHash[$preparedRow['hash']] = $question;
                $latestByUid[$questionUid] = $question;
            }
        });

        $this->flushProgress('Processed chunk successfully.');
    }

    /**
     * Strip Unicode invisible characters (BOM, NBSP, zero-width spaces) from a scalar field.
     * PHP trim() only removes ASCII whitespace; Google Sheets / copy-paste can embed others.
     */
    private static function cleanScalar(mixed $value): string
    {
        $s = trim((string) $value);
        $s = preg_replace('/^[\p{Z}\x{FEFF}\x{200B}-\x{200D}]+|[\p{Z}\x{FEFF}\x{200B}-\x{200D}]+$/u', '', $s) ?? $s;

        return $s;
    }

    /**
     * Decode an XLS cell value: JSON array string → PHP array, fallback to newline-split.
     *
     * @return array<int, mixed>
     */
    private static function decodeField(mixed $value): array
    {
        if (empty($value)) {
            return [];
        }

        $trimmed = trim((string) $value);

        // TEMP DEBUG — remove after diagnosis
        if (str_contains($trimmed, 'Identify data ownership')) {
            $bytes = implode(' ', array_map(fn ($c) => sprintf('U+%04X', mb_ord($c)), mb_str_split(mb_substr($trimmed, 0, 8))));
            \Log::debug('[decodeField] raw first 8 chars: '.$bytes);
            \Log::debug('[decodeField] full value: '.$trimmed);
        }

        // PHP trim() only strips ASCII whitespace; strip Unicode invisible chars
        // (NBSP U+00A0, BOM U+FEFF, zero-width spaces) that Excel/Word prepend.
        $trimmed = preg_replace('/^[\p{Z}\x{FEFF}\x{200B}-\x{200D}]+|[\p{Z}\x{FEFF}\x{200B}-\x{200D}]+$/u', '', $trimmed) ?? $trimmed;

        // Normalize fullwidth/CJK bracket variants → ASCII [ ]
        $trimmed = strtr($trimmed, ["\u{FF3B}" => '[', "\u{FF3D}" => ']', "\u{3010}" => '[', "\u{3011}" => ']']);

        // Normalize all Unicode single/double quote variants (Word, PDFs, AI tools,
        // locale keyboards) to plain ASCII so the parsers below work consistently.
        $trimmed = preg_replace('/[\x{2018}-\x{201B}\x{275B}\x{275C}\x{FF07}\x{02BC}]/u', "'", $trimmed) ?? $trimmed;
        $trimmed = preg_replace('/[\x{201C}-\x{201F}\x{275D}\x{275E}\x{FF02}]/u', '"', $trimmed) ?? $trimmed;

        // Try decoding JSON first (handles XLS cells like `["A","B","C"]`)
        $decoded = json_decode($trimmed, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return array_values(array_filter($decoded, fn ($v) => ! empty(trim((string) $v))));
        }

        // Try parsing bracket-delimited lists: quoted `['A','B']` or bare `[A, B, C]`
        if (str_starts_with($trimmed, '[') && str_ends_with($trimmed, ']')) {
            $inner = substr($trimmed, 1, -1);

            // Single-quoted Python-style: ['A', 'B'] or ['A','B']
            // Strip the outer quote pair then split on the inter-item ', ' boundary.
            // A lazy regex would break on apostrophes inside items (e.g. "Owner's");
            // splitting on the quote-comma-quote pattern avoids that.
            if (str_starts_with(ltrim($inner), "'")) {
                $core = $inner;
                if (str_starts_with($core, "'")) {
                    $core = substr($core, 1);
                }
                if (str_ends_with($core, "'")) {
                    $core = substr($core, 0, -1);
                }
                $parts = preg_split("/'\s*,\s*'/", $core) ?: [];
                $parts = array_values(array_filter(array_map(
                    fn ($p) => str_replace("\\'", "'", trim($p)),
                    $parts
                )));
                if (! empty($parts)) {
                    return $parts;
                }
            }

            // Unquoted comma-separated items: [A, B, C]
            $parts = array_values(array_filter(array_map('trim', explode(',', $inner))));
            if (! empty($parts)) {
                return $parts;
            }
        }

        // Fallback: split by newlines (plain text XLS cells, one option per line)
        return array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $trimmed))));
    }

    /**
     * Translate XLS column aliases to the internal field names the importer expects.
     *
     * XLS exports often use human-friendly names (type_code, correct_answer, difficulty)
     * while the importer works with FK-style names (type_id, correct_options, difficulty_id).
     */
    private function normalizeRow(mixed $row): mixed
    {
        // type_code (e.g. "MCQ") → type_id (integer FK)
        if (empty($row['type_id']) && ! empty($row['type_code'])) {
            $code = strtoupper(trim((string) $row['type_code']));
            $row['type_id'] = $this->typeIdByCode[$code] ?? null;
        }

        // difficulty (integer) → difficulty_id
        if (empty($row['difficulty_id']) && isset($row['difficulty'])) {
            $row['difficulty_id'] = $row['difficulty'];
        }

        // correct_answer → correct_options
        if (empty($row['correct_options']) && ! empty($row['correct_answer'])) {
            $row['correct_options'] = $row['correct_answer'];
        }

        // explanation → justifications
        if (empty($row['justifications']) && ! empty($row['explanation'])) {
            $row['justifications'] = $row['explanation'];
        }

        // bloom_code / bloom_level (e.g. "L2" or integer) → bloom_id
        if (empty($row['bloom_id'])) {
            $bloomRaw = $row['bloom_code'] ?? $row['bloom_level'] ?? null;
            if (! empty($bloomRaw)) {
                $bloomCode = strtoupper(trim((string) $bloomRaw));
                $row['bloom_id'] = $this->bloomIdByCode[$bloomCode] ?? null;
            }
        }

        // difficulty_level → difficulty_id
        if (empty($row['difficulty_id']) && ! empty($row['difficulty_level'])) {
            $row['difficulty_id'] = $row['difficulty_level'];
        }

        return $row;
    }

    private function addError(int $rowIndex, string $message): void
    {
        $this->errorCount++;
        $rowNumber = $rowIndex + 2;
        $this->pendingErrors[] = [
            'row_number' => $rowNumber,
            'message' => 'Row '.$rowNumber.': '.$message,
        ];
    }

    /** @return array<int, string> */
    public function getErrors(): array
    {
        return array_column($this->pendingErrors, 'message');
    }

    public function chunkSize(): int
    {
        return 50;
    }

    public function finalMessage(): string
    {
        return sprintf(
            'Import complete. Created: %d, Updated: %d, Skipped duplicates: %d, Not production-ready (skipped): %d, Errors: %d.',
            $this->createdCount,
            $this->updatedCount,
            $this->skippedCount,
            $this->notReadyCount,
            $this->errorCount
        );
    }

    /**
     * @return array{
     *     uuid: string|null,
     *     hash: string,
     *     content: string,
     *     type_id: int,
     *     difficulty_id: int,
     *     bloom_id: int|null,
     *     options: array<int, mixed>,
     *     correct_options: array<int, mixed>,
     *     justifications: array<int, mixed>,
     *     settings: array<array-key, mixed>,
     *     status: string,
     *     is_exam: bool,
     *     questionable_level: 'concept'|'topic'|'objective'|null,
     *     questionable_ids: array<int, int>,
     *     usage_ids: array<int, int>,
     * }|null
     */
    private function prepareRowData(mixed $row, int $rowIndex): ?array
    {
        $content = trim((string) ($row['content'] ?? ''));
        if ($content === '') {
            return null;
        }

        // Only extract rows the sheet explicitly marks production-ready; sheets without a
        // production_ready column at all keep the prior behavior (import everything, status
        // derived from is_free) since there's no readiness signal to filter on.
        $hasProdReady = is_array($row) ? array_key_exists('production_ready', $row) : (method_exists($row, 'has') && $row->has('production_ready'));
        if ($hasProdReady) {
            if (strcasecmp(trim((string) ($row['production_ready'] ?? '')), 'yes') !== 0) {
                $this->notReadyCount++;

                return null;
            }
            $status = 'published';
        } else {
            $status = empty($row['is_free']) || filter_var($row['is_free'], FILTER_VALIDATE_BOOLEAN) ? 'published' : 'draft';
        }

        $typeId = (int) ($row['type_id'] ?? 0);
        if ($typeId <= 0) {
            $typeId = 1;
        }

        $difficultyId = (int) ($row['difficulty_id'] ?? 0);
        if ($difficultyId <= 0) {
            $difficultyId = 3;
        }

        $options = self::decodeField($row['options'] ?? '');
        $correctOptions = self::decodeField($row['correct_options'] ?? '');
        if (empty($options) || empty($correctOptions)) {
            $this->addError($rowIndex, 'options and correct_options are required.');

            return null;
        }

        $questionable = $this->resolveQuestionable($row, $rowIndex);
        $usageIds = $this->resolveUsageIds($row, $rowIndex);
        $justifications = self::decodeField($row['justifications'] ?? '');
        $settings = $this->decodeSettings($row['settings'] ?? []);
        $bloomId = isset($row['bloom_id']) && $row['bloom_id'] !== '' ? (int) $row['bloom_id'] : null;
        $isExam = ! empty($row['is_exam']) && filter_var($row['is_exam'], FILTER_VALIDATE_BOOLEAN);

        $hashPayload = [
            'content' => $content,
            'type_id' => $typeId,
            'difficulty_id' => $difficultyId,
            'options' => array_values($options),
            'correct_options' => array_values($correctOptions),
            'settings' => $settings,
        ];

        return [
            'uuid' => ! empty($row['uuid']) ? trim((string) $row['uuid']) : null,
            'hash' => hash('sha256', json_encode($hashPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)),
            'content' => $content,
            'type_id' => $typeId,
            'difficulty_id' => $difficultyId,
            'bloom_id' => $bloomId,
            'options' => $options,
            'correct_options' => $correctOptions,
            'justifications' => $justifications,
            'settings' => $settings,
            'status' => $status,
            'is_exam' => $isExam,
            'questionable_level' => $questionable['level'],
            'questionable_ids' => $questionable['ids'],
            'usage_ids' => $usageIds,
        ];
    }

    /** @return array{level: 'concept'|'topic'|'objective'|null, ids: array<int, int>} */
    private function resolveQuestionable(mixed $row, int $rowIndex): array
    {
        $conceptNumber = self::cleanScalar($row['concept_number'] ?? '');
        if ($conceptNumber !== '') {
            $rawCourseCode = self::cleanScalar($row['course_code'] ?? '');
            if ($rawCourseCode === '') {
                $this->addError($rowIndex, "course_code is required when concept_number '{$conceptNumber}' is provided.");

                return ['level' => null, 'ids' => []];
            }
            $normalizedCourse = strtoupper((string) preg_replace('/[^a-z0-9]/i', '', $rawCourseCode));
            $key = $normalizedCourse.'|'.strtoupper($conceptNumber);
            if (! isset($this->conceptIdByHierarchy[$key])) {
                $this->addError($rowIndex, "Concept number '{$conceptNumber}' was not found (course '{$rawCourseCode}').");

                return ['level' => null, 'ids' => []];
            }

            return ['level' => 'concept', 'ids' => [$this->conceptIdByHierarchy[$key]]];
        }

        // If topic_number has 4+ parts (e.g. "3.1.5.1"), it's a concept-hierarchy number
        // placed in the wrong column — try it as a concept before running topic lookup.
        $topicNumberRaw = self::cleanScalar($row['topic_number'] ?? $row['topic_order'] ?? $row['topic_no'] ?? '');
        if ($topicNumberRaw !== '' && substr_count($topicNumberRaw, '.') >= 3) {
            $rawCourseCode = self::cleanScalar($row['course_code'] ?? '');
            if ($rawCourseCode !== '') {
                $normalizedCourse = strtoupper((string) preg_replace('/[^a-z0-9]/i', '', $rawCourseCode));
                $key = $normalizedCourse.'|'.strtoupper($topicNumberRaw);
                if (isset($this->conceptIdByHierarchy[$key])) {
                    return ['level' => 'concept', 'ids' => [$this->conceptIdByHierarchy[$key]]];
                }
            }
        }

        $topicIds = $this->resolveTopicIds($row, $rowIndex);
        if (! empty($topicIds)) {
            return ['level' => 'topic', 'ids' => $topicIds];
        }

        $objectiveNumber = trim((string) ($row['objective_number'] ?? ''));
        if ($objectiveNumber !== '') {
            $key = strtoupper($objectiveNumber);
            if (! isset($this->objectiveIdByCode[$key])) {
                $this->addError($rowIndex, "Objective number '{$objectiveNumber}' was not found.");

                return ['level' => null, 'ids' => []];
            }

            return ['level' => 'objective', 'ids' => [$this->objectiveIdByCode[$key]]];
        }

        return ['level' => null, 'ids' => []];
    }

    /** @return array<int, int> */
    private function resolveTopicIds(mixed $row, int $rowIndex): array
    {
        $resolvedTopicIds = [];
        $fileTopicCodes = array_filter(array_map('trim', explode(',', (string) ($row['topics'] ?? ''))));
        if (! empty($fileTopicCodes) && empty($this->topicIdByCode)) {
            $this->addError($rowIndex, 'topics column is unavailable in this environment. Use topic_number with course_code.');
        }
        foreach ($fileTopicCodes as $topicCode) {
            $normalizedTopicCode = strtoupper($topicCode);
            if (! isset($this->topicIdByCode[$normalizedTopicCode])) {
                $this->addError($rowIndex, "Topic code '{$topicCode}' was not found.");

                continue;
            }
            $resolvedTopicIds[] = $this->topicIdByCode[$normalizedTopicCode];
        }

        $courseCode = strtoupper(self::cleanScalar($row['course_code'] ?? ''));
        $topicNumberValue = $row['topic_number'] ?? $row['topic_order'] ?? $row['topic_no'] ?? null;
        $topicNumbers = self::decodeField($topicNumberValue);
        foreach ($topicNumbers as $topicNumber) {
            $normalizedTopicNumber = trim((string) $topicNumber);
            if ($normalizedTopicNumber === '') {
                continue;
            }
            if ($courseCode === '') {
                $this->addError($rowIndex, "course_code is required when topic_number '{$normalizedTopicNumber}' is provided.");

                continue;
            }
            $lookupKey = $courseCode.'|'.$normalizedTopicNumber;
            if (! isset($this->topicIdByCourseAndNumber[$lookupKey])) {
                $this->addError($rowIndex, "Topic number '{$normalizedTopicNumber}' was not found for course '{$courseCode}'.");

                continue;
            }
            $resolvedTopicIds[] = $this->topicIdByCourseAndNumber[$lookupKey];
        }

        $lessonCode = strtoupper(trim((string) ($row['lesson_code'] ?? '')));
        if ($lessonCode !== '') {
            if (! $this->supportsLessonTopicLookup) {
                $this->addError($rowIndex, 'lesson_code lookup is unavailable in this environment. Use topic_number with course_code.');

                $resolvedTopicIds = array_values(array_unique(array_map('intval', $resolvedTopicIds)));
                sort($resolvedTopicIds);

                return $resolvedTopicIds;
            }
            $lessonTopics = [];
            if ($courseCode !== '') {
                $lessonTopics = $this->lessonTopicIdsByCourseAndCode[$courseCode.'|'.$lessonCode] ?? null;
                if ($lessonTopics === null) {
                    $this->addError($rowIndex, "Lesson '{$lessonCode}' was not found for course '{$courseCode}'.");
                    $lessonTopics = [];
                }
            } else {
                $lessonTopics = $this->lessonTopicIdsByCode[$lessonCode] ?? [];
            }
            if ($courseCode === '' && isset($this->ambiguousLessonCodes[$lessonCode])) {
                $this->addError($rowIndex, "Lesson code '{$lessonCode}' is ambiguous across courses. Provide course_code.");
                $lessonTopics = [];
            } elseif (empty($lessonTopics)) {
                $this->addError($rowIndex, "Lesson '{$lessonCode}' did not resolve to topics.");
            }
            $resolvedTopicIds = array_merge($resolvedTopicIds, $lessonTopics);
        }

        $resolvedTopicIds = array_values(array_unique(array_map('intval', $resolvedTopicIds)));
        sort($resolvedTopicIds);

        return $resolvedTopicIds;
    }

    /** @return array<int, int> */
    private function resolveUsageIds(mixed $row, int $rowIndex): array
    {
        $rawUsage = $row['usage'] ?? $row['usages'] ?? null;
        if (($rawUsage === null || $rawUsage === '') && is_array($row)) {
            foreach ($row as $key => $value) {
                $normalizedKey = strtolower((string) preg_replace('/[^a-z0-9]/i', '', (string) $key));
                if (in_array($normalizedKey, ['usage', 'usages', 'questionusage', 'questionusages'], true)) {
                    $rawUsage = $value;
                    break;
                }
            }
        }
        if (empty($rawUsage)) {
            return [];
        }

        $usageTokens = self::decodeField($rawUsage);
        if (count($usageTokens) === 1) {
            $usageTokens = preg_split('/[,;]+/', (string) $usageTokens[0]) ?: $usageTokens;
        }

        $resolvedUsageIds = [];
        foreach ($usageTokens as $usageToken) {
            $normalizedUsage = strtolower(trim((string) $usageToken));
            if ($normalizedUsage === '') {
                continue;
            }
            if (! isset($this->usageIdByName[$normalizedUsage])) {
                $this->addError($rowIndex, "Usage '{$usageToken}' was not found.");

                continue;
            }
            $resolvedUsageIds[] = (int) $this->usageIdByName[$normalizedUsage];
        }

        $resolvedUsageIds = array_values(array_unique($resolvedUsageIds));
        sort($resolvedUsageIds);

        return $resolvedUsageIds;
    }

    /** @return array<array-key, mixed> */
    private function decodeSettings(mixed $value): array
    {
        if (is_array($value)) {
            return $value;
        }

        $raw = trim((string) $value);
        if ($raw === '') {
            return [];
        }

        $decoded = json_decode($raw, true);

        return is_array($decoded) ? $decoded : [];
    }

    private function flushProgress(string $message): void
    {
        if (! $this->progressCallback) {
            $this->pendingErrors = [];

            return;
        }

        ($this->progressCallback)([
            'processed_rows' => $this->processedRows,
            'created_count' => $this->createdCount,
            'updated_count' => $this->updatedCount,
            'skipped_count' => $this->skippedCount,
            'not_ready_count' => $this->notReadyCount,
            'error_count' => $this->errorCount,
            'errors' => $this->pendingErrors,
            'message' => $message,
        ]);

        $this->pendingErrors = [];
    }
}
