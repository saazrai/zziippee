<?php

namespace App\Jobs\Inventory;

use App\Models\Worksheet;
use App\Services\Inventory\WorksheetStatisticsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class RefreshWorksheetStatisticsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public int $timeout = 300;

    public function __construct(
        private readonly Worksheet $worksheet,
    ) {}

    public function handle(WorksheetStatisticsService $statistics): void
    {
        // Level 3: Recompute statistics for a single worksheet (proportional rescan)
        $statistics->compute($this->worksheet);
    }
}
