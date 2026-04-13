<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Domain;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Domain>
 */
class DomainFactory extends Factory
{
    protected $model = Domain::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'course_id' => Course::factory(),
            'number' => fake()->numberBetween(1, 8),
            'name' => $name,
            'code' => null,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1, 99999),
            'description' => fake()->optional()->sentence(),
            'weight_percentage' => fake()->numberBetween(5, 25),
            'is_active' => true,
        ];
    }
}
