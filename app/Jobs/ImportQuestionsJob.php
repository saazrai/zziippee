<?php

namespace App\Jobs;

use App\Events\ImportProgress;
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

    public function __construct(
        protected string $importId
    ) {}

    public function handle(): void
    {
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

        $this->broadcastRunUpdate($run, 'processing', 'Import started.');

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
            $this->broadcastRunUpdate($run, $finalStatus, $run->message ?? 'Import completed.');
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
     * Broadcast an event, silently ignoring failures.
     */
    protected function broadcastEvent($event): void
    {
        try {
            broadcast($event);
        } catch (Throwable $e) {
            Log::warning('Broadcast failed (import will continue)', [
                'event' => get_class($event),
                'error' => $e->getMessage(),
            ]);
        }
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

        $run->update([
            'total_rows' => $normalizedTotalRows,
            'processed_rows' => $processedRows,
            'created_count' => $snapshot['created_count'],
            'updated_count' => $snapshot['updated_count'],
            'skipped_count' => $snapshot['skipped_count'],
            'error_count' => $snapshot['error_count'],
            'progress' => $progress,
            'message' => $snapshot['message'] ?? 'Processing import rows.',
        ]);

        $run->refresh();
        $this->broadcastRunUpdate($run, 'processing', $run->message ?? 'Processing import rows.');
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
        $this->broadcastRunUpdate($run, 'failed', $run->message ?? 'Import failed.');
    }

    private function broadcastRunUpdate(QuestionImportRun $run, string $status, string $message): void
    {
        $normalizedProgress = $this->normalizeProgress((int) $run->progress);

        $this->broadcastEvent(new ImportProgress(
            $run->user_id,
            $run->id,
            $status,
            $normalizedProgress,
            $message,
            [
                'created' => $run->created_count,
                'updated' => $run->updated_count,
                'skipped' => $run->skipped_count,
                'processed' => $run->processed_rows,
                'total' => $run->total_rows,
                'errors' => $run->error_count,
                'errorMessages' => $run->errors()->orderBy('id')->limit(25)->pluck('message')->all(),
            ]
        ));
    }

    private function normalizeProgress(int $progress): int
    {
        return max(0, min(100, $progress));
    }
}
