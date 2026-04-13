<?php

namespace App\Listeners;

use App\Events\EnrollmentCreatedEvent;

class SendEnrollmentConfirmationEmail
{
    public function handle(EnrollmentCreatedEvent $event): void
    {
        // Placeholder for enrollment confirmation mail dispatch.
    }
}
