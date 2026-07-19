<?php

namespace App\Services;

use App\Http\Services\PaymentGatewayManager;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PaymentVerificationService
{
    public function __construct(
        protected PaymentGatewayManager $gatewayManager,
        protected OrderService $orderService,
    ) {}

    /**
     * Verify a client-returned payment and confirm the order.
     *
     * @param  array{gateway: string, gateway_payment_id: string, gateway_order_id?: string|null, gateway_signature?: string|null}  $validated
     *
     * @throws ModelNotFoundException
     * @throws AuthorizationException
     * @throws \InvalidArgumentException
     */
    public function verifyAndConfirm(User $user, array $validated): Payment
    {
        $gateway = $validated['gateway'];
        $gatewayPaymentId = $validated['gateway_payment_id'];
        $gatewayOrderId = $validated['gateway_order_id'] ?? null;
        $gatewaySignature = $validated['gateway_signature'] ?? null;

        $payment = match ($gateway) {
            'razorpay' => Payment::query()
                ->where('payment_gateway', 'razorpay')
                ->where('gateway_order_id', $gatewayOrderId)
                ->first(),
            'stripe' => Payment::query()
                ->where('payment_gateway', 'stripe')
                ->where('gateway_payment_id', $gatewayPaymentId)
                ->first(),
            default => null,
        };

        if (! $payment || ! $payment->order) {
            throw new ModelNotFoundException('Payment not found.');
        }

        if ($payment->order->user_id !== $user->id) {
            throw new AuthorizationException('Unauthorized.');
        }

        $details = match ($gateway) {
            'razorpay' => [
                'razorpay_order_id' => $gatewayOrderId,
                'razorpay_payment_id' => $gatewayPaymentId,
                'razorpay_signature' => $gatewaySignature,
            ],
            'stripe' => [
                'payment_intent_id' => $gatewayPaymentId,
            ],
            default => [],
        };

        $verified = $this->gatewayManager->verifyPayment($gateway, $details);

        if (! $verified) {
            throw new \InvalidArgumentException('Invalid payment.');
        }

        $this->orderService->handlePaymentConfirmed($payment->order->fresh());

        return $payment;
    }
}
