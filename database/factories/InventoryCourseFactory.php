<?php

namespace Database\Factories;

use App\Models\InventoryCourse;
use App\Models\InventoryVendor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InventoryCourse>
 */
class InventoryCourseFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = InventoryCourse::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'inventory_vendor_id' => InventoryVendor::factory(),
            'catalog_course_id' => null,
            'name' => fake()->unique()->words(3, true),
            'code' => fake()->unique()->lexify('????'),
            'slug' => str()->slug(fake()->unique()->words(2, true)),
            'spreadsheet_id' => fake()->uuid(),
            'drive_folder_id' => null,
            'is_active' => true,
            'status' => 'discovered',
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    public function scanned(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'scanned',
            'last_course_scan_at' => now(),
            'last_worksheet_scan_at' => now(),
            'last_stats_scan_at' => now(),
        ]);
    }

    public function linkedToCatalog(int $courseId): static
    {
        return $this->state(fn (array $attributes) => [
            'catalog_course_id' => $courseId,
        ]);
    }
}
