<?php

namespace App\Services;

use App\Models\Order;
use Razorpay\Api\Api;

class RazorpayPaymentService
{
    /**
     * Create an order for the given order
     *
     * @return array{id: string}
     */
    public function createOrder(Order $order): array
    {
        $razorpay = new Api(config('services.razorpay.key_id'), config('services.razorpay.key_secret'));

        $orderData = [
            'receipt' => $order->order_number,
            'amount' => $order->total_amount * 100, // convert to paise
            'currency' => strtoupper($order->currency_code),
            'notes' => [
                'order_id' => $order->id,
            ],
        ];

        $razorpayOrder = $razorpay->order->create($orderData);

        return [
            'id' => $razorpayOrder->id,
        ];
    }

    /**
     * Verify payment signature
     *
     * @param  array{razorpay_order_id: string, razorpay_payment_id: string, razorpay_signature: string}  $paymentDetails
     */
    public function verifyPayment(array $paymentDetails): bool
    {
        $razorpay = new Api(config('services.razorpay.key_id'), config('services.razorpay.key_secret'));

        $attributes = [
            'razorpay_order_id' => $paymentDetails['razorpay_order_id'],
            'razorpay_payment_id' => $paymentDetails['razorpay_payment_id'],
            'razorpay_signature' => $paymentDetails['razorpay_signature'],
        ];

        return $razorpay->payment->fetch($paymentDetails['razorpay_payment_id'])->verifySignature($attributes['razorpay_signature']);
    }
}
