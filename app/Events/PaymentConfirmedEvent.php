<?php

namespace App\Events;

use App\Models\Order;

class PaymentConfirmedEvent
{
    public function __construct(public readonly Order $order) {}
}
