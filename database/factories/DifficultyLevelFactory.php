<?php

namespace Database\Factories;

use App\Models\DifficultyLevel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DifficultyLevel>
 */
class DifficultyLevelFactory extends Factory
{
    protected $model = DifficultyLevel::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->word,
            'description' => $this->faker->sentence(10),
            // difficulty_score is unique with only 5 valid values (1-5 scale) —
            // faker's unique() modifier prevents collisions across factory calls
            // within a test instead of a random numberBetween() that would
            // eventually violate the DB's unique constraint.
            'difficulty_score' => $this->faker->unique()->numberBetween(1, 5),
            'sort_order' => $this->faker->numberBetween(1, 100),
            'is_active' => $this->faker->boolean(80),
        ];
    }

    /**
     * Indicate that the difficulty level is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    /**
     * Indicate that the difficulty level is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
