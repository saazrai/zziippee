<?php

namespace App\Listeners;

use App\Events\RefundProcessedEvent;
use App\Services\EnrollmentService;
use Illuminate\Contracts\Queue\ShouldQueue;

class RevokeEnrollmentsOnRefund implements ShouldQueue
{
    public function __construct(private readonly EnrollmentService $enrollmentService) {}

    /**
     * Number of times to retry on failure.
     */
    public int $tries = 3;

    /**
     * Number of seconds to wait before retrying.
     */
    public int $backoff = 60;

    public function handle(RefundProcessedEvent $event): void
    {
        $this->enrollmentService->revokeEnrollmentsForOrder($event->order);
    }
}
