<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreOrderRequest;
use App\Models\Order;
use App\Services\CommerceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        protected CommerceService $commerce,
    ) {}

    /**
     * Create an order with explicit product_price_id.
     */
    public function store(StoreOrderRequest $request): JsonResponse
    {
        $user = $request->user();

        try {
            $gateway = $request->input('gateway', config('services.default_payment_gateway', 'razorpay'));
            $result = $this->commerce->checkout($user, $request->validated(), $gateway);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }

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
        $orders = $this->commerce->ordersFor($request->user());

        return response()->json(['orders' => $orders]);
    }

    /**
     * Show order details.
     */
    public function show(Request $request, Order $order): JsonResponse
    {
        $order = $this->commerce->orderFor($request->user(), $order->id);

        return response()->json(['order' => $order]);
    }

    /**
     * Get available payment gateways from DB.
     */
    public function getGateways(Request $request): JsonResponse
    {
        $gateways = $this->commerce->enabledGateways();

        return response()->json($gateways);
    }
}
