<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Seeder;
use Str;

class ProductTypeSeeder extends Seeder
{
     /**
       * Run the database seeds.
       */
    public function run(): void
      {
        DB::table('product_types')->insert([
              [
                  'name' => 'Study Notes',
                  'slug' => Str::slug('Study Notes'),
              ],
              [
                  'name' => 'Resources',
                  'slug' => Str::slug('Resources'),
              ],
              [
                  'name' => 'Videos',
                  'slug' => Str::slug('Videos'),
              ],
              [
                  'name' => 'Flashcards',
                  'slug' => Str::slug('Flashcards'),
              ],
              [
                  'name' => 'Activities',
                  'slug' => Str::slug('Activities'),
              ],
              [
                  'name' => 'Lesson Quiz',
                  'slug' => Str::slug('Lesson'),
              ],
              [
                  'name' => 'Domain Test',
                  'slug' => Str::slug('Domain'),
              ],
              [
                  'name' => 'Practice Exam',
                  'slug' => Str::slug('Exam'),
              ],
              [
                  'name' => 'PBQ',
                  'slug' => Str::slug('PBQ'),
              ],
          ]);
      }
}
