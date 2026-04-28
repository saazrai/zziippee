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

    public function definition(): array
    {
        $level = $this->faker->unique()->numberBetween(1, 6);

        return [
            'name' => "Level {$level}",
            'code' => "L{$level}",
            'description' => $this->faker->sentence(),
            'level' => $level,
            'sort_order' => $level,
            'is_active' => true,
        ];
    }

    public function active(): static
    {
        return $this->state(fn () => ['is_active' => true]);
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
