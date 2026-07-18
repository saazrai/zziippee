<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Services\PaymentGatewayManager;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentGatewaySetting;
use App\Models\ProductPrice;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommerceController extends Controller
{
    /**
     * List user's orders with items and payment info.
     */
    public function index(Request $request): JsonResponse
    {
        $orders = $request->user()
            ->orders()
            ->with(['items', 'payment'])
            ->orderByDesc('created_at')
            ->paginate(20);

        return response()->json([
            'data' => [
                'orders' => $orders->items(),
                'pagination' => [
                    'current_page' => $orders->currentPage(),
                    'last_page' => $orders->lastPage(),
                    'per_page' => $orders->perPage(),
                    'total' => $orders->total(),
                ],
            ],
        ]);
    }

    /**
     * Create a new order with payment initialization.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_ids' => 'required|array|min:1|distinct',
            'product_ids.*' => 'integer|exists:products,id,is_active,1',
            'product_price_ids' => 'required|array|min:1|distinct',
            'product_price_ids.*' => 'integer|exists:product_prices,id,is_active,1',
            'billing_details' => 'nullable|array',
            'billing_details.name' => 'nullable|string|max:255',
            'billing_details.email' => 'nullable|email|max:255',
            'gateway' => 'nullable|string|in:razorpay,stripe,paypal,free',
            'currency' => 'nullable|string|size:3',
        ]);

        $user = $request->user();
        $billingDetails = array_merge(
            [
                'name' => $user->name ?? '',
                'email' => $user->email ?? '',
            ],
            $validated['billing_details'] ?? []
        );

        if (($billingDetails['name'] ?? '') === '' || ($billingDetails['email'] ?? '') === '') {
            return response()->json([
                'error' => 'Billing name and email are required.',
                'errors' => [
                    'billing_details' => ['Name and email are required for checkout.'],
                ],
            ], 422);
        }

        $gateway = $validated['gateway'] ?? config('services.default_payment_gateway', 'razorpay');
        $currency = $validated['currency'] ?? 'USD';

        // Validate product_price_ids count matches product_ids count
        if (count($validated['product_ids']) !== count($validated['product_price_ids'])) {
            return response()->json([
                'error' => 'product_ids and product_price_ids must have the same count.',
            ], 422);
        }

        // Combine into array of [product_id, product_price_id] pairs
        $combinedProducts = [];
        foreach ($validated['product_ids'] as $index => $productId) {
            $combinedProducts[] = [
                'product_id' => $productId,
                'product_price_id' => $validated['product_price_ids'][$index],
            ];
        }

        // Validate all price plans are active and belong to their products
        $invalidPrices = [];
        foreach ($combinedProducts as $item) {
            $price = ProductPrice::find($item['product_price_id']);
            if (! $price || $price->product_id !== $item['product_id']) {
                $invalidPrices[] = $item['product_price_id'];
            }
        }

        if (! empty($invalidPrices)) {
            return response()->json([
                'error' => 'Invalid price plan references.',
            ], 422);
        }

        try {
            $orderService = app(OrderService::class);
            $order = $orderService->createOrder(
                $user,
                $combinedProducts,
                $billingDetails,
                $gateway,
                $currency
            );
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 422);
        }

        if ($gateway === 'free') {
            $isZeroTotal = abs((float) $order->total_amount) < 0.001;

            if ($isZeroTotal) {
                // Defensive fallback: ensure zero-total free checkouts are finalized.
                if ($order->status !== Order::STATUS_PAID) {
                    $orderService->handlePaymentConfirmed($order);
                    $order->refresh();
                }

                return response()->json([
                    'data' => [
                        'success' => true,
                        'free' => true,
                        'order' => $this->formatOrder($order),
                    ],
                ]);
            }

            return response()->json([
                'error' => 'This purchase requires a payment gateway; free checkout only applies when the total is zero.',
            ], 422);
        }

        if ($order->status === Order::STATUS_PAID) {
            return response()->json([
                'data' => [
                    'success' => true,
                    'free' => true,
                    'order' => $this->formatOrder($order),
                ],
            ]);
        }

        $paymentResult = $orderService->createPaymentOrder($order, $gateway);
        if (! $paymentResult['success']) {
            return response()->json([
                'error' => 'Payment initialization failed.',
            ], 500);
        }

        return response()->json([
            'data' => [
                'success' => true,
                'order' => $this->formatOrder($order),
                'gateway' => $gateway,
                'paymentData' => $paymentResult['data'],
            ],
        ]);
    }

    /**
     * Show order details with items and payment info.
     */
    public function show(Request $request): JsonResponse
    {
        $orderId = $request->route('order');
        $order = Order::findOrFail($orderId);

        // Verify ownership to prevent IDOR
        if ($order->user_id !== $request->user()->id) {
            return response()->json([
                'error' => 'Unauthorized access to this order.',
            ], 403);
        }

        $order = $order->load(['items', 'payment', 'user']);

        return response()->json([
            'data' => $this->formatOrder($order),
        ]);
    }

    /**
     * Get available payment gateways.
     */
    public function gateways(Request $request): JsonResponse
    {
        $rows = PaymentGatewaySetting::where('is_enabled', true)->get();

        $enabled = $rows->pluck('gateway')->values()->toArray();
        $default = $rows->where('is_default', true)->value('gateway') ?? $enabled[0] ?? null;

        return response()->json([
            'data' => [
                'enabled' => $enabled,
                'default' => $default,
            ],
        ]);
    }

    /**
     * Verify a client-returned payment and complete the order.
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
            return response()->json([
                'error' => 'Payment not found.',
            ], 404);
        }

        if ($payment->order->user_id !== $request->user()->id) {
            return response()->json([
                'error' => 'Unauthorized.',
            ], 403);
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
            $gatewayManager = app(PaymentGatewayManager::class);
            $verified = $gatewayManager->verifyPayment($validated['gateway'], $details);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Verification failed.',
            ], 422);
        }

        if (! $verified) {
            return response()->json([
                'error' => 'Invalid payment.',
            ], 422);
        }

        $orderService = app(OrderService::class);
        $orderService->handlePaymentConfirmed($payment->order->fresh());

        return response()->json([
            'data' => [
                'success' => true,
                'order' => $this->formatOrder($payment->order->fresh()->load(['items', 'payment'])),
            ],
        ]);
    }

    /**
     * Format order for API response.
     */
    private function formatOrder(Order $order): array
    {
        return [
            'id' => $order->id,
            'status' => $order->status,
            'total_amount' => $order->total_amount,
            'currency' => $order->currency,
            'billing_details' => $order->billing_details,
            'created_at' => $order->created_at?->toIso8601String(),
            'paid_at' => $order->paid_at?->toIso8601String(),
            'items' => $order->items->map(fn ($item) => [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'product_price_id' => $item->product_price_id,
                'amount' => $item->amount,
            ])->values(),
            'payment' => $order->payment ? [
                'id' => $order->payment->id,
                'gateway' => $order->payment->payment_gateway,
                'status' => $order->payment->status,
                'paid_at' => $order->payment->paid_at?->toIso8601String(),
            ] : null,
        ];
    }
}
