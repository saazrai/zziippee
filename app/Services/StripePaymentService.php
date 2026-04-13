<?php

namespace App\Services;

use App\Models\Order;
use Stripe\PaymentIntent;
use Stripe\Stripe;

class StripePaymentService
{
    /**
     * Create a payment intent for the given order
     */
    public function createPaymentIntent(Order $order, string $currency): array
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $intent = PaymentIntent::create([
            'amount' => $order->total_amount * 100, // convert to cents
            'currency' => strtolower($currency),
            'payment_method_types' => ['card'],
            'metadata' => ['order_id' => $order->id],
            'automatic_payment_methods' => ['enabled' => true],
        ]);

        return [
            'client_secret' => $intent->client_secret,
            'payment_intent_id' => $intent->id,
        ];
    }

    /**
     * Confirm a payment intent
     */
    public function confirmPayment(string $paymentIntentId): array
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $intent = PaymentIntent::retrieve($paymentIntentId);

        return [
            'status' => $intent->status,
            'amount' => $intent->amount,
        ];
    }
}
