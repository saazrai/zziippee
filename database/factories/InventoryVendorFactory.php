<?php

namespace Database\Factories;

use App\Models\InventoryVendor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InventoryVendor>
 */
class InventoryVendorFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = InventoryVendor::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'code' => strtoupper(fake()->unique()->lexify(str_repeat('?', 3))),
            'slug' => str()->slug(fake()->unique()->words(2, true)),
            'drive_folder_id' => fake()->uuid(),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
