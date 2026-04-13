<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\CourseLevel;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = Course::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'vendor_id' => Vendor::factory(),
            'course_level_id' => CourseLevel::factory(),
            'name' => fake()->unique()->words(3, true),
            'slug' => str()->slug(fake()->unique()->words(3, true)),
            'code' => fake()->unique()->lexify('????'),
            'description' => fake()->paragraph(),
            'exam_duration_minutes' => fake()->randomElement([120, 150, 180, 240]),
            'passing_score' => fake()->numberBetween(60, 80),
            'total_questions' => fake()->randomElement([100, 125, 150, 175]),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 100),
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
