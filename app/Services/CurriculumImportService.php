<?php

namespace App\Services;

use App\Models\Course;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PhpOffice\PhpSpreadsheet\IOFactory;

class CurriculumImportService
{
    private ?bool $objectivesHasNumber = null;

    private ?string $objectivesNumberColumnType = null;

    /**
     * @param  callable(array<string,mixed>):void  $progress
     * @return array{
     *     domains: array{created:int,updated:int,processed:int},
     *     objectives: array{created:int,updated:int,processed:int},
     *     lessons: array{created:int,updated:int,processed:int},
     *     topics: array{created:int,updated:int},
     *     concepts: array{created:int,updated:int,processed:int,unmatched:int,unmatchedDetails:array<int,string>},
     *     supporting_tasks: array{created:int,updated:int,processed:int},
     *     deleted: array{domains:int,objectives:int,lessons:int,topics:int},
     * }
     */
    public function import(string $absolutePath, Course $course, bool $deleteMissing, callable $progress): array
    {
        $spreadsheet = IOFactory::load($absolutePath);
        $domainsSheet = $spreadsheet->getSheetByName('Domains');
        $objectivesSheet = $spreadsheet->getSheetByName('Objectives');
        $lessonsSheet = $spreadsheet->getSheetByName('Lessons');
        $topicsSheet = $spreadsheet->getSheetByName('Topics');
        $conceptsSheet = $spreadsheet->getSheetByName('Concepts');
        $supportingTasksSheet = $spreadsheet->getSheetByName('Supporting Tasks')
            ?? $spreadsheet->getSheetByName('Supporting Task')
            ?? $spreadsheet->getSheetByName('Tasks');

        if ($domainsSheet) {
            [$domainMaps, $domainStats] = $this->importDomainsSheet($course, $domainsSheet->toArray(null, true, true, true), $progress);
        } else {
            $domainMaps = ['byNumber' => [], 'byName' => []];
            foreach (DB::table('domains')->where('course_id', $course->id)->whereNull('deleted_at')->get(['id', 'number', 'name']) as $d) {
                $domainMaps['byNumber'][(int) $d->number] = (int) $d->id;
                $domainMaps['byName'][mb_strtolower((string) $d->name)] = (int) $d->id;
            }
            $domainStats = ['created' => 0, 'updated' => 0, 'processed' => 0];
        }
        $availableSheets = [
            'domains' => $domainsSheet !== null,
            'objectives' => $objectivesSheet !== null,
            'lessons' => $lessonsSheet !== null,
            'topics' => $topicsSheet !== null,
        ];

        [$objectiveStats, $objectiveCodeMap] = $objectivesSheet
            ? $this->importObjectivesSheet($domainMaps, $objectivesSheet->toArray(null, true, true, true), $progress)
            : [['created' => 0, 'updated' => 0, 'processed' => 0], []];

        [$lessonStats, $lessonCodeMap] = $lessonsSheet
            ? $this->importLessonsSheet($domainMaps, $lessonsSheet->toArray(null, true, true, true), $progress)
            : [['created' => 0, 'updated' => 0, 'processed' => 0], []];

        $topicStats = $topicsSheet
            ? $this->importTopicsSheet($domainMaps, $topicsSheet->toArray(null, true, true, true), $progress)
            : ['created' => 0, 'updated' => 0, 'processed' => 0, 'topicIdMap' => [], 'topicLookup' => []];

        $conceptStats = $conceptsSheet
            ? $this->importConceptsSheet($course, $conceptsSheet->toArray(null, true, true, true), $progress, $topicStats['topicLookup'] ?? [])
            : ['created' => 0, 'updated' => 0, 'processed' => 0, 'unmatched' => 0, 'unmatchedDetails' => []];

        $supportingTaskStats = $supportingTasksSheet
            ? $this->importSupportingTasksSheet($course, $supportingTasksSheet->toArray(null, true, true, true), $progress)
            : ['created' => 0, 'updated' => 0, 'processed' => 0];

        $deleted = ['domains' => 0, 'objectives' => 0, 'lessons' => 0, 'topics' => 0];
        if ($deleteMissing) {
            $deleted = $this->deleteMissingCurriculumRecords(
                $course,
                array_values($domainMaps['byNumber']),
                $objectiveCodeMap,
                $lessonCodeMap,
                $topicStats['topicIdMap'],
                $availableSheets
            );
        }

        return [
            'domains' => $domainStats,
            'objectives' => $objectiveStats,
            'lessons' => $lessonStats,
            'topics' => [
                'created' => $topicStats['created'],
                'updated' => $topicStats['updated'],
            ],
            'concepts' => $conceptStats,
            'supporting_tasks' => $supportingTaskStats,
            'deleted' => $deleted,
        ];
    }

    /** @return array{byNumber: array<int,int>, byName: array<string,int>} */
    private function domainMaps(): array
    {
        return ['byNumber' => [], 'byName' => []];
    }

