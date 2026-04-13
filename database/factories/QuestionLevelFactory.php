<?php

namespace Database\Factories;

use App\Models\QuestionLevel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QuestionLevel>
 */
class QuestionLevelFactory extends Factory
{
    protected $model = QuestionLevel::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->word,
            'code' => strtoupper($this->faker->unique()->bothify('????')),
            'description' => $this->faker->sentence(10),
            'level' => $this->faker->numberBetween(1, 6),
            'sort_order' => $this->faker->numberBetween(1, 100),
            'is_active' => $this->faker->boolean(80),
        ];
    }

    /**
     * Indicate that the question level is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    /**
     * Indicate that the question level is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
