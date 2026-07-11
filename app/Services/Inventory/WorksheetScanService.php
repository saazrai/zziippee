<?php

namespace App\Services\Inventory;

use App\Enums\OntologyKind;
use App\Enums\WorksheetType;
use App\Models\InventoryCourse;
use App\Models\Worksheet;
use App\Services\GoogleSheetsService;

class WorksheetScanService
{
    /** @var array<string, OntologyKind> */
    private array $ontologyNameMap = [];

    public function __construct(
        private readonly GoogleSheetsService $googleSheets,
    ) {
        // Build case-insensitive map of ontology sheet names → enum values
        // Normalize: replace underscores with spaces, lowercase both config keys and comparison values
        foreach (config('inventory.ontology_names', []) as $name) {
            $normalized = strtolower(str_replace('_', ' ', $name));
            $this->ontologyNameMap[$normalized] = OntologyKind::from($name);
        }
    }

    /**
     * Scan a course's spreadsheet: classify worksheets and upsert them.
     *
     * @return array{worksheets: int, questionCount: int}
     */
    public function scan(InventoryCourse $course): array
    {
        $metadata = $this->googleSheets->getWorksheetMetadata($course->spreadsheet_id);

        $questionCount = 0;

        foreach ($metadata as $sheet) {
            $type = $this->classifySheet($course, $sheet);
            $ontologyKind = null;

            if ($type === WorksheetType::Ontology) {
                $ontologyKind = $this->resolveOntologyKind($sheet['title']);
            }

            $worksheet = Worksheet::where('inventory_course_id', $course->id)
                ->where('title', $sheet['title'])
                ->first();

            if ($worksheet === null) {
                $worksheet = new Worksheet;
                $worksheet->inventory_course_id = $course->id;
                $worksheet->title = $sheet['title'];
            }

            $worksheet->gid = $sheet['gid'] ?? null;
            $worksheet->type = $type;
            $worksheet->ontology_kind = $ontologyKind;
            $worksheet->row_count = (int) ($sheet['rowCount'] ?? 0);
            $worksheet->last_scanned_at = now();
            $worksheet->save();

            if ($type === WorksheetType::Question) {
                $questionCount++;
            }
        }

        // Stamp the worksheet-scan timestamp only. Course-level status/lifecycle is
        // owned by RefreshCourseJob, which orchestrates this Level 2 scan plus the
        // Level 3 statistics scan and reflects both in a single status transition.
        $course->last_worksheet_scan_at = now();
        $course->save();

        return [
            'worksheets' => count($metadata),
            'questionCount' => $questionCount,
        ];
    }

    /**
     * Classify a single worksheet based on its title and header content.
     *
     * @param  array{title: string, gid?: string, rowCount?: int}  $sheet
     */
    private function classifySheet(InventoryCourse $course, array $sheet): WorksheetType
    {
        $title = $sheet['title'] ?? '';

        // Check 1: Does the title match an ontology name (case-insensitive, underscores normalized)?
        $normalizedTitle = strtolower(str_replace('_', ' ', $title));
        if (array_key_exists($normalizedTitle, $this->ontologyNameMap)) {
            return WorksheetType::Ontology;
        }

        // Check 2: Does the header row contain ALL question markers?
        $markers = config('inventory.question_markers', []);

        if (! empty($markers)) {
            $headerRow = $this->readHeaderRow($course, $title);

            if ($headerRow !== null && $this->headerContainsAllMarkers($headerRow, $markers)) {
                return WorksheetType::Question;
            }
        }

        // Default: ignored
        return WorksheetType::Ignored;
    }

    /**
     * Read the header row (first row) of a worksheet.
     *
     * @return array<int, string>|null
     */
    private function readHeaderRow(InventoryCourse $course, string $tabName): ?array
    {
        try {
            $allRows = $this->googleSheets->readTab($course->spreadsheet_id, $tabName);

            if (empty($allRows) || ! is_array($allRows[0])) {
                return null;
            }

            // Return first row as string values
            return array_map('strval', $allRows[0]);
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Check if a header row contains all configured question markers.
     *
     * @param  array<int, string>  $headerRow
     * @param  array<int, string>  $markers
     */
    private function headerContainsAllMarkers(array $headerRow, array $markers): bool
    {
        foreach ($markers as $marker) {
            if (! in_array(strtolower($marker), array_map('strtolower', $headerRow), true)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Resolve the OntologyKind enum value for a given sheet title.
     */
    private function resolveOntologyKind(string $title): OntologyKind
    {
        return $this->ontologyNameMap[strtolower(str_replace('_', ' ', $title))] ?? OntologyKind::Domains; // fallback
    }
}
