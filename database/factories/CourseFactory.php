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
