<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = Payment::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'payment_gateway' => fake()->randomElement(['stripe', 'razorpay', 'paypal']),
            'gateway_order_id' => 'order_'.fake()->unique()->regexify('[a-zA-Z0-9]{20}'),
            'gateway_payment_id' => 'pi_'.fake()->unique()->regexify('[a-zA-Z0-9]{24}'),
            'gateway_signature' => hash('sha256', fake()->regexify('[a-f0-9]{64}')),
            'amount' => fake()->randomFloat(2, 10, 1000),
            'refunded_amount' => 0,
            'currency_code' => 'USD',
            'status' => fake()->randomElement(['pending', 'completed', 'failed', 'refunded', 'partial_refunded']),
            'paid_at' => null,
            'webhook_event_id' => null,
            'webhook_processed_at' => null,
            'response_data' => json_encode([]),
        ];
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
            'paid_at' => now(),
        ]);
    }

    public function refunded(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'refunded',
            'refunded_amount' => $this->amount,
            'paid_at' => now()->subDay(),
        ]);
    }

    public function partialRefunded(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'partial_refunded',
            'refunded_amount' => fake()->randomFloat(2, 1, $this->amount / 2),
            'paid_at' => now()->subDay(),
        ]);
    }

    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'failed',
        ]);
    }

    public function withOrder(Order $order): static
    {
        return $this->state(fn (array $attributes) => [
            'order_id' => $order->id,
        ]);
    }

    public function withGateway(string $gateway): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_gateway' => $gateway,
        ]);
    }
}
