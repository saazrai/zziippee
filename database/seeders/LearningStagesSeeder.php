<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LearningStagesSeeder extends Seeder
{
    public function run(): void
    {
        $stages = [
            [
                'code' => 'foundation',
                'display_name' => 'Foundation',
                'stage_order' => 1,
                'min_score_to_advance' => 70,
                'color_hex' => '#3B82F6',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'intermediate',
                'display_name' => 'Intermediate',
                'stage_order' => 2,
                'min_score_to_advance' => 70,
                'color_hex' => '#F59E0B',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'mastery',
                'display_name' => 'Mastery',
                'stage_order' => 3,
                'min_score_to_advance' => 80,
                'color_hex' => '#10B981',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($stages as $stage) {
            DB::table('learning_stages')->updateOrInsert(
                ['code' => $stage['code']],
                $stage
            );
        }
    }
}
