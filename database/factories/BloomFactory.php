<?php

namespace Database\Factories;

use App\Models\Bloom;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;

/**
 * @extends Factory<Bloom>
 */
class BloomFactory extends Factory
{
    protected $model = Bloom::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->word,
            'code' => $this->generateUniqueBloomCode(),
            'description' => $this->faker->sentence(10),
            'is_active' => $this->faker->boolean(80),
        ];
    }

    /**
     * Generate a unique bloom code based on the next available ID.
     */
    protected function generateUniqueBloomCode(): string
    {
        $maxCode = DB::table('blooms')->max('id') ?? 0;

        return 'L'.($maxCode + 1);
    }

    /**
     * Indicate that the bloom level is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    /**
     * Indicate that the bloom level is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
