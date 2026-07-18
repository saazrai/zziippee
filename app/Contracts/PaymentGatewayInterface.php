<?php

namespace App\Contracts;

use App\Models\Order;

interface PaymentGatewayInterface
{
    /**
     * Create a payment order with the gateway
     *
     * @return array<string, mixed>
     */
    public function createOrder(Order $order): array;

    /**
     * Verify payment signature from gateway
     *
     * @param  array<string, mixed>  $paymentDetails
     */
    public function verifyPayment(array $paymentDetails): bool;

    /**
     * Get payment details from gateway
     *
     * @return array<string, mixed>|null
     */
    public function getPaymentDetails(string $paymentId): ?array;

    /**
     * Refund a payment
     *
     * @return array<string, mixed>
     */
    public function refund(Order $order, ?float $amount = null): array;

    /**
     * Get gateway name
     */
    public function getGatewayName(): string;
}
