<?php

namespace App\Listeners;

use App\Events\RefundProcessedEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendRefundNotificationEmail implements ShouldQueue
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
    public function handle(RefundProcessedEvent $event): void
    {
        $order = $event->order;
        $user = $order->user;
        $amount = $event->amount ?? $order->total_amount;
        $currency = $order->currency_code;

        // Send refund confirmation email
        Mail::raw("Hello {$user->name},\n\nYour refund has been processed successfully.\n\nRefund amount: {$currency} ".number_format($amount, 2)."\nOrder number: {$order->order_number}\nProcessed at: ".now()->format('M d, Y g:i A')."\n\nPlease allow 5-7 business days for the refund to appear in your account.\n\nThank you for your patience!",
            function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Refund Confirmation - '.config('app.name'));
            }
        );
    }
}
