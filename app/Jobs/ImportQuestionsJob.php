<?php

namespace App\Jobs;

use App\Imports\QuestionsImport;
use App\Models\QuestionImportError;
use App\Models\QuestionImportRun;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

class ImportQuestionsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public int $timeout = 1800;

    public int $backoff = 0;

    private float $startTime = 0.0;

    public function __construct(
        protected string $importId
    ) {}

    public function handle(): void
    {
        $this->startTime = microtime(true);

        // Spreadsheet parsing can be memory-heavy for wide/irregular XLSX sheets.
        // Raise process memory limit for this job to avoid fatal OOM in PhpSpreadsheet.
        if (function_exists('ini_set')) {
            @ini_set('memory_limit', '512M');
        }

        $run = QuestionImportRun::findOrFail($this->importId);
        $run->update([
            'status' => 'processing',
            'message' => 'Import started.',
            'started_at' => now(),
        ]);

        $this->logRunUpdate('processing', 'Import started.', ['import_id' => $run->id]);

        try {
            $import = new QuestionsImport(
                function (array $snapshot): void {
                    $this->persistProgress($snapshot);
                }
            );

            Excel::import($import, Storage::path($run->stored_path));

            $run->refresh();
            $finalStatus = $run->error_count > 0 ? 'completed_with_errors' : 'completed';
            $run->update([
                'status' => $finalStatus,
                'progress' => 100,
                'message' => $import->finalMessage(),
                'completed_at' => now(),
            ]);

            $run->refresh();
            $this->logRunUpdate($finalStatus, $run->message ?? 'Import completed.', ['import_id' => $run->id]);
            Storage::delete($run->stored_path);
        } catch (Throwable $exception) {
            $this->markRunFailed($run, $exception);
            Storage::delete($run->stored_path);

            Log::error('Questions import job failed', [
                'import_id' => $run->id,
                'error' => $exception->getMessage(),
            ]);
        }
    }

    /**
     * Log a progress update (broadcasting is disabled).
     */
    protected function logRunUpdate(string $status, string $message, array $context = []): void
    {
        Log::info('Import progress: '.$status, array_merge([
            'import_id' => $context['import_id'] ?? null,
            'progress' => $context['progress'] ?? null,
        ], $context));
    }

    public function failed(Throwable $exception): void
    {
        $run = QuestionImportRun::find($this->importId);
        if ($run && $run->status !== 'failed') {
            $this->markRunFailed($run, $exception);
        }
    }

    private function persistProgress(array $snapshot): void
    {
        $run = QuestionImportRun::find($this->importId);
        if (! $run) {
            return;
        }

        if (! empty($snapshot['errors'])) {
            foreach ($snapshot['errors'] as $error) {
                QuestionImportError::create([
                    'import_run_id' => $run->id,
                    'row_number' => $error['row_number'] ?? null,
                    'message' => $error['message'],
                ]);
            }
        }

        $processedRows = (int) ($snapshot['processed_rows'] ?? 0);
        $normalizedTotalRows = max(1, (int) max($run->total_rows, $processedRows));
        $progress = (int) min(99, floor(($processedRows / $normalizedTotalRows) * 100));

        $elapsedSeconds = max(0.1, microtime(true) - ($this->startTime ?: microtime(true)));
        $rowsPerSecond = $processedRows / $elapsedSeconds;
        $remainingRows = max(0, $normalizedTotalRows - $processedRows);
        $etaSeconds = (int) round($remainingRows / max(0.1, $rowsPerSecond));
        $etaText = $this->formatEta($etaSeconds);

        $msg = sprintf(
            'Importing MCQs: %d / %d questions synced (%d%%) — ETA: %s — Created: %d, Updated: %d, Skipped: %d, Not ready: %d, Errors: %d',
            $processedRows,
            $normalizedTotalRows,
            $progress,
            $etaText,
            $snapshot['created_count'] ?? 0,
            $snapshot['updated_count'] ?? 0,
            $snapshot['skipped_count'] ?? 0,
            $snapshot['not_ready_count'] ?? 0,
            $snapshot['error_count'] ?? 0
        );

        $run->update([
            'total_rows' => $normalizedTotalRows,
            'processed_rows' => $processedRows,
            'created_count' => $snapshot['created_count'],
            'updated_count' => $snapshot['updated_count'],
            'skipped_count' => $snapshot['skipped_count'],
            'not_ready_count' => $snapshot['not_ready_count'] ?? 0,
            'error_count' => $snapshot['error_count'],
            'progress' => $progress,
            'message' => $msg,
        ]);

        $run->refresh();
        $this->logRunUpdate('processing', $run->message ?? 'Processing import rows.', ['import_id' => $run->id]);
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

    private function markRunFailed(QuestionImportRun $run, Throwable $exception): void
    {
        QuestionImportError::create([
            'import_run_id' => $run->id,
            'row_number' => null,
            'message' => $exception->getMessage(),
        ]);

        $run->update([
            'status' => 'failed',
            'message' => 'Import failed: '.$exception->getMessage(),
            'completed_at' => now(),
        ]);

        $run->refresh();
        $this->logRunUpdate('failed', $run->message ?? 'Import failed.', ['import_id' => $run->id]);
    }

    private function normalizeProgress(int $progress): int
    {
        return max(0, min(100, $progress));
    }
}
