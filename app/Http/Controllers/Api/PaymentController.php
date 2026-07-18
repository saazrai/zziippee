<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Services\PaymentGatewayManager;
use App\Models\Payment;
use App\Services\OrderService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(
        protected PaymentGatewayManager $gatewayManager,
        protected OrderService $orderService,
    ) {}

    /**
     * Verify a client-returned payment (Razorpay signature or Stripe intent) and complete the order.
     */
    public function verify(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'gateway' => 'required|string|in:razorpay,stripe',
            'gateway_order_id' => 'required_if:gateway,razorpay|nullable|string',
            'gateway_payment_id' => 'required|string',
            'gateway_signature' => 'required_if:gateway,razorpay|nullable|string',
        ]);

        $payment = match ($validated['gateway']) {
            'razorpay' => Payment::query()
                ->where('payment_gateway', 'razorpay')
                ->where('gateway_order_id', $validated['gateway_order_id'])
                ->first(),
            'stripe' => Payment::query()
                ->where('payment_gateway', 'stripe')
                ->where('gateway_payment_id', $validated['gateway_payment_id'])
                ->first(),
            default => null,
        };

        if (! $payment || ! $payment->order) {
            return response()->json(['success' => false, 'message' => 'Payment not found.'], 404);
        }

        if ($payment->order->user_id !== $request->user()->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        $details = match ($validated['gateway']) {
            'razorpay' => [
                'razorpay_order_id' => $validated['gateway_order_id'],
                'razorpay_payment_id' => $validated['gateway_payment_id'],
                'razorpay_signature' => $validated['gateway_signature'],
            ],
            'stripe' => [
                'payment_intent_id' => $validated['gateway_payment_id'],
            ],
            default => [],
        };

        try {
            $verified = $this->gatewayManager->verifyPayment($validated['gateway'], $details);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Verification failed.'], 422);
        }

        if (! $verified) {
            return response()->json(['success' => false, 'message' => 'Invalid payment.'], 422);
        }

        $this->orderService->handlePaymentConfirmed($payment->order->fresh());

        return response()->json([
            'success' => true,
            'order' => $payment->order->fresh()->load(['items', 'payment']),
        ]);
    }
}
