<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = Order::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'order_number' => 'ORD-'.now()->format('Ymd').'-'.bin2hex(random_bytes(4)),
            'subtotal' => fake()->randomFloat(2, 10, 500),
            'tax_amount' => fake()->randomFloat(2, 0, 50),
            'discount_amount' => fake()->randomFloat(2, 0, 25),
            'total_amount' => fake()->randomFloat(2, 10, 500),
            'currency_code' => 'USD',
            'payment_method' => fake()->randomElement(['stripe', 'razorpay', 'paypal']),
            'status' => fake()->randomElement(['pending', 'processing', 'paid', 'failed', 'cancelled']),
            'expires_at' => null,
            'billing_details' => json_encode([
                'name' => fake()->name(),
                'email' => fake()->email(),
                'address' => [
                    'line1' => fake()->streetAddress(),
                    'city' => fake()->city(),
                    'country' => fake()->countryCode(),
                ],
            ]),
        ];
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'paid',
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'cancelled',
        ]);
    }

    public function withUser(User $user): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => $user->id,
        ]);
    }
}
