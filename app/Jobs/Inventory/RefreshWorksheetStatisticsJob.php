<?php

namespace App\Jobs\Inventory;

use App\Enums\ScanStatus;
use App\Models\CourseScan;
use App\Models\Worksheet;
use App\Services\Inventory\WorksheetStatisticsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class RefreshWorksheetStatisticsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public int $timeout = 300;

    public function __construct(
        public readonly Worksheet $worksheet,
        private readonly CourseScan $scan,
    ) {}

    public function handle(WorksheetStatisticsService $statistics): void
    {
        $this->scan->status = ScanStatus::Running;
        $this->scan->stage = 'computing_statistics';
        $this->scan->message = 'Computing statistics...';
        $this->scan->started_at = now();
        $this->scan->progress = 0;
        $this->scan->save();

        try {
            $result = $statistics->compute($this->worksheet);
            $this->scan->status = ScanStatus::Completed;
            $this->scan->stats = ['rows' => $result->rows, 'importable' => $result->importable];
            $this->scan->progress = 100;
            $this->scan->finished_at = now();
            $this->scan->save();
        } catch (Throwable $e) {
            $this->scan->status = ScanStatus::Failed;
            $this->scan->error = $e->getMessage();
            $this->scan->finished_at = now();
            $this->scan->save();

            throw $e;
        }
    }
}
