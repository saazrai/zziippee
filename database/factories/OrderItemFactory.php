<?php

namespace Database\Factories;

use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderItem>
 */
class OrderItemFactory extends Factory
{
    protected $model = OrderItem::class;

    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'product_price_id' => null,
            'product_name' => fake()->words(3, true),
            'unit_price' => fake()->randomFloat(2, 10, 500),
            'quantity' => 1,
            'subtotal' => fake()->randomFloat(2, 10, 500),
        ];
    }
}
