<?php

namespace Database\Factories;

use App\Models\Domain;
use App\Models\Topic;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * @extends Factory<Topic>
 */
class TopicFactory extends Factory
{
    protected $model = Topic::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        $attributes = [
            'domain_id' => Domain::factory(),
            'name' => $name,
            'slug' => Str::slug($name).'-t-'.fake()->unique()->numberBetween(1, 99999),
            'description' => fake()->optional()->sentence(),
            'order' => fake()->numberBetween(0, 20),
            'is_active' => true,
        ];

        if (Schema::hasColumn('topics', 'code')) {
            $attributes['code'] = null;
        }

        return $attributes;
    }
}
