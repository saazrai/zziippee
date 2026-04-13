<?php

namespace App\Events;

use App\Models\Enrollment;
use App\Models\Order;

class EnrollmentCreatedEvent
{
    public function __construct(
        public readonly Enrollment $enrollment,
        public readonly Order $order,
    ) {}
}
