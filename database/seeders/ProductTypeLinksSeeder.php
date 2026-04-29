<?php

namespace Database\Seeders;

use App\Models\Product;
use DB;
use Illuminate\Database\Seeder;

class ProductTypeLinksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = Product::query()
            ->whereHas('course', function ($query) {
                $query->where('code', 'SY0-701');
            })
            ->get();

        foreach ($products as $product) {
            DB::table('product_product_type')->insertOrIgnore([
                'product_id' => $product->id,
                'product_type_id' => 8,
                'sort_order' => 8,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Practice Exam product type seeded for SY0-701 product.');
    }
}
