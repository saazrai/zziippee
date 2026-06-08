<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductTypeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('product_types')->upsert(
            [
                ['name' => 'Study Notes',   'slug' => 'study-notes'],
                ['name' => 'Resources',     'slug' => 'resources'],
                ['name' => 'Videos',        'slug' => 'videos'],
                ['name' => 'Flashcards',    'slug' => 'flashcards'],
                ['name' => 'Activities',    'slug' => 'activities'],
                ['name' => 'Practice Quiz', 'slug' => 'practice-quiz'],
                ['name' => 'Practice Exam', 'slug' => 'exam'],
                ['name' => 'PBQ',           'slug' => 'pbq'],
            ],
            ['slug'],   // unique key for conflict detection
            ['name'],   // columns to update on conflict
        );
    }
}