    /**
     * @param  array<int,array<string,mixed>>  $rows
     * @param  callable(array<string,mixed>):void  $progress
     * @return array{0: array{byNumber: array<int, int>, byName: array<string, int>}, 1: array{created:int, updated:int, processed:int}}
     */
    private function importDomainsSheet(Course $course, array $rows, callable $progress): array
    {
        $created = $updated = $processed = 0;
        $maps = $this->domainMaps();
        $headerMap = $this->headerMap($rows);

        foreach ($rows as $index => $row) {
            if ($this->isHeaderRow($row)) {
                continue;
            }
            $number = (int) ($this->pickCell($row, $headerMap, ['number', 'domain_number', 'domain_id'], 'A') ?? 0);
            $name = trim((string) ($this->pickCell($row, $headerMap, ['name', 'domain_name', 'domain'], 'B') ?? ''));
            $weightRaw = $this->pickCell($row, $headerMap, ['weight_percentage', 'weight_percent', 'weight', 'percentage', 'weightage'], 'C');
            $description = trim((string) ($this->pickCell($row, $headerMap, ['description', 'desrciption', 'domain_description'], 'D') ?? ''));
            if ($number <= 0 || $name === '') {
                continue;
            }
            $weightPercentage = $this->parseWeightPercentage($weightRaw);
            $processed++;
            $existing = DB::table('domains')->where('course_id', $course->id)->where('number', $number)->first();
            $payload = [
                'name' => $name,
                'slug' => str()->slug($name),
                'weight_percentage' => $weightPercentage,
                'description' => $description !== '' ? $description : null,
                'deleted_at' => null,
                'updated_at' => now(),
            ];
            if ($existing) {
                DB::table('domains')->where('id', $existing->id)->update($payload);
                $domainId = (int) $existing->id;
                $updated++;
            } else {
                $domainId = (int) DB::table('domains')->insertGetId([
                    'course_id' => $course->id,
                    'number' => $number,
                    'name' => $name,
                    'slug' => str()->slug($name),
                    'weight_percentage' => $weightPercentage,
                    'description' => $description !== '' ? $description : null,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $created++;
            }
            $maps['byNumber'][$number] = $domainId;
            $maps['byName'][mb_strtolower($name)] = $domainId;
            $progress(['section' => 'Domains', 'section_step' => 1, 'section_total_steps' => 6, 'message' => "Domains (Row {$processed}): Synced domain '{$name}'", 'processed' => 1]);
        }

        return [$maps, ['created' => $created, 'updated' => $updated, 'processed' => $processed]];
    }

    /**
     * @param  array{byNumber: array<int,int>, byName: array<string,int>}  $domainMaps
     * @param  array<int,array<string,mixed>>  $rows
     * @param  callable(array<string,mixed>):void  $progress
     * @return array{0: array{created:int, updated:int, processed:int}, 1: array<int,array<int,string>>}
     */
    private function importObjectivesSheet(array $domainMaps, array $rows, callable $progress): array
    {
        $created = $updated = $processed = 0;
        $codeMap = [];
        $orderByDomain = [];
        $headerMap = $this->headerMap($rows);

        $hasObjectiveNumber = $this->objectivesHasNumber ??= Schema::hasColumn('objectives', 'number');
        $objectiveNumberColumnType = $this->objectivesNumberColumnType ??= ($hasObjectiveNumber ? Schema::getColumnType('objectives', 'number') : '');
        $hasObjectiveSlug = Schema::hasColumn('objectives', 'slug');

        foreach ($rows as $index => $row) {
            if ($this->isHeaderRow($row)) {
                continue;
            }
            $domainRef = strtoupper(trim((string) ($this->pickCell($row, $headerMap, ['domain_number', 'domain_id', 'domain', 'domain_ref'], 'A') ?? '')));
            $code = trim((string) ($this->pickCell($row, $headerMap, ['code', 'objective_code', 'id', 'objective_id'], 'D')));
            if ($code === '') {
                $code = trim((string) ($this->pickCell($row, $headerMap, ['id', 'objective_id', 'code'], 'B')));
            }
            $name = trim((string) ($this->pickCell($row, $headerMap, ['name', 'objective_name', 'title'], 'C')));
            $numberValue = $this->pickCell($row, $headerMap, ['number', 'objective_number', 'order', 'sort_order'], 'B');
            $objectiveNumberRaw = trim((string) ($numberValue ?? ''));
            if ($objectiveNumberRaw === '') {
                $objectiveNumberRaw = trim((string) ($this->pickCell($row, $headerMap, ['exam_ref', 'exam_reference', 'ref'], 'E') ?? ''));
            }
            if ($objectiveNumberRaw === '' && preg_match('/^(\d+(?:\.\d+)+)/', $code, $matches) === 1) {
                $objectiveNumberRaw = $matches[1];
            }
            $objectiveNumber = null;
            if ($objectiveNumberRaw !== '') {
                if (in_array($objectiveNumberColumnType, ['smallint', 'integer', 'bigint'], true)) {
                    $objectiveNumber = (int) floor((float) $objectiveNumberRaw);
                } else {
                    $objectiveNumber = $objectiveNumberRaw;
                }
            }
            if ($domainRef === '' || $code === '' || $name === '') {
                continue;
            }
            $domainId = $this->resolveDomainId($domainRef, $domainMaps);
            if (! $domainId) {
                continue;
            }
            $processed++;
            $codeMap[$domainId] = $codeMap[$domainId] ?? [];
            $codeMap[$domainId][] = $code;
            $orderByDomain[$domainId] = ($orderByDomain[$domainId] ?? 0) + 1;
            $order = $this->extractOrder($objectiveNumberRaw, $orderByDomain[$domainId]);
            $objectiveSlug = str()->slug($code);
            $existing = DB::table('objectives')->where('domain_id', $domainId)->where('code', $code)->first();
            if ($existing) {
                $updatePayload = [
                    'name' => $name,
                    'order' => $order,
                    'updated_at' => now(),
                ];
                if ($hasObjectiveNumber) {
                    $updatePayload['number'] = $objectiveNumber;
                }
                if ($hasObjectiveSlug) {
                    $updatePayload['slug'] = $objectiveSlug;
                }
                DB::table('objectives')->where('id', $existing->id)->update($updatePayload);
                $updated++;
            } else {
                $insertPayload = [
                    'domain_id' => $domainId,
                    'code' => $code,
                    'name' => $name,
                    'order' => $order,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                if ($hasObjectiveNumber) {
                    $insertPayload['number'] = $objectiveNumber;
                }
                if ($hasObjectiveSlug) {
                    $insertPayload['slug'] = $objectiveSlug;
                }
                DB::table('objectives')->insert($insertPayload);
                $created++;
            }
            $progress(['section' => 'Objectives', 'section_step' => 2, 'section_total_steps' => 6, 'message' => "Objectives (Row {$processed}): Synced objective '{$name}'", 'processed' => 1]);
        }

        return [['created' => $created, 'updated' => $updated, 'processed' => $processed], $codeMap];
    }

    /**
     * @param  array{byNumber: array<int,int>, byName: array<string,int>}  $domainMaps
     * @param  array<int,array<string,mixed>>  $rows
     * @param  callable(array<string,mixed>):void  $progress
     * @return array{0: array{created:int, updated:int, processed:int}, 1: array<int,array<int,string>>}
     */
    private function importLessonsSheet(array $domainMaps, array $rows, callable $progress): array
    {
        $created = $updated = $processed = 0;
        $lessonMap = [];
        $headerMap = $this->headerMap($rows);
        $defaultOrderByCourse = [];
        $courseId = $this->resolveCourseIdFromDomainMaps($domainMaps);
        if (! $courseId) {
            return [['created' => 0, 'updated' => 0, 'processed' => 0], []];
        }
        foreach ($rows as $index => $row) {
            if ($this->isHeaderRow($row)) {
                continue;
            }
            $domainRef = strtoupper(trim((string) ($this->pickCell($row, $headerMap, ['domain_number', 'domain_id', 'domain', 'domain_ref'], 'E') ?? '')));
            $lessonCode = trim((string) ($this->pickCell($row, $headerMap, ['lesson_code', 'code', 'lesson_id', 'id'], 'C')));
            if ($lessonCode === '') {
                $lessonCode = trim((string) ($this->pickCell($row, $headerMap, ['lesson_id', 'id', 'lesson_code'], 'C')));
            }
            $lessonName = trim((string) ($this->pickCell($row, $headerMap, ['lesson_name', 'name', 'title'], 'B')));
            if ($lessonName === '') {
                $lessonName = $lessonCode;
            }
            $lessonDescription = trim((string) ($this->pickCell($row, $headerMap, ['description', 'lesson_description'], 'D')));
            if ($lessonCode === '' || $lessonName === '') {
                continue;
            }

            if ($domainRef === '' && preg_match('/^(\d+)/', $lessonCode, $matches) === 1) {
                $domainRef = $matches[1];
            }

            $existing = null;
            $existing = DB::table('lessons')
                ->where('course_id', $courseId)
                ->where(function ($query) use ($lessonCode, $lessonName) {
                    $query->where('code', $lessonCode)
                        ->orWhere('name', $lessonName);
                })
                ->first();
            $processed++;
            $numberValue = $this->pickCell($row, $headerMap, ['lesson_number', 'number', 'order', 'sort_order'], 'A');
            $defaultOrderByCourse[$courseId] = ($defaultOrderByCourse[$courseId] ?? 0) + 1;
            $order = $this->extractOrder($numberValue, $defaultOrderByCourse[$courseId]);
            $number = $order;
            $payload = [
                'name' => $lessonName,
                'slug' => str()->slug($lessonCode),
                'description' => $lessonDescription !== '' ? $lessonDescription : null,
                'number' => $order,
                'order' => $order,
                'deleted_at' => null,
                'updated_at' => now(),
            ];
            if ($existing) {
                DB::table('lessons')->where('id', $existing->id)->update($payload);
                $updated++;
            } else {
                DB::table('lessons')->insert([
                    'course_id' => $courseId,
                    'code' => $lessonCode,
                    'name' => $lessonName,
                    'slug' => str()->slug($lessonCode),
                    'description' => $lessonDescription !== '' ? $lessonDescription : null,
                    'number' => $order,
                    'order' => $order,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $created++;
            }
            foreach ($domainMaps['byNumber'] as $mappedDomainId) {
                $lessonMap[$mappedDomainId] = $lessonMap[$mappedDomainId] ?? [];
                $lessonMap[$mappedDomainId][] = $lessonCode;
            }
            $progress(['section' => 'Lessons', 'section_step' => 3, 'section_total_steps' => 6, 'message' => "Lessons (Row {$processed}): Synced lesson '{$lessonName}'", 'processed' => 1]);
        }

        return [['created' => $created, 'updated' => $updated, 'processed' => $processed], $lessonMap];
    }

    /**
     * @param  array{byNumber: array<int,int>, byName: array<string,int>}  $domainMaps
     * @param  array<int,array<string,mixed>>  $rows
     * @param  callable(array<string,mixed>):void  $progress
     * @return array{created:int,updated:int,processed:int,topicIdMap: array<int,array<int,int>>}
     */
    private function importTopicsSheet(array $domainMaps, array $rows, callable $progress): array
    {
        $created = $updated = $processed = 0;
        $topicIdMap = [];
        $topicLookup = [];
        $headerMap = $this->headerMap($rows);
        $defaultOrderByLesson = [];
        $objectiveCache = []; // "domainId:code" => objective_id, prevents duplicate inserts
        $courseId = $this->resolveCourseIdFromDomainMaps($domainMaps);
        if (! $courseId) {
            return ['created' => 0, 'updated' => 0, 'processed' => 0, 'topicIdMap' => [], 'topicLookup' => []];
        }
        foreach ($rows as $index => $row) {
            if ($this->isHeaderRow($row)) {
                continue;
            }
            $domainRef = strtoupper(trim((string) ($this->pickCell($row, $headerMap, ['domain_number', 'domain_id', 'domain', 'domain_ref'], 'G') ?? '')));
            $lessonRef = trim((string) ($this->pickCell($row, $headerMap, ['lesson_number', 'lesson_id', 'lesson_code', 'lesson', 'id'], 'D')));
            $topicName = trim((string) ($this->pickCell($row, $headerMap, ['topic_name', 'name', 'title'], 'B')));
            if ($topicName === '') {
                $topicName = trim((string) ($this->pickCell($row, $headerMap, ['name', 'topic'], 'B')));
            }
            $topicCode = trim((string) ($this->pickCell($row, $headerMap, ['code', 'topic_code', 'topic_slug', 'topic_number'], 'D')));
            $topicNum = strtoupper(trim((string) ($this->pickCell($row, $headerMap, ['number', 'topic_number', 'topic_id', 'id'], 'A') ?? '')));
            $objectiveRef = trim((string) ($this->pickCell($row, $headerMap, ['objective_number', 'objective_code', 'objective', 'objective_id'], 'E')));
            if (
                $this->normalizeHeader($topicName) === 'name'
                && $this->normalizeHeader($topicCode) === 'code'
            ) {
                continue;
            }
            if ($topicName === '') {
                continue;
            }

            $lessonQuery = DB::table('lessons')->where('course_id', $courseId)->whereNull('deleted_at');
            $resolvedDomainId = null;
            if ($domainRef !== '') {
                $resolvedDomainId = $this->resolveDomainId($domainRef, $domainMaps);
            }

            if (preg_match('/^\d+$/', $lessonRef) === 1) {
                $lesson = $lessonQuery->where('number', (int) $lessonRef)->first();
            } else {
                $lesson = $lessonQuery->where('code', $lessonRef)->first();
            }
            if (! $lesson && preg_match('/^\d+\.(\d+)$/', $lessonRef, $lessonRefMatch) === 1) {
                $lesson = $lessonQuery->where('number', (int) $lessonRefMatch[1])->first();
            }
            // When no lesson exists but an objective reference is present, topics can still
            // be imported linked to a domain/objective without a lesson_topic pivot entry.
            if (! $lesson && $objectiveRef === '') {
                continue;
            }
            if ($lesson) {
                $domainId = $resolvedDomainId ?: DB::table('topics')
                    ->join('lesson_topic', 'lesson_topic.topic_id', '=', 'topics.id')
                    ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
                    ->where('lesson_topic.lesson_id', (int) $lesson->id)
                    ->value('objectives.domain_id');
                if (! $domainId) {
                    $domainId = array_values($domainMaps['byNumber'])[0] ?? null;
                }
            } else {
                $domainId = $resolvedDomainId ?: (array_values($domainMaps['byNumber'])[0] ?? null);
            }
            if (! $domainId) {
                continue;
            }
            $domainId = (int) $domainId;
            $processed++;
            $orderValue = $this->pickCell($row, $headerMap, ['topic_order', 'order', 'sort_order', 'number'], 'A');
            if ($lesson) {
                $defaultOrderByLesson[(int) $lesson->id] = ($defaultOrderByLesson[(int) $lesson->id] ?? 0) + 1;
                $order = $this->extractOrder($orderValue, $defaultOrderByLesson[(int) $lesson->id]);
            } else {
                $defaultOrderByLesson[$domainId] = ($defaultOrderByLesson[$domainId] ?? 0) + 1;
                $order = $this->extractOrder($orderValue, $defaultOrderByLesson[$domainId]);
            }
            $slug = $topicCode !== '' ? str()->slug($topicCode) : str()->slug($topicName);
            $slug = rtrim(mb_substr($slug, 0, 250), '-');

            $objectiveCode = null;
            $objectiveId = null;
            if ($objectiveRef !== '') {
                if (
                    ! $resolvedDomainId
                    && preg_match('/^(\d+)\.\d+$/', $objectiveRef, $objectiveDomainMatch) === 1
                    && isset($domainMaps['byNumber'][(int) $objectiveDomainMatch[1]])
                ) {
                    $resolvedDomainId = $domainMaps['byNumber'][(int) $objectiveDomainMatch[1]];
                    $domainId = (int) $resolvedDomainId;
                }

                $objectiveQuery = DB::table('objectives');
                if ($resolvedDomainId) {
                    $objectiveQuery->where('domain_id', (int) $resolvedDomainId);
                } else {
                    $objectiveQuery->whereIn('domain_id', array_values($domainMaps['byNumber']));
                }
                if (preg_match('/^\d+\.\d+$/', $objectiveRef) === 1) {
                    $objective = $objectiveQuery
                        ->where(function ($query) use ($objectiveRef) {
                            $query->where('number', $objectiveRef)
                                ->orWhere('code', $objectiveRef);
                        })
                        ->select('id', 'code', 'domain_id')
                        ->first();
                } elseif (ctype_digit($objectiveRef)) {
                    $objective = $objectiveQuery
                        ->where(function ($query) use ($objectiveRef) {
                            $query->where('id', (int) $objectiveRef)
                                ->orWhere('number', $objectiveRef);
                        })
                        ->select('id', 'code', 'domain_id')
                        ->first();
                } else {
                    $objective = $objectiveQuery
                        ->where(function ($query) use ($objectiveRef) {
                            $query->where('code', $objectiveRef)
                                ->orWhere('number', $objectiveRef);
                        })
                        ->select('id', 'code', 'domain_id')
                        ->first();
                }
                if ($objective) {
                    $objectiveId = (int) $objective->id;
                    $objectiveCode = $objective->code;
                    if ($objective->domain_id) {
                        $domainId = (int) $objective->domain_id;
                    }
                } else {
                    $cacheKey = $domainId.':'.$objectiveRef;
                    if (isset($objectiveCache[$cacheKey])) {
                        $objectiveId = $objectiveCache[$cacheKey];
                    } else {
                        $objectiveId = (int) DB::table('objectives')->insertGetId([
                            'domain_id' => $domainId,
                            'code' => $objectiveRef,
                            'number' => $objectiveRef,
                            'name' => $objectiveRef,
                            'order' => 0,
                            'is_active' => true,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        $objectiveCache[$cacheKey] = $objectiveId;
                    }
                    $objectiveCode = $objectiveRef;
                }
            }
            if (! $objectiveId && $domainId) {
                $cacheKey = 'general:'.$domainId;
                if (isset($objectiveCache[$cacheKey])) {
                    $objectiveId = $objectiveCache[$cacheKey];
                } else {
                    $existingGeneral = DB::table('objectives')
                        ->where('domain_id', $domainId)
                        ->where('code', 'general')
                        ->value('id');
                    if ($existingGeneral) {
                        $objectiveId = (int) $existingGeneral;
                    } else {
                        $objectiveId = (int) DB::table('objectives')->insertGetId([
                            'domain_id' => $domainId,
                            'code' => 'general',
                            'name' => 'General',
                            'order' => 0,
                            'is_active' => true,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                    $objectiveCache[$cacheKey] = $objectiveId;
                }
            }
            // Identity is resolved by stable, rename-proof keys, never by derived text (name/slug):
            // prefer the sheet's own positional number, then a code+name compound (code alone can be
            // a reused grouping label, not a unique ref), then name only as a last resort.
            $existing = null;
            if ($topicNum !== '') {
                $existing = DB::table('topics')->where('objective_id', $objectiveId)->where('number', $topicNum)->first();
            }
            if (! $existing && $topicCode !== '') {
                $existing = DB::table('topics')->where('objective_id', $objectiveId)->where('code', $topicCode)->where('name', $topicName)->first();
            }
            if (! $existing) {
                $existing = DB::table('topics')->where('objective_id', $objectiveId)->where('name', $topicName)->first();
            }
            $payload = [
                'objective_id' => $objectiveId,
                'name' => $topicName,
                'code' => $topicCode !== '' ? $topicCode : null,
                'number' => $topicNum !== '' ? $topicNum : null,
                'slug' => $slug,
                'order' => $order,
                'updated_at' => now(),
            ];
            if ($existing) {
                DB::table('topics')->where('id', $existing->id)->update($payload);
                $topicId = (int) $existing->id;
                $updated++;
            } else {
                $topicId = (int) DB::table('topics')->insertGetId([...$payload, 'is_active' => true, 'deleted_at' => null, 'created_at' => now()]);
                $created++;
            }

            if ($topicNum !== '') {
                $topicLookup[$topicNum] = $topicId;
            }
            if ($topicCode !== '') {
                $topicLookup[strtoupper($topicCode)] = $topicId;
            }
            $topicLookup[strtoupper($topicName)] = $topicId;
            $topicLookup[(string) $topicId] = $topicId;

            if ($lesson) {
                $existingPivot = DB::table('lesson_topic')
                    ->where('lesson_id', (int) $lesson->id)
                    ->where('topic_id', $topicId)
                    ->first();

                if ($existingPivot) {
                    DB::table('lesson_topic')->where('id', $existingPivot->id)->update([
                        'order' => $order,
                        'updated_at' => now(),
                    ]);
                } else {
                    DB::table('lesson_topic')->insert([
                        'lesson_id' => (int) $lesson->id,
                        'topic_id' => $topicId,
                        'order' => $order,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                $topicIdMap[(int) $lesson->id] = $topicIdMap[(int) $lesson->id] ?? [];
                $topicIdMap[(int) $lesson->id][] = $topicId;
            }
            $progress(['section' => 'Topics', 'section_step' => 4, 'section_total_steps' => 6, 'message' => "Topics (Row {$processed}): Synced topic '{$topicName}'", 'processed' => 1]);
        }

        return ['created' => $created, 'updated' => $updated, 'processed' => $processed, 'topicIdMap' => $topicIdMap, 'topicLookup' => $topicLookup];
    }

    /**
     * @param  array<int,array<string,mixed>>  $rows
     * @param  callable(array<string,mixed>):void  $progress
     * @param  array<string,int>  $topicLookup
     * @return array{created:int,updated:int,processed:int,unmatched:int,unmatchedDetails:array<int,string>}
     */
    private function importConceptsSheet(Course $course, array $rows, callable $progress, array $topicLookup = []): array
    {
        $created = $updated = $processed = $unmatched = 0;
        $unmatchedDetails = [];
        $headerMap = $this->headerMap($rows);
        $importedConceptIdsByTopic = [];

        $courseDomains = DB::table('domains')
            ->where('course_id', $course->id)
            ->whereNull('deleted_at')
            ->select(['id', 'number'])
            ->get();
        $domainIds = $courseDomains->pluck('id')->toArray();

        if (! empty($domainIds)) {
            $courseTopics = DB::table('topics')
                ->join('objectives', 'topics.objective_id', '=', 'objectives.id')
                ->whereIn('objectives.domain_id', $domainIds)
                ->whereNull('objectives.deleted_at')
                ->whereNull('topics.deleted_at')
                ->select(['topics.id', 'topics.code', 'topics.number', 'topics.name', 'topics.order', 'objectives.number as objective_number', 'objectives.id as objective_id'])
                ->orderBy('objectives.id')
                ->orderBy('topics.order')
                ->orderBy('topics.id')
                ->get();

            $objTopicCount = [];
            foreach ($courseTopics as $t) {
                $tid = (int) $t->id;
                $topicLookup[(string) $tid] = $tid;
                if ($t->number) {
                    $topicLookup[strtoupper(trim((string) $t->number))] = $tid;
                }
                if ($t->code) {
                    $topicLookup[strtoupper(trim((string) $t->code))] = $tid;
                }
                if ($t->name) {
                    $topicLookup[strtoupper(trim((string) $t->name))] = $tid;
                }

                $objId = (int) $t->objective_id;
                $objTopicCount[$objId] = ($objTopicCount[$objId] ?? 0) + 1;
                $rank = $objTopicCount[$objId];

                if ($t->objective_number) {
                    $dottedNum = strtoupper(trim((string) $t->objective_number)).'.'.$rank;
                    $topicLookup[$dottedNum] = $tid;
                }
            }
        }

        // objectives.number stores the dotted code e.g. "1.1" → build a lookup by that.
        // Use the FIRST (lowest) id per number within this course: topics are linked to the first objective inserted
        // for each number, and later duplicates (data corruption) must not shadow it.
        $objectiveIdByNumber = [];
        if (! empty($domainIds)) {
            $objectiveIdByNumber = DB::table('objectives')
                ->whereIn('domain_id', $domainIds)
                ->whereNull('deleted_at')
                ->select(['id', 'number', 'code'])
                ->whereNotNull('number')
                ->orderBy('id')
                ->get()
                ->reduce(function (array $carry, $row): array {
                    $key = strtoupper(trim((string) $row->number));
                    if (! array_key_exists($key, $carry)) {
                        $carry[$key] = (int) $row->id;
                    }
                    $codeKey = strtoupper(trim((string) $row->code));
                    if ($codeKey !== '' && ! array_key_exists($codeKey, $carry)) {
                        $carry[$codeKey] = (int) $row->id;
                    }

                    return $carry;
                }, []);
        }

        // Rank each topic within its objective (1, 2, 3…) sorted by topics.order ASC
        // key: "objective_id:rank" → topic_id
        $topicByObjRank = [];
        $objTopicCountRank = [];
        if (! empty($domainIds)) {
            foreach (
                DB::table('topics')
                    ->join('objectives', 'topics.objective_id', '=', 'objectives.id')
                    ->whereIn('objectives.domain_id', $domainIds)
                    ->whereNull('topics.deleted_at')
                    ->select(['topics.id', 'topics.objective_id', 'topics.order'])
                    ->orderBy('topics.objective_id')
                    ->orderBy('topics.order')
                    ->orderBy('topics.id')
                    ->get() as $t
            ) {
                $objId = (int) $t->objective_id;
                $objTopicCountRank[$objId] = ($objTopicCountRank[$objId] ?? 0) + 1;
                $topicByObjRank[$objId.':'.$objTopicCountRank[$objId]] = (int) $t->id;
            }
        }

        $conceptOrderByTopic = []; // topic_id → running order counter

        foreach ($rows as $index => $row) {
            if ($this->isHeaderRow($row)) {
                continue;
            }

            $topicNumber = strtoupper(trim((string) ($this->pickCell($row, $headerMap, ['topic_number', 'topic_code', 'topic', 'topic_id', 'topic_ref'], 'A') ?? '')));
            $objRef = strtoupper(trim((string) ($this->pickCell($row, $headerMap, ['objective_number', 'objective_code', 'objective', 'objective_id'], 'E') ?? '')));
            $name = trim((string) ($this->pickCell($row, $headerMap, ['name', 'concept_name', 'concept', 'number', 'concept_number'], 'B') ?? ''));

            if ($name === '') {
                continue;
            }

            $topicId = null;
            if ($topicNumber !== '' && isset($topicLookup[$topicNumber])) {
                $topicId = (int) $topicLookup[$topicNumber];
            }
            if (! $topicId && isset($topicLookup[strtoupper($name)])) {
                $topicId = (int) $topicLookup[strtoupper($name)];
            }
            if (! $topicId && $topicNumber !== '') {
                // Try finding objective directly or via dot-prefix
                $parts = explode('.', $topicNumber);
                $topicRank = (int) end($parts);
                $objectiveId = null;
                if ($objRef !== '') {
                    $objectiveId = $objectiveIdByNumber[$objRef] ?? null;
                }
                if (! $objectiveId && count($parts) >= 2) {
                    $objectiveNumber = implode('.', array_slice($parts, 0, -1));
                    $objectiveId = $objectiveIdByNumber[$objectiveNumber] ?? null;
                }
                if ($objectiveId && $topicRank > 0) {
                    $topicId = $topicByObjRank[$objectiveId.':'.$topicRank] ?? null;
                }
            }
            $processed++;

            $slug = str()->slug($name);
            $canonicalConcept = trim((string) ($this->pickCell($row, $headerMap, ['canonical_concept', 'canonical', 'external_id'], 'C') ?? ''));
            $existing = DB::table('concepts')->where('slug', $slug)->whereNull('deleted_at')->first();
            if ($existing) {
                DB::table('concepts')->where('id', $existing->id)->update(array_filter([
                    'name' => $name,
                    'canonical_concept' => $canonicalConcept !== '' ? $canonicalConcept : null,
                    'updated_at' => now(),
                ], fn ($v) => $v !== null));
                $conceptId = (int) $existing->id;
                $updated++;
            } else {
                $conceptId = (int) DB::table('concepts')->insertGetId(array_filter([
                    'name' => $name,
                    'slug' => $slug,
                    'canonical_concept' => $canonicalConcept !== '' ? $canonicalConcept : null,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ], fn ($v) => $v !== null));

                $created++;
            }

            if ($topicId) {
                $importedConceptIdsByTopic[$topicId][] = $conceptId;
                $conceptOrderByTopic[$topicId] = ($conceptOrderByTopic[$topicId] ?? 0) + 1;
                $conceptOrder = $conceptOrderByTopic[$topicId];

                $pivotExists = DB::table('topic_concept')
                    ->where('topic_id', $topicId)
                    ->where('concept_id', $conceptId)
                    ->exists();

                if (! $pivotExists) {
                    DB::table('topic_concept')->insert([
                        'topic_id' => $topicId,
                        'concept_id' => $conceptId,
                        'order' => $conceptOrder,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } else {
                    DB::table('topic_concept')
                        ->where('topic_id', $topicId)
                        ->where('concept_id', $conceptId)
                        ->update(['order' => $conceptOrder, 'updated_at' => now()]);
                }
            } else {
                $unmatched++;
                $unmatchedDetails[] = "Row {$index}: concept \"{$name}\" — topic reference \"{$topicNumber}\" not found; concept saved but not linked to any topic.";
            }

            $progress(['section' => 'Concepts', 'section_step' => 5, 'section_total_steps' => 6, 'message' => "Concepts (Row {$processed}): Synced concept '{$name}'", 'processed' => 1]);
        }

        foreach ($importedConceptIdsByTopic as $tId => $cIds) {
            DB::table('topic_concept')
                ->where('topic_id', $tId)
                ->whereNotIn('concept_id', array_unique($cIds))
                ->delete();
        }

        return ['created' => $created, 'updated' => $updated, 'processed' => $processed, 'unmatched' => $unmatched, 'unmatchedDetails' => $unmatchedDetails];
    }

    /**
     * @param  array<int,array<string,mixed>>  $rows
     * @param  callable(array<string,mixed>):void  $progress
     * @return array{created:int,updated:int,processed:int}
     */
    private function importSupportingTasksSheet(Course $course, array $rows, callable $progress): array
    {
        $created = $updated = $processed = 0;
        $headerMap = $this->headerMap($rows);

        foreach ($rows as $index => $row) {
            if ($this->isHeaderRow($row)) {
                continue;
            }

            $number = trim((string) ($this->pickCell($row, $headerMap, ['number', 'task_number', 'code', 'id'], 'A') ?? ''));
            $description = trim((string) ($this->pickCell($row, $headerMap, ['description', 'task_statement', 'statement', 'name'], 'B') ?? ''));

            if ($number === '' && $description === '') {
                continue;
            }
            if ($number === '') {
                $number = (string) ($index);
            }

            $processed++;

            $existing = DB::table('supporting_tasks')
                ->where('course_id', $course->id)
                ->where('number', $number)
                ->whereNull('deleted_at')
                ->first();

            if ($existing) {
                DB::table('supporting_tasks')->where('id', $existing->id)->update([
                    'description' => $description !== '' ? $description : $existing->description,
                    'is_active' => true,
                    'updated_at' => now(),
                ]);
                $updated++;
            } else {
                DB::table('supporting_tasks')->insert([
                    'course_id' => $course->id,
                    'number' => $number,
                    'description' => $description !== '' ? $description : null,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                    'deleted_at' => null,
                ]);
                $created++;
            }

            $progress(['section' => 'Supporting Tasks', 'section_step' => 6, 'section_total_steps' => 6, 'message' => "Supporting Tasks (Row {$processed}): Synced task '{$number}'", 'processed' => 1]);
        }

        return ['created' => $created, 'updated' => $updated, 'processed' => $processed];
    }

    /**
     * @param  array<int,int>  $importedDomainIds
     * @param  array<int,array<int,string>>  $objectiveCodeMap
     * @param  array<int,array<int,string>>  $lessonCodeMap
     * @param  array<int,array<int,int>>  $topicIdMap
     * @param  array{objectives:bool,lessons:bool,topics:bool}  $availableSheets
     * @return array{domains:int,objectives:int,lessons:int,topics:int}
     */
    private function deleteMissingCurriculumRecords(Course $course, array $importedDomainIds, array $objectiveCodeMap, array $lessonCodeMap, array $topicIdMap, array $availableSheets): array
    {
        $deletedObjectives = $deletedLessons = $deletedTopics = 0;
        if ($availableSheets['objectives']) {
            foreach ($importedDomainIds as $domainId) {
                $codes = array_values(array_unique($objectiveCodeMap[$domainId] ?? []));
                if (empty($codes)) {
                    $deletedObjectives += DB::table('objectives')->where('domain_id', $domainId)->delete();
                } else {
                    $deletedObjectives += DB::table('objectives')->where('domain_id', $domainId)->whereNotIn('code', $codes)->delete();
                }
            }
        }
        if ($availableSheets['lessons']) {
            $courseLessonCodes = array_values(array_unique(array_merge(...array_values($lessonCodeMap ?: [[]]))));
            $lessonDeleteQuery = DB::table('lessons')->where('course_id', $course->id);
            if (! empty($courseLessonCodes)) {
                $lessonDeleteQuery->whereNotIn('code', $courseLessonCodes);
            }
            $deletedLessons += $lessonDeleteQuery->delete();

            if ($availableSheets['topics']) {
                $lessons = DB::table('lessons')->select('id')->where('course_id', $course->id)->get();
                foreach ($lessons as $lesson) {
                    $topicIds = array_values(array_unique($topicIdMap[(int) $lesson->id] ?? []));
                    $topicPivotDeleteQuery = DB::table('lesson_topic')->where('lesson_id', $lesson->id);
                    if (! empty($topicIds)) {
                        $topicPivotDeleteQuery->whereNotIn('topic_id', $topicIds);
                    }
                    $deletedTopics += $topicPivotDeleteQuery->delete();
                }
            }

            foreach ($importedDomainIds as $domainId) {
                $deletedTopics += DB::table('topics')
                    ->join('objectives', 'objectives.id', '=', 'topics.objective_id')
                    ->where('objectives.domain_id', $domainId)
                    ->whereNotExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('lesson_topic')
                            ->whereColumn('lesson_topic.topic_id', 'topics.id');
                    })
                    ->delete();
            }
        }
        $deletedDomains = 0;
        if (! empty($availableSheets['domains'])) {
            $domainDeleteQuery = DB::table('domains')
                ->where('course_id', $course->id)
                ->whereNull('deleted_at');
            if (! empty($importedDomainIds)) {
                $domainDeleteQuery->whereNotIn('id', $importedDomainIds);
            }
            $deletedDomains = $domainDeleteQuery->update(['deleted_at' => now()]);
        }

        return ['domains' => $deletedDomains, 'objectives' => $deletedObjectives, 'lessons' => $deletedLessons, 'topics' => $deletedTopics];
    }

    /**
     * @param  array<int,array<string,mixed>>  $rows
     * @return array<string,string>
     */
    private function headerMap(array $rows): array
    {
        $headerTokens = [
            'domain', 'domain_id', 'domain_ref', 'domain_number',
            'number', 'name', 'code', 'slug', 'description',
            'lesson_id', 'lesson_number', 'objective_id', 'objective_number',
            'objective_code', 'exam_ref', 'weight_percentage', 'weight_percent', 'weightage', 'weight',
            'topic_number', 'topic_code', 'concept_number', 'concept_code',
        ];

        $bestHeaderRow = null;
        $bestScore = 0;
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }
            $score = 0;
            foreach ($row as $value) {
                if (! is_scalar($value)) {
                    continue;
                }
                $normalized = $this->normalizeHeader((string) $value);
                if ($normalized !== '' && in_array($normalized, $headerTokens, true)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $bestHeaderRow = $row;
            }
        }

        if (! is_array($bestHeaderRow)) {
            return [];
        }
        $map = [];
        foreach ($bestHeaderRow as $col => $value) {
            if (! is_string($col) || ! is_scalar($value)) {
                continue;
            }
            $normalized = $this->normalizeHeader((string) $value);
            if ($normalized !== '') {
                $map[$normalized] = $col;
            }
        }

        return $map;
    }

    private function normalizeHeader(string $value): string
    {
        return trim((string) preg_replace('/[^a-z0-9]+/', '_', strtolower($value)), '_');
    }

    private function extractOrder(mixed $orderValue, int $fallbackOrder): int
    {
        if ($orderValue === null || trim((string) $orderValue) === '') {
            return $fallbackOrder;
        }
        $val = trim((string) $orderValue);
        if (ctype_digit($val)) {
            return (int) $val;
        }
        if (preg_match('/\.(\d+)$/', $val, $m) === 1) {
            return (int) $m[1];
        }
        if (is_numeric($val)) {
            return (int) $val;
        }

        return $fallbackOrder;
    }

    /**
     * @param  array<string,mixed>  $row
     * @param  array<string,string>  $headerMap
     * @param  array<int,string>  $keys
     */
    private function pickCell(array $row, array $headerMap, array $keys, string $fallbackCol): mixed
    {
        foreach ($keys as $key) {
            if (isset($headerMap[$key]) && array_key_exists($headerMap[$key], $row)) {
                return $row[$headerMap[$key]];
            }
        }

        return $row[$fallbackCol] ?? null;
    }

    /** @param array<string,mixed> $row */
    private function isHeaderRow(array $row): bool
    {
        $values = [];
        foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $col) {
            $raw = trim((string) ($row[$col] ?? ''));
            if ($raw !== '') {
                $values[] = $this->normalizeHeader($raw);
            }
        }

        if (empty($values)) {
            return false;
        }

        $headerTokens = [
            'domain', 'domain_id', 'domain_ref', 'domain_number',
            'number', 'name', 'code', 'slug', 'description',
            'lesson_id', 'lesson_number', 'objective_id', 'objective_number',
            'objective_code', 'exam_ref',
            'topic_number', 'topic_code', 'concept_number', 'concept_code',
        ];

        $matches = array_intersect($values, $headerTokens);

        return count($matches) >= 2;
    }

    /** @param array{byNumber: array<int,int>, byName: array<string,int>} $domainMaps */
    private function resolveDomainId(string $domainRef, array $domainMaps): ?int
    {
        $domainNumber = (int) preg_replace('/\D+/', '', $domainRef);
        if ($domainNumber > 0 && isset($domainMaps['byNumber'][$domainNumber])) {
            return $domainMaps['byNumber'][$domainNumber];
        }
        $byName = mb_strtolower(trim($domainRef));

        return $domainMaps['byName'][$byName] ?? null;
    }

    /** @param array{byNumber: array<int,int>, byName: array<string,int>} $domainMaps */
    private function resolveCourseIdFromDomainMaps(array $domainMaps): ?int
    {
        $firstDomainId = array_values($domainMaps['byNumber'])[0] ?? null;
        if (! $firstDomainId) {
            return null;
        }

        $courseId = DB::table('domains')->where('id', $firstDomainId)->value('course_id');

        return $courseId ? (int) $courseId : null;
    }

    private function parseWeightPercentage(mixed $rawValue): int
    {
        if ($rawValue === null) {
            return 0;
        }

        $value = trim((string) $rawValue);
        if ($value === '') {
            return 0;
        }

        $hadPercentSign = str_contains($value, '%');
        $numeric = (float) preg_replace('/[^0-9.\-]+/', '', $value);

        if (! $hadPercentSign && $numeric > 0 && $numeric <= 1) {
            $numeric *= 100;
        }

        return max(0, min(100, (int) round($numeric)));
    }
}
