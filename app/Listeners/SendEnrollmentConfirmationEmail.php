<?php

namespace App\Listeners;

use App\Events\EnrollmentCreatedEvent;
use App\Mail\EnrollmentConfirmation;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendEnrollmentConfirmationEmail implements ShouldQueue
{
    /**
     * Number of times to retry on failure.
     */
    public int $tries = 3;

    /**
     * Number of seconds to wait before retrying.
     */
    public int $backoff = 30;

    /**
     * Handle the event.
     */
    public function handle(EnrollmentCreatedEvent $event): void
    {
        $enrollment = $event->enrollment;
        $user = $enrollment->user;
        $course = $enrollment->course;

        // Send enrollment confirmation email
        Mail::to($user->email)->send(new EnrollmentConfirmation($enrollment, $course, $user));
    }
}
