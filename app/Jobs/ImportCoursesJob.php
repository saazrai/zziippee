<?php

namespace App\Jobs;

use App\Models\CourseImportError;
use App\Models\CourseImportRun;
use App\Services\CourseImportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ImportCoursesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public int $timeout = 300;

    public function __construct(protected string $importId) {}

    public function handle(CourseImportService $service): void
    {
        $run = CourseImportRun::findOrFail($this->importId);
        $run->update([
            'status' => 'processing',
            'message' => 'Course import started.',
            'started_at' => now(),
        ]);

        try {
            $summary = $service->import(
                Storage::path($run->stored_path),
                function (array $snapshot) use ($run): void {
                    $processed = (int) ($snapshot['processed'] ?? 0);
                    $total = max(1, (int) $run->total_rows);
                    $progress = (int) min(99, floor(($processed / $total) * 100));
                    $run->update([
                        'processed_rows' => $processed,
                        'progress' => $progress,
                        'message' => $snapshot['message'] ?? 'Processing...',
                    ]);
                }
            );

            foreach ($summary['errors'] as $error) {
                CourseImportError::create([
                    'import_run_id' => $run->id,
                    'row_number' => $error['row_number'] ?? null,
                    'message' => $error['message'],
                ]);
            }

            $parts = [];
            $examCreated = $summary['exam_settings_created'] ?? 0;
            $examUpdated = $summary['exam_settings_updated'] ?? 0;
            if ($examCreated + $examUpdated > 0) {
                $parts[] = "Exam settings: {$examCreated} created, {$examUpdated} updated.";
            }
            $typesSynced = $summary['types_synced'] ?? 0;
            if ($typesSynced > 0) {
                $parts[] = "Product types: {$typesSynced} synced.";
            }
            $suffix = $parts ? ' '.implode(' ', $parts) : '';

            $run->update([
                'status' => 'completed',
                'progress' => 100,
                'processed_rows' => $summary['total'],
                'created_count' => $summary['created'],
                'updated_count' => $summary['updated'],
                'error_count' => count($summary['errors']),
                'message' => "Course import completed.{$suffix}",
                'completed_at' => now(),
            ]);
        } catch (Throwable $e) {
            CourseImportError::create([
                'import_run_id' => $run->id,
                'row_number' => null,
                'message' => $e->getMessage(),
            ]);
            $run->update([
                'status' => 'failed',
                'error_count' => $run->error_count + 1,
                'message' => 'Course import failed: '.$e->getMessage(),
                'completed_at' => now(),
            ]);
        } finally {
            Storage::delete($run->stored_path);
        }
    }
}
