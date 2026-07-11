<?php

namespace Database\Factories;

use App\Models\InventoryCourse;
use App\Models\Worksheet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Worksheet>
 */
class WorksheetFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = Worksheet::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'inventory_course_id' => InventoryCourse::factory(),
            'title' => fake()->unique()->words(3, true),
            'gid' => (string) fake()->numberBetween(0, 999999999),
            'type' => 'question',
            'ontology_kind' => null,
            'row_count' => fake()->numberBetween(10, 500),
        ];
    }

    public function ontology(string $kind = 'domains'): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'ontology',
            'ontology_kind' => $kind,
        ]);
    }

    public function question(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'question',
            'ontology_kind' => null,
        ]);
    }

    public function ignored(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'ignored',
            'ontology_kind' => null,
        ]);
    }

    public function withGid(string $gid): static
    {
        return $this->state(['gid' => $gid]);
    }
}
