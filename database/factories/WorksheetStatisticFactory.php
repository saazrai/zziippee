<?php

namespace Database\Factories;

use App\Models\WorksheetStatistic;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WorksheetStatistic>
 */
class WorksheetStatisticFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = WorksheetStatistic::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'rows' => fake()->numberBetween(10, 500),
            'mapped' => 0,
            'ready' => 0,
            'importable' => 0,
            'needs_mapping' => 0,
            'needs_validation' => 0,
            'needs_regeneration' => 0,
            'progress' => 0.00,
            'computed_at' => null,
        ];
    }

    public function fullyMapped(?int $ready = null): static
    {
        return $this->state(function (array $attributes) use ($ready) {
            $rows = $attributes['rows'];
            $ready = $ready ?? $rows;
            $mapped = $rows;

            return [
                'mapped' => $mapped,
                'ready' => $ready,
                'importable' => $ready,
                'needs_mapping' => 0,
                'needs_validation' => 0,
                'needs_regeneration' => 0,
                'progress' => round(($ready / $rows) * 100, 2),
            ];
        });
    }

    public function withNeedsMapping(int $count): static
    {
        return $this->state(function (array $attributes) use ($count) {
            $rows = $attributes['rows'];
            $mapped = $rows - $count;

            return [
                'mapped' => max(0, $mapped),
                'needs_mapping' => $count,
                'progress' => round(($mapped / $rows) * 100, 2),
            ];
        });
    }

    public function computed(): static
    {
        return $this->state(['computed_at' => now()]);
    }
}
