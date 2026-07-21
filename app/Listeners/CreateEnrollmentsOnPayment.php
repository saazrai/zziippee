<?php

namespace App\Listeners;

use App\Events\PaymentConfirmedEvent;
use App\Services\EnrollmentService;
use Illuminate\Contracts\Queue\ShouldQueue;

class CreateEnrollmentsOnPayment implements ShouldQueue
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

    public function handle(PaymentConfirmedEvent $event): void
    {
        $this->enrollmentService->enrollUserFromOrder($event->order);
    }
}
