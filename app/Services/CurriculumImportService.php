<?php

namespace App\Services;

use App\Models\Course;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;

class CurriculumImportService
{
    /**
     * @param  callable(array<string,mixed>):void  $progress
     */
    public function import(string $absolutePath, Course $course, bool $deleteMissing, callable $progress): array
    {
        return DB::transaction(function () use ($absolutePath, $course, $deleteMissing, $progress) {
            $spreadsheet = IOFactory::load($absolutePath);
            $domainsSheet = $spreadsheet->getSheetByName('Domains');
            $objectivesSheet = $spreadsheet->getSheetByName('Objectives');
            $lessonsSheet = $spreadsheet->getSheetByName('Lessons');
            $topicsSheet = $spreadsheet->getSheetByName('Topics');

            if (! $domainsSheet) {
                throw new \RuntimeException('Domains sheet is required.');
            }

            [$domainMaps, $domainStats] = $this->importDomainsSheet($course, $domainsSheet->toArray(null, true, true, true), $progress);
            $availableSheets = [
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
                : ['created' => 0, 'updated' => 0, 'processed' => 0, 'topicCodeMap' => []];

            $deleted = ['domains' => 0, 'objectives' => 0, 'lessons' => 0, 'topics' => 0];
            if ($deleteMissing) {
                $deleted = $this->deleteMissingCurriculumRecords(
                    $course,
                    array_values($domainMaps['byNumber']),
                    $objectiveCodeMap,
                    $lessonCodeMap,
                    $topicStats['topicCodeMap'],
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
                'deleted' => $deleted,
            ];
        });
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

        foreach ($rows as $index => $row) {
            $number = isset($row['A']) ? (int) $row['A'] : 0;
            $name = trim((string) ($row['B'] ?? ''));
            if ($number <= 0 || $name === '') {
                continue;
            }
            $processed++;
            $existing = DB::table('domains')->where('course_id', $course->id)->where('number', $number)->first();
            $payload = ['name' => $name, 'slug' => str()->slug($name), 'updated_at' => now()];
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
                    'weight_percentage' => 0,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $created++;
            }
            $maps['byNumber'][$number] = $domainId;
            $maps['byName'][mb_strtolower($name)] = $domainId;
            $progress(['message' => "Processed Domains row {$index}", 'processed' => 1]);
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

        foreach ($rows as $index => $row) {
            if ($this->isHeaderRow($row)) {
                continue;
            }
            $domainRef = strtoupper(trim((string) ($this->pickCell($row, $headerMap, ['domain_id', 'domain', 'domain_ref'], 'A') ?? '')));
            $code = trim((string) ($this->pickCell($row, $headerMap, ['code', 'objective_code', 'id', 'objective_id'], 'D')));
            if ($code === '') {
                $code = trim((string) ($this->pickCell($row, $headerMap, ['id', 'objective_id', 'code'], 'B')));
            }
            $name = trim((string) ($this->pickCell($row, $headerMap, ['name', 'objective_name', 'title'], 'C')));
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
            $order = $orderByDomain[$domainId];
            $existing = DB::table('objectives')->where('domain_id', $domainId)->where('code', $code)->first();
            if ($existing) {
                DB::table('objectives')->where('id', $existing->id)->update(['name' => $name, 'order' => $order, 'updated_at' => now()]);
                $updated++;
            } else {
                DB::table('objectives')->insert([
                    'domain_id' => $domainId,
                    'code' => $code,
                    'name' => $name,
                    'order' => $order,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $created++;
            }
            $progress(['message' => "Processed Objectives row {$index}", 'processed' => 1]);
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
        $defaultOrderByDomain = [];
        foreach ($rows as $index => $row) {
            if ($this->isHeaderRow($row)) {
                continue;
            }
            $domainRef = strtoupper(trim((string) ($this->pickCell($row, $headerMap, ['domain_id', 'domain', 'domain_ref'], 'A') ?? '')));
            $lessonCode = trim((string) ($this->pickCell($row, $headerMap, ['lesson_code', 'code', 'lesson_id', 'id'], 'D')));
            if ($lessonCode === '') {
                $lessonCode = trim((string) ($this->pickCell($row, $headerMap, ['lesson_id', 'id', 'lesson_code'], 'B')));
            }
            $lessonName = trim((string) ($this->pickCell($row, $headerMap, ['lesson_name', 'name', 'title'], 'C')));
            if ($lessonName === '') {
                $lessonName = $lessonCode;
            }
            if ($domainRef === '' || $lessonCode === '' || $lessonName === '') {
                continue;
            }
            $domainId = $this->resolveDomainId($domainRef, $domainMaps);
            if (! $domainId) {
                continue;
            }
            $processed++;
            $numberValue = $this->pickCell($row, $headerMap, ['lesson_number', 'number', 'order', 'sort_order'], 'E');
            $number = is_numeric($numberValue) ? (int) $numberValue : null;
            $defaultOrderByDomain[$domainId] = ($defaultOrderByDomain[$domainId] ?? 0) + 1;
            $order = $number ?? $defaultOrderByDomain[$domainId];
            $existing = DB::table('lessons')->where('domain_id', $domainId)->where('code', $lessonCode)->first();
            $payload = ['name' => $lessonName, 'slug' => str()->slug($lessonCode), 'number' => $order, 'order' => $order, 'updated_at' => now()];
            if ($existing) {
                DB::table('lessons')->where('id', $existing->id)->update($payload);
                $updated++;
            } else {
                DB::table('lessons')->insert([
                    'domain_id' => $domainId,
                    'code' => $lessonCode,
                    'name' => $lessonName,
                    'slug' => str()->slug($lessonCode),
                    'number' => $order,
                    'order' => $order,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $created++;
            }
            $lessonMap[$domainId] = $lessonMap[$domainId] ?? [];
            $lessonMap[$domainId][] = $lessonCode;
            $progress(['message' => "Processed Lessons row {$index}", 'processed' => 1]);
        }
        return [['created' => $created, 'updated' => $updated, 'processed' => $processed], $lessonMap];
    }

    /**
     * @param  array{byNumber: array<int,int>, byName: array<string,int>}  $domainMaps
     * @param  array<int,array<string,mixed>>  $rows
     * @param  callable(array<string,mixed>):void  $progress
     * @return array{created:int,updated:int,processed:int,topicCodeMap: array<int,array<int,string>>}
     */
    private function importTopicsSheet(array $domainMaps, array $rows, callable $progress): array
    {
        $created = $updated = $processed = 0;
        $topicCodeMap = [];
        $headerMap = $this->headerMap($rows);
        $defaultOrderByLesson = [];
        foreach ($rows as $index => $row) {
            if ($this->isHeaderRow($row)) {
                continue;
            }
            $domainRef = strtoupper(trim((string) ($this->pickCell($row, $headerMap, ['domain_id', 'domain', 'domain_ref'], 'A') ?? '')));
            $lessonCode = trim((string) ($this->pickCell($row, $headerMap, ['lesson_code', 'lesson', 'lesson_id'], 'B')));
            $topicCode = trim((string) ($this->pickCell($row, $headerMap, ['topic_code', 'code', 'topic_id', 'id'], 'E')));
            if ($topicCode === '') {
                $topicCode = trim((string) ($this->pickCell($row, $headerMap, ['topic_id', 'id', 'topic_code'], 'C')));
            }
            $topicName = trim((string) ($this->pickCell($row, $headerMap, ['topic_name', 'name', 'title'], 'D')));
            if ($topicName === '') {
                $topicName = $topicCode;
            }
            if ($domainRef === '' || $lessonCode === '' || $topicCode === '' || $topicName === '') {
                continue;
            }
            $domainId = $this->resolveDomainId($domainRef, $domainMaps);
            if (! $domainId) {
                continue;
            }
            $lesson = DB::table('lessons')->where('domain_id', $domainId)->where('code', $lessonCode)->first();
            if (! $lesson) {
                continue;
            }
            $processed++;
            $orderValue = $this->pickCell($row, $headerMap, ['topic_order', 'order', 'sort_order', 'number'], 'F');
            $defaultOrderByLesson[(int) $lesson->id] = ($defaultOrderByLesson[(int) $lesson->id] ?? 0) + 1;
            $order = is_numeric($orderValue) ? (int) $orderValue : $defaultOrderByLesson[(int) $lesson->id];
            $existing = DB::table('topics')->where('lesson_id', $lesson->id)->where('code', $topicCode)->first();
            $slug = str()->slug($topicCode);
            $payload = [
                'domain_id' => $domainId,
                'lesson_id' => $lesson->id,
                'name' => $topicName,
                'code' => $topicCode,
                'slug' => $slug,
                'order' => $order,
                'updated_at' => now(),
            ];
            if ($existing) {
                DB::table('topics')->where('id', $existing->id)->update($payload);
                $updated++;
            } else {
                DB::table('topics')->insert([...$payload, 'is_active' => true, 'created_at' => now()]);
                $created++;
            }
            $topicCodeMap[(int) $lesson->id] = $topicCodeMap[(int) $lesson->id] ?? [];
            $topicCodeMap[(int) $lesson->id][] = $topicCode;
            $progress(['message' => "Processed Topics row {$index}", 'processed' => 1]);
        }
        return ['created' => $created, 'updated' => $updated, 'processed' => $processed, 'topicCodeMap' => $topicCodeMap];
    }

    /** @param array<int,int> $importedDomainIds @param array<int,array<int,string>> $objectiveCodeMap @param array<int,array<int,string>> $lessonCodeMap @param array<int,array<int,string>> $topicCodeMap @param array{objectives:bool,lessons:bool,topics:bool} $availableSheets */
    private function deleteMissingCurriculumRecords(Course $course, array $importedDomainIds, array $objectiveCodeMap, array $lessonCodeMap, array $topicCodeMap, array $availableSheets): array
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
            foreach ($importedDomainIds as $domainId) {
                $lessonCodes = array_values(array_unique($lessonCodeMap[$domainId] ?? []));
                $lessonDeleteQuery = DB::table('lessons')->where('domain_id', $domainId);
                if (! empty($lessonCodes)) {
                    $lessonDeleteQuery->whereNotIn('code', $lessonCodes);
                }
                $deletedLessons += $lessonDeleteQuery->delete();

                if (! $availableSheets['topics']) {
                    continue;
                }

                $lessons = DB::table('lessons')->select('id')->where('domain_id', $domainId)->get();
                foreach ($lessons as $lesson) {
                    $topicCodes = array_values(array_unique($topicCodeMap[(int) $lesson->id] ?? []));
                    $topicDeleteQuery = DB::table('topics')->where('lesson_id', $lesson->id);
                    if (! empty($topicCodes)) {
                        $topicDeleteQuery->whereNotIn('code', $topicCodes);
                    }
                    $deletedTopics += $topicDeleteQuery->delete();
                }
            }
        }
        $domainDeleteQuery = DB::table('domains')->where('course_id', $course->id);
        if (! empty($importedDomainIds)) {
            $domainDeleteQuery->whereNotIn('id', $importedDomainIds);
        }
        $deletedDomains = $domainDeleteQuery->delete();
        return ['domains' => $deletedDomains, 'objectives' => $deletedObjectives, 'lessons' => $deletedLessons, 'topics' => $deletedTopics];
    }

    /** @param array<int,array<string,mixed>> $rows */
    private function headerMap(array $rows): array
    {
        $first = $rows[array_key_first($rows)] ?? null;
        if (! is_array($first)) {
            return [];
        }
        $map = [];
        foreach ($first as $col => $value) {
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

    /** @param array<string,mixed> $row @param array<string,string> $headerMap @param array<int,string> $keys */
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
        $first = strtolower(trim((string) ($row['A'] ?? '')));
        return in_array($first, ['domain', 'domain_id', 'domain ref', 'domain_ref'], true);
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
}
