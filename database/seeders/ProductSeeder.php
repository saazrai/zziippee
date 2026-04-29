<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Product;
use App\Models\ProductPrice;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $course = Course::query()->where('code', 'SY0-701')->first();
        if (! $course) {
            return;
        }

        $product = Product::create([
            'course_id' => $course->id,
            'name' => $course->name.' Prep Course',
            'slug' => Str::slug($course->code.'-prep-course'),
            'short_description' => 'Comprehensive SY0-701 exam preparation with practice questions, study notes, and performance-based questions.',
            'description' => $course->description,
            'is_active' => true,
        ]);

        ProductPrice::create([
            'product_id' => $product->id,
            'currency_code' => 'USD',
            'plan' => 'annual',
            'duration' => 12,
            'price' => 99.00,
            'discount_percent' => 100,
            'is_active' => true,
        ]);
    }
}
