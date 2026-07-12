<?php

namespace App\Jobs\Inventory;

use App\Models\CourseScan;
use App\Services\Inventory\DriveDiscoveryService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class RefreshInventoryJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public int $timeout = 600;

    public function __construct(
        private readonly CourseScan $scan,
    ) {}

    /**
     * @return array{vendors: int, courses: int}
     */
    public function handle(DriveDiscoveryService $discovery): array
    {
        return $discovery->run($this->scan);
    }
}
