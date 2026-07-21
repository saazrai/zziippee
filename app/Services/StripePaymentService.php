<?php

namespace App\Services;

use App\Models\Order;
use Stripe\PaymentIntent;
use Stripe\Stripe;

class StripePaymentService
{
    /**
     * Create a payment intent for the given order
     *
     * @return array{client_secret: string|null, payment_intent_id: string}
     */
    public function createPaymentIntent(Order $order, string $currency): array
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $intent = PaymentIntent::create([
            'amount' => (int) round(((float) $order->total_amount) * 100), // convert to cents
            'currency' => strtolower($currency),
            'payment_method_types' => ['card'],
            'metadata' => ['order_id' => (string) $order->id],
            'automatic_payment_methods' => ['enabled' => true],
        ]);

        return [
            'client_secret' => $intent->client_secret,
            'payment_intent_id' => $intent->id,
        ];
    }

    /**
     * Confirm a payment intent
     *
     * @return array{status: string, amount: int}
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
