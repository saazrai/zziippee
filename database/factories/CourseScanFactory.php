<?php

namespace Database\Factories;

use App\Models\CourseScan;
use App\Models\InventoryCourse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CourseScan>
 */
class CourseScanFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = CourseScan::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'inventory_course_id' => InventoryCourse::factory(),
            'level' => 'worksheet',
            'status' => 'queued',
            'stage' => null,
            'message' => null,
            'progress' => 0,
            'cursor' => null,
            'stats' => null,
            'error' => null,
            'started_at' => null,
            'finished_at' => null,
        ];
    }

    public function running(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'running',
            'started_at' => now(),
        ]);
    }

    public function completed(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'completed',
                'started_at' => now()->subMinute(),
                'finished_at' => now(),
            ];
        });
    }

    public function failed(string $error = 'Something went wrong'): static
    {
        return $this->state(function (array $attributes) use ($error) {
            return [
                'status' => 'failed',
                'error' => $error,
                'started_at' => now()->subMinute(),
                'finished_at' => now(),
            ];
        });
    }

    public function inventory(): static
    {
        return $this->state(fn (array $attributes) => [
            'inventory_course_id' => null,
            'level' => 'inventory',
        ]);
    }

    public function statistics(): static
    {
        return $this->state(fn (array $attributes) => [
            'level' => 'statistics',
        ]);
    }
}
