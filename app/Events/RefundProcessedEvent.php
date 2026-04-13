<?php

namespace App\Events;

use App\Models\Order;

class RefundProcessedEvent
{
    public function __construct(
        public readonly Order $order,
        public readonly ?float $amount,
    ) {}
}
