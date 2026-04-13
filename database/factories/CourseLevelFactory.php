<?php

namespace Database\Factories;

use App\Models\CourseLevel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CourseLevel>
 */
class CourseLevelFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = CourseLevel::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(3, true),
            'code' => fake()->unique()->lexify('????'),
            'description' => fake()->paragraph(),
            'min_experience' => fake()->numberBetween(0, 5),
            'skill_level' => fake()->randomElement(['Beginner', 'Intermediate', 'Advanced']),
            'job_roles' => [fake()->company()],
            'style' => [fake()->randomElement(['Visual', 'Auditory', 'Kinesthetic'])],
            'max_bloom_level' => fake()->numberBetween(1, 6),
            'sort_order' => fake()->numberBetween(0, 100),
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
