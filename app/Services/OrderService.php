<?php

namespace App\Services;

use App\Events\PaymentConfirmedEvent;
use App\Events\RefundProcessedEvent;
use App\Http\Services\PaymentGatewayManager;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\PaymentGatewaySetting;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(
        protected PaymentGatewayManager $gatewayManager,
        protected EnrollmentService $enrollmentService,
        protected LoggingService $logging,
    ) {}

    /**
     * Create an order with explicit product_price_id per line.
     *
     * @param  array<int, array{product_id: int, product_price_id: int}>  $lineItems
     * @param  array<string, mixed>  $billingDetails
     *
     * @throws \InvalidArgumentException
     */
    public function createOrder(
        User $user,
        array $lineItems,
        array $billingDetails,
        ?string $gateway = null,
        string $currency = 'USD',
    ): Order {
        $productIds = array_column($lineItems, 'product_id');

        // Validate no duplicate product_ids
        if (count(array_unique($productIds)) !== count($productIds)) {
            throw new \InvalidArgumentException('Duplicate product IDs are not allowed.');
        }

        // Validate all products exist, are active, and have valid dates
        $products = Product::with(['activePrices', 'course'])
            ->whereIn('id', $productIds)
            ->where('is_active', true)
            ->where(function ($q) {
                // Must not be closed (ends_at in the past)
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            })
            ->where(function ($q) {
                // Must not be coming soon (starts_at in the future)
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->get();

        // Check for missing products
        $foundIds = $products->pluck('id')->all();
        $missingIds = array_diff($productIds, $foundIds);
        if (! empty($missingIds)) {
            throw new \InvalidArgumentException(sprintf(
                'The following products are unavailable: %s',
                implode(', ', $missingIds)
            ));
        }

        if ($products->isEmpty()) {
            throw new \InvalidArgumentException('No valid products found.');
        }

        $productsById = $products->keyBy('id');
        $lines = [];
        $subtotal = 0.0;

        foreach ($lineItems as $row) {
            $product = $productsById->get($row['product_id']);
            if (! $product) {
                throw new \InvalidArgumentException(sprintf('Product %d is not available.', $row['product_id']));
            }

            $price = $product->activePrices->firstWhere('id', $row['product_price_id']);
            if (! $price) {
                throw new \InvalidArgumentException(
                    sprintf('Price plan %d is not valid for product %d.', $row['product_price_id'], $row['product_id'])
                );
            }

            $lines[] = ['product' => $product, 'price' => $price];
            $subtotal += (float) $price->final_price;
        }

        $subtotal = round($subtotal, 2);
        $tax = round($subtotal * 0.10, 2);
        $total = round($subtotal + $tax, 2);
        $selectedGateway = $gateway ?? config('services.default_payment_gateway', 'razorpay');

        // Check for duplicate pending order
        $existingPending = Order::where('user_id', $user->id)
            ->whereIn('status', [Order::STATUS_PENDING, Order::STATUS_PROCESSING])
            ->whereJsonContains('billing_details', ['_duplicate_key' => implode(',', $productIds)])
            ->exists();

        if ($existingPending) {
            throw new \InvalidArgumentException('You already have a pending order with these products.');
        }

        $order = $this->createOrderRecord(
            $user,
            $lines,
            $subtotal,
            $tax,
            $total,
            $billingDetails,
            $selectedGateway,
            $currency
        );

        // Free order auto-enroll (with epsilon comparison)
        if (abs($total) < 0.001) {
            $order->update(['status' => Order::STATUS_PAID]);
            $this->enrollmentService->enrollUserFromOrder($order);
        }

        $this->logging->payment('Order created', [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'total' => $total,
            'gateway' => $selectedGateway,
        ]);

        return $order;
    }

    /**
     * @return array<string, mixed>
     */
    public function createPaymentOrder(Order $order, string $gateway): array
    {
        return $this->gatewayManager->createOrder($order, $gateway);
    }

    public function handlePaymentConfirmed(Order $order): void
    {
        // Atomic: only updates if status is NOT already 'paid'.
        // Returns 0 if another process already set it — prevents double enrollment.
        $updated = Order::where('id', $order->id)
            ->whereNotIn('status', ['paid', 'refunded', 'partial_refunded'])
            ->update(['status' => Order::STATUS_PAID]);

        if ($updated === 0) {
            return; // Already processed by a concurrent request or retry
        }

        $order->refresh();
        $this->logging->payment('Payment confirmed', [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
        ]);
        event(new PaymentConfirmedEvent($order));
    }

    /**
     * Prepare line items from validated product/price arrays and create the order.
     *
     * @param  array{product_ids: array<int>, product_price_ids: array<int>, billing_details?: array<string, mixed>, gateway?: string, currency?: string}  $data
     *
     * @throws \InvalidArgumentException
     */
    public function prepareAndCreateOrder(User $user, array $data): Order
    {
        $productIds = $data['product_ids'];
        $productPriceIds = $data['product_price_ids'];

        if (count($productIds) !== count($productPriceIds)) {
            throw new \InvalidArgumentException('product_ids and product_price_ids must have the same count.');
        }

        $combinedProducts = [];
        foreach ($productIds as $index => $productId) {
            $combinedProducts[] = [
                'product_id' => $productId,
                'product_price_id' => $productPriceIds[$index],
            ];
        }

        $billingDetails = array_merge([
            'name' => $user->name ?? '',
            'email' => $user->email ?? '',
        ], $data['billing_details'] ?? []);

        if (($billingDetails['name'] ?? '') === '' || ($billingDetails['email'] ?? '') === '') {
            throw new \InvalidArgumentException('Billing name and email are required.');
        }

        $gateway = $data['gateway'] ?? config('services.default_payment_gateway', 'razorpay');
        $currency = $data['currency'] ?? 'USD';

        return $this->createOrder($user, $combinedProducts, $billingDetails, $gateway, $currency);
    }

    /**
     * Process checkout or initialization for a created order.
     *
     * @return array<string, mixed>
     */
    public function processCheckout(Order $order, string $gateway): array
    {
        if ($gateway === 'free') {
            $isZeroTotal = abs((float) $order->total_amount) < 0.001;

            if ($isZeroTotal) {
                if ($order->status !== Order::STATUS_PAID) {
                    $this->handlePaymentConfirmed($order);
                    $order->refresh();
                }

                return [
                    'success' => true,
                    'free' => true,
                    'order' => $order,
                ];
            }

            return [
                'success' => false,
                'error' => 'This purchase requires a payment gateway; free checkout only applies when the total is zero.',
            ];
        }

        if ($order->status === Order::STATUS_PAID) {
            return [
                'success' => true,
                'free' => true,
                'order' => $order,
            ];
        }

        $paymentResult = $this->createPaymentOrder($order, $gateway);
        if (! $paymentResult['success']) {
            return [
                'success' => false,
                'error' => 'Payment initialization failed.',
            ];
        }

        return [
            'success' => true,
            'order' => $order,
            'gateway' => $gateway,
            'paymentData' => $paymentResult['data'],
        ];
    }

    /**
     * Get enabled payment gateways and default gateway.
     *
     * @return array{enabled: array<string>, default: string|null}
     */
    public function getEnabledGateways(): array
    {
        $rows = PaymentGatewaySetting::where('is_enabled', true)->get();

        $enabled = $rows->pluck('gateway')->values()->toArray();
        $default = $rows->where('is_default', true)->value('gateway') ?? $enabled[0] ?? null;

        return [
            'enabled' => $enabled,
            'default' => $default,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function processRefund(Order $order, ?float $amount = null): array
    {
        $payment = $order->payment;
        if (! $payment) {
            return ['success' => false, 'message' => 'Payment not found'];
        }

        $result = $this->gatewayManager->refund($order, $amount);
        if (! $result['success']) {
            return $result;
        }

        DB::transaction(function () use ($order, $payment, $amount) {
            $refundDelta = (float) ($amount ?? $payment->amount);
            $refundedSoFar = round((float) ($payment->refunded_amount ?? 0) + $refundDelta, 2);
            $isNowFullyRefunded = $refundedSoFar >= round((float) $payment->amount, 2);

            $payment->update([
                'status' => $isNowFullyRefunded ? 'refunded' : 'partial_refunded',
                'refunded_amount' => $refundedSoFar,
            ]);

            $order->update([
                'status' => $isNowFullyRefunded ? Order::STATUS_REFUNDED : Order::STATUS_PARTIAL_REFUNDED,
            ]);

            if ($isNowFullyRefunded) {
                $this->enrollmentService->revokeEnrollmentsForOrder($order);
            }
        });

        $this->logging->payment('Refund processed', [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'refund_amount' => $amount ?? $payment->amount,
        ]);
        event(new RefundProcessedEvent($order, $amount));

        return $result;
    }

    /**
     * @param  array<int, array{product: Product, price: ProductPrice}>  $lines
     * @param  array<string, mixed>  $billingDetails
     */
    private function createOrderRecord(
        User $user,
        array $lines,
        float $subtotal,
        float $tax,
        float $total,
        array $billingDetails,
        string $gateway,
        string $currency
    ): Order {
        $billingPayload = array_merge($billingDetails, [
            '_duplicate_key' => implode(',', array_map(fn (array $line) => $line['product']->id, $lines)),
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => (new Order)->generateOrderNumber(),
            'subtotal' => $subtotal,
            'tax_amount' => $tax,
            'discount_amount' => 0,
            'total_amount' => $total,
            'currency_code' => $currency,
            'payment_method' => $gateway,
            'billing_details' => $billingPayload,
            'status' => Order::STATUS_PENDING,
            'expires_at' => now()->addMinutes(30),
        ]);

        foreach ($lines as $line) {
            $product = $line['product'];
            $price = $line['price'];
            $unitPrice = (float) $price->final_price;

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_price_id' => $price->id,
                'product_name' => $product->name,
                'unit_price' => $unitPrice,
                'quantity' => 1,
                'subtotal' => $unitPrice,
            ]);
        }

        return $order;
    }
}
