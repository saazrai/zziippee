<?php

namespace App\Listeners;

use App\Events\EnrollmentCreatedEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendEnrollmentConfirmationEmail implements ShouldQueue
{
    /**
     * Number of times to retry on failure.
      */
    public $tries = 3;

    /**
     * Number of seconds to wait before retrying.
      */
    public $backoff = 30;

    /**
     * Handle the event.
      */
    public function handle(EnrollmentCreatedEvent $event): void
    {
        $enrollment = $event->enrollment;
        $user = $enrollment->user;
        $course = $enrollment->course;

        // Send enrollment confirmation email
        Mail::raw("Hello {$user->name},\n\nYou have been successfully enrolled in {$course->name}.\n\nYour enrollment ID: {$enrollment->id}\nEnrolled at: {$enrollment->purchased_at}\n" .
            ($enrollment->expires_at ? "Expires at: {$enrollment->expires_at}" : 'Access is permanent.') .
            "\n\nThank you for your enrollment!",
            $user->email,
            'Enrollment Confirmation - ' . config('app.name')
        );
    }
}
