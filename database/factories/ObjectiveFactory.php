<?php

namespace Database\Factories;

use App\Models\Domain;
use App\Models\Objective;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Objective>
 */
class ObjectiveFactory extends Factory
{
    protected $model = Objective::class;

    public function definition(): array
    {
        $number = fake()->numberBetween(1, 9);

        return [
            'domain_id' => Domain::factory(),
            'number' => (string) $number,
            'code' => strtoupper(fake()->lexify('??')).'-'.$number.'-'.fake()->unique()->numberBetween(1, 9999),
            'name' => fake()->sentence(4, false),
            'order' => $number,
            'is_active' => true,
        ];
    }
}
