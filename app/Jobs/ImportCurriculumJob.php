<?php

namespace App\Jobs;

use App\Models\CurriculumImportError;
use App\Models\CurriculumImportRun;
use App\Services\CurriculumImportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ImportCurriculumJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public int $timeout = 1800;

    public function __construct(protected string $importId) {}

    public function getImportId(): string
    {
        return $this->importId;
    }

    public function handle(CurriculumImportService $service): void
    {
        $run = CurriculumImportRun::findOrFail($this->importId);
        $run->update([
            'status' => 'processing',
            'message' => 'Curriculum import started.',
            'started_at' => now(),
        ]);

        try {
            $progressProcessed = 0;
            $summary = $service->import(
                Storage::path($run->stored_path),
                $run->course,
                $run->delete_missing,
                function (array $snapshot) use (&$progressProcessed, $run): void {
                    $progressProcessed += (int) ($snapshot['processed'] ?? 0);
                    $total = max(1, (int) $run->total_rows);
                    $progress = (int) min(99, floor(($progressProcessed / $total) * 100));
                    $run->update([
                        'processed_rows' => min($progressProcessed, $total),
                        'progress' => $progress,
                        'message' => $snapshot['message'] ?? 'Processing...',
                    ]);
                }
            );

            $created = $summary['domains']['created'] + $summary['objectives']['created'] + $summary['lessons']['created'] + $summary['topics']['created'] + $summary['concepts']['created'];
            $updated = $summary['domains']['updated'] + $summary['objectives']['updated'] + $summary['lessons']['updated'] + $summary['topics']['updated'] + $summary['concepts']['updated'];
            $deleted = $summary['deleted']['domains'] + $summary['deleted']['objectives'] + $summary['deleted']['lessons'] + $summary['deleted']['topics'];

            $run->update([
                'status' => 'completed',
                'progress' => 100,
                'processed_rows' => $run->total_rows,
                'created_count' => $created,
                'updated_count' => $updated,
                'deleted_count' => $deleted,
                'message' => 'Curriculum import completed.',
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
            Storage::delete($run->stored_path);
        }
    }
}
