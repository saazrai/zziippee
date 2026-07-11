<?php

namespace App\Jobs;

use App\Models\CurriculumImportError;
use App\Models\CurriculumImportRun;
use App\Services\CurriculumImportService;
use App\Services\GoogleSheetsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Throwable;

class ImportCurriculumJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public int $timeout = 1800;

    private float $startTime = 0.0;

    public function __construct(protected string $importId) {}

    public function getImportId(): string
    {
        return $this->importId;
    }

    public function handle(CurriculumImportService $service): void
    {
        if (function_exists('ini_set')) {
            @ini_set('memory_limit', '512M');
        }

        $this->startTime = microtime(true);
        $run = CurriculumImportRun::findOrFail($this->importId);
        $run->update([
            'status' => 'processing',
            'message' => 'Curriculum import started.',
            'started_at' => now(),
        ]);

        try {
            if (str_starts_with($run->stored_path, 'google-sheets:')) {
                $parts = explode(':', $run->stored_path);
                $spreadsheetId = $parts[1] ?? '';
                $tabNames = isset($parts[2]) ? explode(',', $parts[2]) : ['Domains', 'Objectives', 'Lessons', 'Topics', 'Concepts', 'Supporting Tasks', 'Supporting Task', 'Tasks'];

                $googleSheets = app(GoogleSheetsService::class);
                $spreadsheet = new Spreadsheet;
                $firstSheet = true;
                $totalRows = 0;

                foreach ($tabNames as $idx => $tabName) {
                    $run->update([
                        'progress' => (int) min(15, 2 + floor(($idx / max(1, count($tabNames))) * 13)),
                        'message' => sprintf('Downloading sheet "%s" (%d/%d) from Google Sheets...', $tabName, $idx + 1, count($tabNames)),
                    ]);
                    $rows = $googleSheets->readTab($spreadsheetId, $tabName);
                    if (empty($rows)) {
                        continue;
                    }
                    $totalRows += max(0, count($rows) - 1);
                    if ($firstSheet) {
                        $sheet = $spreadsheet->getActiveSheet();
                        $sheet->setTitle($tabName);
                        $firstSheet = false;
                    } else {
                        $sheet = new Worksheet($spreadsheet, $tabName);
                        $spreadsheet->addSheet($sheet);
                    }
                    $this->fillSheetAsStrings($sheet, $rows);
                }

                if ($firstSheet) {
                    throw new \RuntimeException('No data found across selected Google Sheets tabs ('.implode(', ', $tabNames).'). Ensure the sheet tab names match precisely.');
                }

                $run->update([
                    'progress' => 15,
                    'total_rows' => max(1, $totalRows),
                    'message' => 'Generating Excel workbook for database import...',
                ]);

                $storedPath = 'imports/curriculum/'.$run->id.'.xlsx';
                Storage::makeDirectory('imports/curriculum');
                $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
                $writer->save(Storage::path($storedPath));
                $spreadsheet->disconnectWorksheets();

                $run->update([
                    'stored_path' => $storedPath,
                    'total_rows' => max(1, $totalRows),
                    'progress' => 20,
                    'message' => 'Starting curriculum database synchronization...',
                ]);
            }

            $progressProcessed = 0;
            $summary = $service->import(
                Storage::path($run->stored_path),
                $run->course,
                $run->delete_missing,
                function (array $snapshot) use (&$progressProcessed, $run): void {
                    $progressProcessed += (int) ($snapshot['processed'] ?? 0);
                    $total = max(1, (int) $run->total_rows);
                    $progress = (int) min(99, max(20, floor(($progressProcessed / $total) * 80) + 20));
                    $elapsedSeconds = max(0.1, microtime(true) - ($this->startTime ?: microtime(true)));
                    $rowsPerSecond = $progressProcessed / $elapsedSeconds;
                    $remainingRows = max(0, $total - $progressProcessed);
                    $etaSeconds = (int) round($remainingRows / max(0.1, $rowsPerSecond));
                    $etaText = $this->formatEta($etaSeconds);
                    $sectionText = isset($snapshot['section'])
                        ? sprintf('[%s %d/%d] ', $snapshot['section'], $snapshot['section_step'] ?? 1, $snapshot['section_total_steps'] ?? 6)
                        : '';
                    $msg = sprintf(
                        '%s%s (Overall %d%% — ETA: %s)',
                        $sectionText,
                        $snapshot['message'] ?? 'Processing...',
                        $progress,
                        $etaText
                    );
                    $run->update([
                        'processed_rows' => min($progressProcessed, $total),
                        'progress' => $progress,
                        'message' => $msg,
                    ]);
                }
            );

            $created = $summary['domains']['created'] + $summary['objectives']['created'] + $summary['lessons']['created'] + $summary['topics']['created'] + $summary['concepts']['created'];
            $updated = $summary['domains']['updated'] + $summary['objectives']['updated'] + $summary['lessons']['updated'] + $summary['topics']['updated'] + $summary['concepts']['updated'];
            $deleted = $summary['deleted']['domains'] + $summary['deleted']['objectives'] + $summary['deleted']['lessons'] + $summary['deleted']['topics'];
            $unmatchedConcepts = $summary['concepts']['unmatchedDetails'] ?? [];

            foreach ($unmatchedConcepts as $detail) {
                CurriculumImportError::create([
                    'import_run_id' => $run->id,
                    'sheet_name' => 'Concepts',
                    'row_number' => null,
                    'message' => $detail,
                ]);
            }

            $run->update([
                'status' => 'completed',
                'progress' => 100,
                'processed_rows' => $run->total_rows,
                'created_count' => $created,
                'updated_count' => $updated,
                'deleted_count' => $deleted,
                'error_count' => $run->error_count + count($unmatchedConcepts),
                'message' => count($unmatchedConcepts) > 0
                    ? sprintf('Curriculum import completed with %d concept(s) not linked to any topic — see errors.', count($unmatchedConcepts))
                    : 'Curriculum import completed.',
                'completed_at' => now(),
            ]);
        } catch (Throwable $e) {
            CurriculumImportError::create([
                'import_run_id' => $run->id,
                'sheet_name' => null,
                'row_number' => null,
                'message' => $e->getMessage(),
            ]);
            $run->update([
                'status' => 'failed',
                'error_count' => $run->error_count + 1,
                'message' => 'Curriculum import failed: '.$e->getMessage(),
                'completed_at' => now(),
            ]);
        } finally {
            if (! str_starts_with($run->stored_path, 'google-sheets:')) {
                Storage::delete($run->stored_path);
            }
        }
    }

    /** @param array<int, array<int, mixed>> $rows */
    private function fillSheetAsStrings(Worksheet $sheet, array $rows): void
    {
        foreach ($rows as $rowIdx => $rowData) {
            foreach ($rowData as $colIdx => $value) {
                if ($value === null || $value === '') {
                    continue;
                }
                $col = Coordinate::stringFromColumnIndex($colIdx + 1);
                $sheet->setCellValueExplicit($col.($rowIdx + 1), (string) $value, DataType::TYPE_STRING);
            }
        }
    }

    private function formatEta(int $seconds): string
    {
        if ($seconds <= 0) {
            return 'almost done';
        }
        if ($seconds < 60) {
            return "~{$seconds}s";
        }
        $minutes = (int) floor($seconds / 60);
        $secs = $seconds % 60;
        if ($secs > 0) {
            return "~{$minutes}m {$secs}s";
        }

        return "~{$minutes}m";
    }
}
