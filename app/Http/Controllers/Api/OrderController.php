<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Order;
use App\Models\PaymentGatewaySetting;
use App\Models\ProductPrice;
use App\Services\EnrollmentService;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService,
        protected EnrollmentService $enrollmentService,
    ) {}

    /**
     * Create an order with explicit product_price_id.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            // product_ids can be array of [id, price_id] pairs or flat array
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
                'success' => false,
                'message' => 'Billing name and email are required. Update your profile or include billing_details.',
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
                'success' => false,
                'message' => 'product_ids and product_price_ids must have the same count.',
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
                'success' => false,
                'message' => 'Invalid price plan references.',
            ], 422);
        }

        try {
            $order = $this->orderService->createOrder(
                $user,
                $combinedProducts,
                $billingDetails,
                $gateway,
                $currency
            );
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }

        if ($gateway === 'free') {
            $isZeroTotal = abs((float) $order->total_amount) < 0.001;

            if ($isZeroTotal) {
                // Defensive fallback: ensure zero-total free checkouts are finalized.
                if ($order->status !== Order::STATUS_PAID) {
                    $this->orderService->handlePaymentConfirmed($order);
                    $order->refresh();
                }

                return response()->json([
                    'success' => true,
                    'free' => true,
                    'order' => $order,
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'This purchase requires a payment gateway; free checkout only applies when the total is zero.',
            ], 422);
        }

        if ($order->status === Order::STATUS_PAID) {
            return response()->json([
                'success' => true,
                'free' => true,
                'order' => $order,
            ]);
        }

        $paymentResult = $this->orderService->createPaymentOrder($order, $gateway);
        if (! $paymentResult['success']) {
            return response()->json([
                'success' => false,
                'message' => 'Payment initialization failed.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'order' => $order,
            'gateway' => $gateway,
            'paymentData' => $paymentResult['data'],
        ]);
    }

    /**
     * Enroll user in free course.
     */
    public function enrollFree(Request $request, Course $course)
    {
        $enrollment = $this->enrollmentService->enrollUserInFreeCourse($request->user(), $course);

        return response()->json([
            'success' => true,
            'enrollment' => $enrollment,
        ]);
    }

    /**
     * List user's orders.
     */
    public function index(Request $request)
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
    public function show($order)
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
    public function getGateways(Request $request)
    {
        $rows = PaymentGatewaySetting::where('is_enabled', true)->get();

        $enabled = $rows->pluck('gateway')->values()->toArray();
        $default = $rows->where('is_default', true)->value('gateway') ?? $enabled[0] ?? null;

        return response()->json([
            'enabled' => $enabled,
            'default' => $default,
        ]);
    }
}
