<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreOrderRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService,
    ) {}

    /**
     * Create an order with explicit product_price_id.
     */
    public function store(StoreOrderRequest $request): JsonResponse
    {
        $user = $request->user();

        try {
            $order = $this->orderService->prepareAndCreateOrder($user, $request->validated());
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }

        $gateway = $request->input('gateway', config('services.default_payment_gateway', 'razorpay'));
        $result = $this->orderService->processCheckout($order, $gateway);

        if (! $result['success']) {
            $statusCode = ($result['error'] ?? '') === 'This purchase requires a payment gateway; free checkout only applies when the total is zero.' ? 422 : 500;

            return response()->json([
                'success' => false,
                'message' => $result['error'],
            ], $statusCode);
        }

        if (! empty($result['free'])) {
            return response()->json([
                'success' => true,
                'free' => true,
                'order' => $result['order'],
            ]);
        }

        return response()->json([
            'success' => true,
            'order' => $result['order'],
            'gateway' => $result['gateway'],
            'paymentData' => $result['paymentData'],
        ]);
    }

    /**
     * List user's orders.
     */
    public function index(Request $request): JsonResponse
    {
        $orders = $request->user()
            ->orders()
            ->with(['items', 'payment'])
            ->orderByDesc('created_at')
            ->paginate(20);

        return response()->json(['orders' => $orders]);
    }

    /**
     * Show order details.
     */
    public function show(Order $order): JsonResponse
    {
        // Verify ownership to prevent IDOR
        if ($order->user_id !== auth()->id()) {
            abort(403, 'Unauthorized access to this order.');
        }

        $order = $order->load(['items', 'payment', 'user']);

        return response()->json(['order' => $order]);
    }

    /**
     * Get available payment gateways from DB.
     */
    public function getGateways(Request $request): JsonResponse
    {
        $gateways = $this->orderService->getEnabledGateways();

        return response()->json($gateways);
    }
}
