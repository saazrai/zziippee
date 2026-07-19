<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreOrderRequest;
use App\Http\Requests\Api\VerifyPaymentRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\OrderService;
use App\Services\PaymentVerificationService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommerceController extends Controller
{
    public function __construct(
        protected OrderService $orderService,
        protected PaymentVerificationService $verificationService,
    ) {}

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
    public function store(StoreOrderRequest $request): JsonResponse
    {
        $user = $request->user();

        try {
            $order = $this->orderService->prepareAndCreateOrder($user, $request->validated());
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 422);
        }

        $gateway = $request->input('gateway', config('services.default_payment_gateway', 'razorpay'));
        $result = $this->orderService->processCheckout($order, $gateway);

        if (! $result['success']) {
            $statusCode = ($result['error'] ?? '') === 'This purchase requires a payment gateway; free checkout only applies when the total is zero.' ? 422 : 500;

            return response()->json([
                'error' => $result['error'],
            ], $statusCode);
        }

        if (! empty($result['free'])) {
            return response()->json([
                'data' => [
                    'success' => true,
                    'free' => true,
                    'order' => $this->formatOrder($result['order']),
                ],
            ]);
        }

        return response()->json([
            'data' => [
                'success' => true,
                'order' => $this->formatOrder($result['order']),
                'gateway' => $result['gateway'],
                'paymentData' => $result['paymentData'],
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
        $gateways = $this->orderService->getEnabledGateways();

        return response()->json([
            'data' => $gateways,
        ]);
    }

    /**
     * Verify a client-returned payment and complete the order.
     */
    public function verify(VerifyPaymentRequest $request): JsonResponse
    {
        $validated = $request->validated();

        try {
            $payment = $this->verificationService->verifyAndConfirm(
                $request->user(),
                $validated
            );
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'error' => 'Payment not found.',
            ], 404);
        } catch (AuthorizationException $e) {
            return response()->json([
                'error' => 'Unauthorized.',
            ], 403);
        } catch (\Exception $e) {
            $message = $e instanceof \InvalidArgumentException ? 'Invalid payment.' : 'Verification failed.';

            return response()->json([
                'error' => $message,
            ], 422);
        }

        return response()->json([
            'data' => [
                'success' => true,
                'order' => $this->formatOrder($payment->order->fresh()->load(['items', 'payment'])),
            ],
        ]);
    }

    /**
     * Format order for API response.
     *
     * @return array<string, mixed>
     */
    private function formatOrder(Order $order): array
    {
        return [
            'id' => $order->id,
            'status' => $order->status,
            'total_amount' => $order->total_amount,
            'currency' => $order->currency_code,
            'billing_details' => $order->billing_details,
            'created_at' => $order->created_at?->toIso8601String(),
            'paid_at' => $order->paid_at?->toIso8601String(),
            'items' => $order->items->map(fn (OrderItem $item): array => [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'product_price_id' => $item->product_price_id,
                'amount' => $item->subtotal,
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
