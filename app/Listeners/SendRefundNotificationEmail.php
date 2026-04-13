<?php

namespace App\Listeners;

use App\Events\RefundProcessedEvent;

class SendRefundNotificationEmail
{
    public function handle(RefundProcessedEvent $event): void
    {
        // Placeholder for refund confirmation mail dispatch.
    }
}
