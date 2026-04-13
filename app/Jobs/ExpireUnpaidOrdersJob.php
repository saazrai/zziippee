<?php

namespace App\Jobs;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ExpireUnpaidOrdersJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        Order::whereIn('status', [Order::STATUS_PENDING, Order::STATUS_PROCESSING])
            ->where('expires_at', '<=', now())
            ->chunkById(100, function ($orders) {
                foreach ($orders as $order) {
                    $order->update(['status' => Order::STATUS_FAILED]);
                }
            });
    }
}
