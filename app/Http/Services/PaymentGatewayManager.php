<?php

namespace App\Http\Services;

use App\Contracts\PaymentGatewayInterface;
use App\Models\Order;
use App\Models\PaymentGatewaySetting;
use Exception;

class PaymentGatewayManager
{
    /**
     * @var array<string, string>
     */
    protected array $gatewayClasses = [];

    /**
     * @var array<string, \App\Contracts\PaymentGatewayInterface>
     */
    protected array $gateways = [];

    public function __construct()
    {
        $this->registerGatewayClass('razorpay', RazorpayGateway::class);
        $this->registerGatewayClass('stripe', StripeGateway::class);
        $this->registerGatewayClass('paypal', PayPalGateway::class);
    }

    public function registerGatewayClass(string $name, string $gatewayClass): void
    {
        $this->gatewayClasses[$name] = $gatewayClass;
    }

    public function registerGateway(string $name, PaymentGatewayInterface $gateway): void
    {
        $this->gateways[$name] = $gateway;
    }

    public function getGateway(string $name): PaymentGatewayInterface
    {
        if (isset($this->gateways[$name])) {
            return $this->gateways[$name];
        }

        if (! isset($this->gatewayClasses[$name])) {
            throw new Exception("Payment gateway '{$name}' not registered.");
        }

        $setting = PaymentGatewaySetting::forGateway($name);
        if (! $setting->is_enabled) {
            throw new Exception("Payment gateway '{$name}' is not enabled.");
        }

        try {
            $gateway = app($this->gatewayClasses[$name]);
            $this->gateways[$name] = $gateway;

            return $gateway;
        } catch (Exception $e) {
            throw new Exception("Payment gateway '{$name}' not available: {$e->getMessage()}");
        }
    }

    /**
     * @param array<string, mixed> $paymentDetails
     */
    public function verifyPayment(string $gateway, array $paymentDetails): bool
    {
        $gatewayInstance = $this->getGateway($gateway);

        return $gatewayInstance->verifyPayment($paymentDetails);
    }

    /**
     * @return array<string, mixed>
     */
    public function createOrder(Order $order, string $gateway = 'razorpay'): array
    {
        $gatewayInstance = $this->getGateway($gateway);

        try {
            $result = $gatewayInstance->createOrder($order);
            if ($result['success']) {
                $order->update([
                    'status' => Order::STATUS_PROCESSING,
                    'payment_method' => $gateway,
                ]);
            }

            return $result;
        } catch (Exception $e) {
            \Log::error("Order creation failed: {$e->getMessage()}");
            $order->update(['status' => Order::STATUS_FAILED]);

            return [
                'success' => false,
                'message' => 'Order creation failed',
            ];
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function refund(Order $order, ?float $amount = null): array
    {
        $gateway = $order->payment_method;
        $gatewayInstance = $this->getGateway($gateway);

        return $gatewayInstance->refund($order, $amount);
    }

    /**
     * @return array<int, string>
     */
    public function getAvailableGateways(): array
    {
        return PaymentGatewaySetting::where('is_enabled', true)
            ->whereIn('gateway', array_keys($this->gatewayClasses))
            ->pluck('gateway')
            ->toArray();
    }

    public function getDefaultGateway(): string
    {
        $default = PaymentGatewaySetting::where('is_enabled', true)
            ->where('is_default', true)
            ->value('gateway');

        return $default ?? (count($this->getAvailableGateways()) > 0
            ? $this->getAvailableGateways()[0]
            : 'razorpay');
    }
}
