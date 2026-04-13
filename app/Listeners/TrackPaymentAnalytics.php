<?php

namespace App\Listeners;

use App\Events\PaymentConfirmedEvent;

class TrackPaymentAnalytics
{
    public function handle(PaymentConfirmedEvent $event): void
    {
        // Placeholder for analytics integration (PostHog/Mixpanel/etc).
    }
}
