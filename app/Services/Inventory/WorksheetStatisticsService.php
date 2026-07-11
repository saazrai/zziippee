<?php

namespace App\Services\Inventory;

use App\Models\InventoryCourse;
use App\Models\Worksheet;
use App\Models\WorksheetStatistic;
use App\Services\GoogleSheetsService;

class WorksheetStatisticsService
{
    public function __construct(
        private readonly GoogleSheetsService $googleSheets,
    ) {}

    /**
     * Compute canonical statistics for a single worksheet.
     *
     * Reads raw data rows via Google Sheets API, applies the canonical row lifecycle
     * predicates (needs_mapping → ready/importable → needs_regeneration → needs_validation),
     * and upserts the resulting WorksheetStatistic record.
     */
    public function compute(Worksheet $worksheet): WorksheetStatistic
    {
        $rows = $this->readRawRows($worksheet);

        $stats = $this->computeStats($rows);

        $statistic = WorksheetStatistic::where('worksheet_id', $worksheet->id)->first();

        if ($statistic === null) {
            $statistic = new WorksheetStatistic;
            $statistic->worksheet_id = $worksheet->id;
        }

        $statistic->rows = $stats['rows'];
        $statistic->mapped = $stats['mapped'];
        $statistic->ready = $stats['ready'];
        $statistic->importable = $stats['importable'];
        $statistic->needs_mapping = $stats['needs_mapping'];
        $statistic->needs_validation = $stats['needs_validation'];
        $statistic->needs_regeneration = $stats['needs_regeneration'];
        $statistic->progress = $stats['progress'];
        $statistic->computed_at = now();
        $statistic->save();

        return $statistic;
    }

    /**
     * Compute statistics for all question worksheets in a course.
     */
    public function computeAll(InventoryCourse $course): int
    {
        $questionWorksheets = $course->worksheets()
            ->where('type', 'question')
            ->get();

        foreach ($questionWorksheets as $worksheet) {
            $this->compute($worksheet);
        }

        return $questionWorksheets->count();
    }

    /**
     * Read raw data rows from Google Sheets, resolving the canonical columns by
     * header name (not fixed position), and excluding fully-blank rows.
     *
     * @return array<int, array{production_ready: string, topic_concept_name: string}>
     */
    private function readRawRows(Worksheet $worksheet): array
    {
        // Load course explicitly to avoid lazy-load issues with BaseModel scopes
        $course = InventoryCourse::findOrFail($worksheet->inventory_course_id);
        $spreadsheetId = $course->spreadsheet_id;
        $tabName = $worksheet->title;

        $allRows = $this->googleSheets->readTab($spreadsheetId, $tabName);

        if (empty($allRows)) {
            return [];
        }

        $headerRow = array_shift($allRows);
        $columnIndexes = $this->resolveColumnIndexes($headerRow);

        $dataRows = array_values(array_filter(
            $allRows,
            fn (array $row): bool => ! $this->isFullyBlankRow($row),
        ));

        return array_map(
            fn (array $row): array => [
                'production_ready' => trim((string) ($row[$columnIndexes['production_ready']] ?? '')),
                'topic_concept_name' => trim((string) ($row[$columnIndexes['topic_concept_name']] ?? '')),
            ],
            $dataRows,
        );
    }

    /**
     * Resolve the column index of each canonical field by matching the configured
     * header name against the worksheet's actual header row (case-insensitive).
     * A column that isn't found resolves to a missing index, so its value reads
     * as blank rather than accidentally reading an unrelated column.
     *
     * @param  array<int, mixed>  $headerRow
     * @return array{production_ready: int|null, topic_concept_name: int|null}
     */
    private function resolveColumnIndexes(array $headerRow): array
    {
        $normalizedHeader = array_map(
            fn ($value): string => strtolower(trim((string) $value)),
            $headerRow,
        );

        $columns = config('inventory.columns', []);

        $indexes = [];
        foreach (['production_ready', 'topic_concept_name'] as $key) {
            $headerName = strtolower(trim($columns[$key] ?? $key));
            $index = array_search($headerName, $normalizedHeader, true);
            $indexes[$key] = $index === false ? null : $index;
        }

        return $indexes;
    }

    /**
     * Determine if a row is fully blank (all values null/empty).
     *
     * @param  array<int, mixed>  $row
     */
    private function isFullyBlankRow(array $row): bool
    {
        foreach ($row as $value) {
            if ($value !== null && $value !== '') {
                return false;
            }
        }

        return true;
    }

    /**
     * Compute canonical statistics from raw data rows.
     *
     * Per the design spec, each row is evaluated against the lifecycle predicates
     * in order (first match wins): needs_mapping → ready/importable → needs_regeneration → needs_validation.
     *
     * @param  array<int, array{production_ready: string, topic_concept_name: string}>  $rows
     * @return array<string, int|float>
     */
    private function computeStats(array $rows): array
    {
        $readyValue = config('inventory.ready_value', 'Yes');
        $regeneratePrefix = strtolower(config('inventory.regenerate_prefix', 'No'));

        $counters = [
            'rows' => 0,
            'mapped' => 0,
            'ready' => 0,
            'importable' => 0,
            'needs_mapping' => 0,
            'needs_validation' => 0,
            'needs_regeneration' => 0,
        ];

        foreach ($rows as $row) {
            $counters['rows']++;

            $productionReady = $row['production_ready'];
            $topicConceptName = $row['topic_concept_name'];

            $isMapped = $topicConceptName !== '';

            if (! $isMapped) {
                // First match: needs_mapping (unmapped rows)
                $counters['needs_mapping']++;

                continue;
            }

            // Row is mapped — evaluate production_ready
            if ($productionReady === $readyValue) {
                // Second match: ready (= importable, since mapped + ready)
                $counters['mapped']++;
                $counters['ready']++;
                $counters['importable']++;
            } elseif (str_starts_with(strtolower($productionReady), strtolower($regeneratePrefix))) {
                // Third match: needs_regeneration (mapped + starts with "No" case-insensitive)
                $counters['mapped']++;
                $counters['needs_regeneration']++;
            } else {
                // Fourth match: needs_validation (mapped + neither Yes nor No-prefix)
                $counters['mapped']++;
                $counters['needs_validation']++;
            }
        }

        // Calculate progress: importable / rows * 100, with 0-row guard
        if ($counters['rows'] > 0) {
            $counters['progress'] = round(($counters['importable'] / $counters['rows']) * 100, 2);
        } else {
            $counters['progress'] = 0.00;
        }

        return $counters;
    }
}
