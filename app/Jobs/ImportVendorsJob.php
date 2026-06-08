<?php

namespace App\Jobs;

use App\Models\VendorImportError;
use App\Models\VendorImportRun;
use App\Services\VendorImportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ImportVendorsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public int $timeout = 300;

    public function __construct(protected string $importId) {}

    public function getImportId(): string
    {
        return $this->importId;
    }

    public function handle(VendorImportService $service): void
    {
        $run = VendorImportRun::findOrFail($this->importId);
        $run->update([
            'status' => 'processing',
            'message' => 'Vendor import started.',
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
                VendorImportError::create([
                    'import_run_id' => $run->id,
                    'row_number' => $error['row_number'] ?? null,
                    'message' => $error['message'],
                ]);
            }

            $run->update([
                'status' => 'completed',
                'progress' => 100,
                'processed_rows' => $summary['total'],
                'created_count' => $summary['created'],
                'updated_count' => $summary['updated'],
                'error_count' => count($summary['errors']),
                'message' => 'Vendor import completed.',
                'completed_at' => now(),
            ]);
        } catch (Throwable $e) {
            VendorImportError::create([
                'import_run_id' => $run->id,
                'row_number' => null,
                'message' => $e->getMessage(),
            ]);
            $run->update([
                'status' => 'failed',
                'error_count' => $run->error_count + 1,
                'message' => 'Vendor import failed: '.$e->getMessage(),
                'completed_at' => now(),
            ]);
        } finally {
            Storage::delete($run->stored_path);
        }
    }
}
