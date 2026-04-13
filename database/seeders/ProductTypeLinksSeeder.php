<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductType;
use DB;
use Illuminate\Database\Seeder;

class ProductTypeLinksSeeder extends Seeder
{
     /**
      * Run the database seeds.
      */
    public function run(): void
      {
         $products = Product::all();
         $productTypes = ProductType::all();

         // Define which types should be linked to all products and their sort order
         // Order: Lesson Quiz -> Domain Test -> Study Notes -> Flashcards -> Videos -> Resources -> Activities -> Exam
         $typeMapping = [
             'lesson' => 1,           // Lesson Quiz
             'domain' => 2,           // Domain Test
             'study-notes' => 3,      // Study Notes
             'flashcards' => 4,       // Flashcards
             'videos' => 5,           // Videos
             'resources' => 6,        // Resources
             'activities' => 7,       // Activities
             'exam' => 8,             // Practice Exam
         ];

         foreach ($products as $product) {
             foreach ($productTypes as $type) {
                 if (isset($typeMapping[$type->slug]) && $typeMapping[$type->slug]) {
                     DB::table('product_product_type')->insertOrIgnore([
                          'product_id' => $product->id,
                          'product_type_id' => $type->id,
                          'sort_order' => $typeMapping[$type->slug],
                          'created_at' => now(),
                          'updated_at' => now(),
                      ]);
                 }
             }
         }

         $this->command->info('Product type links seeded for all products!');
      }
}
