<?php

namespace Database\Seeders;

use App\Models\DifficultyLevel;
use Illuminate\Database\Seeder;

class DifficultyLevelsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $levels = [
            [
                'name' => 'Very Easy',
                'description' => 'These questions are straightforward and typically require minimal analysis or application of knowledge. They often cover fundamental concepts that most candidates are expected to know well.',
                'difficulty_score' => 1,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Easy',
                'description' => 'These questions are relatively simple but may require a bit more thought or application of basic knowledge. They still focus on core concepts but might involve slightly more context or detail.',
                'difficulty_score' => 2,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Medium',
                'description' => 'These questions require a good understanding of the subject matter and the ability to apply knowledge to typical scenarios. They often involve intermediate-level concepts and require more detailed thinking.',
                'difficulty_score' => 3,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Hard',
                'description' => 'These questions are challenging and require a deep understanding of the subject matter. They often involve complex scenarios, detailed analysis, and the application of multiple concepts.',
                'difficulty_score' => 4,
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Very Hard',
                'description' => 'These questions are very challenging and require advanced knowledge and experience. They often involve intricate scenarios, critical thinking, and the integration of various advanced concepts.',
                'difficulty_score' => 5,
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($levels as $level) {
            DifficultyLevel::create($level);
        }
    }
}
