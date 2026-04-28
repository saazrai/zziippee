<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Product;
use App\Models\ProductPrice;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Pricing tiers by course code.
     * annual_price = price for 12-month annual plan
     */
    private array $pricingMap = [
        // ISC2 - Advanced
        'CISSP (2024)' => ['tier' => 'advanced'],
        'CCSP (2022)' => ['tier' => 'advanced'],
        'SSCP' => ['tier' => 'mid'],
        'CC' => ['tier' => 'entry'],

        // CompTIA
        'SY0-701' => ['tier' => 'entry'],
        'CS0-003' => ['tier' => 'mid'],
        'CAS-004' => ['tier' => 'advanced'],
        'PT0-002' => ['tier' => 'mid'],
        'NETPLUS' => ['tier' => 'entry'],

        // ISACA - All advanced/management level
        'CISM' => ['tier' => 'advanced'],
        'CISA' => ['tier' => 'advanced'],
        'CRISC' => ['tier' => 'advanced'],
        'CGEIT' => ['tier' => 'advanced'],
        'CDPSE' => ['tier' => 'mid'],

        // EC-Council
        '312-50' => ['tier' => 'advanced'],
        'CHFI' => ['tier' => 'advanced'],

    ];

    private array $tiers = [
        'entry' => ['annual' => 99.00, 'duration' => 12, 'discount_percent' => 100],
        'mid' => ['annual' => 99.00, 'duration' => 12, 'discount_percent' => 100],
        'advanced' => ['annual' => 99.00, 'duration' => 12, 'discount_percent' => 100],
    ];

    public function run(): void
    {
        $courses = Course::all()->keyBy('code');

        foreach ($this->pricingMap as $code => $config) {
            $course = $courses->get($code);
            if (! $course) {
                continue;
            }

            $tier = $this->tiers[$config['tier']];

            $product = Product::create([
                'course_id' => $course->id,
                'name' => $course->name.' Prep Course',
                'slug' => Str::slug($course->code.'-prep-course'),
                'short_description' => $this->shortDescription($course->code, $config['tier']),
                'description' => $course->description,
                'is_active' => true,
            ]);

            // CISSP-specific pricing: 1 month => $25, 6 months => $75, 12 months => $99
            if ($code === 'CISSP (2024)') {
                ProductPrice::create([
                    'product_id' => $product->id,
                    'currency_code' => 'USD',
                    'plan' => 'monthly',
                    'duration' => 1,
                    'price' => 25.00,
                    'discount_percent' => 100,
                    'is_active' => true,
                ]);

                ProductPrice::create([
                    'product_id' => $product->id,
                    'currency_code' => 'USD',
                    'plan' => '6-month',
                    'duration' => 6,
                    'price' => 75.00,
                    'discount_percent' => 100,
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
            } else {
                // Annual plan (12 months) for other courses
                ProductPrice::create([
                    'product_id' => $product->id,
                    'currency_code' => 'USD',
                    'plan' => 'annual',
                    'duration' => 12,
                    'price' => $tier['annual'],
                    'discount_percent' => $tier['discount_percent'],
                    'is_active' => true,
                ]);
            }
        }
    }

    private function shortDescription(string $code, string $tier): string
    {
        $levelLabel = match ($tier) {
            'entry' => 'entry-level',
            'mid' => 'intermediate',
            'advanced' => 'advanced',
            default => '',
        };

        return "Comprehensive {$levelLabel} {$code} exam preparation with practice questions, study notes, and performance-based questions.";
    }
}
