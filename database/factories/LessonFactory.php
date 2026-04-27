<?php

namespace Database\Factories;

use App\Models\Domain;
use App\Models\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Lesson>
 */
class LessonFactory extends Factory
{
    protected $model = Lesson::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'domain_id' => Domain::factory(),
            'number' => fake()->numberBetween(1, 10),
            'name' => $name,
            'code' => strtoupper(fake()->unique()->lexify('L??')),
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1, 99999),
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
