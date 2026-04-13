<?php

namespace App\Contracts;

use App\Models\Order;

interface PaymentGatewayInterface
{
    /**
     * Create a payment order with the gateway
     */
    public function createOrder(Order $order): array;

    /**
     * Verify payment signature from gateway
     */
    public function verifyPayment(array $paymentDetails): bool;

    /**
     * Get payment details from gateway
     */
    public function getPaymentDetails(string $paymentId): ?array;

    /**
     * Refund a payment
     */
    public function refund(Order $order, ?float $amount = null): array;

    /**
     * Get gateway name
     */
    public function getGatewayName(): string;
}
