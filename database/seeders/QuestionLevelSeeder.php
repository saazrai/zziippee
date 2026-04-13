<?php

namespace Database\Seeders;

use App\Models\QuestionLevel;
use Illuminate\Database\Seeder;

class QuestionLevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $levels = [
            [
                'name' => 'Basic',
                'code' => 'L1',
                'description' => 'Easy - Fundamental concepts and straightforward questions requiring minimal cognitive processing. Focuses on recall and recognition of information.',
                'level' => 1,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Below Average',
                'code' => 'L2',
                'description' => 'Below Average - Moderately easy questions requiring application of basic principles and simple problem-solving. Students should understand core concepts.',
                'level' => 2,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Average',
                'code' => 'L3',
                'description' => 'Average - Standard difficulty requiring analysis and application of multiple concepts. Most students with adequate preparation should be able to answer.',
                'level' => 3,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Above Average',
                'code' => 'L4',
                'description' => 'Above Average - Difficult questions requiring complex analysis, synthesis of multiple concepts, and strategic problem-solving skills.',
                'level' => 4,
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Advanced',
                'code' => 'L5',
                'description' => 'Advanced - Challenging questions requiring critical evaluation, complex problem-solving, and deep understanding of interrelated concepts.',
                'level' => 5,
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Expert',
                'code' => 'L6',
                'description' => 'Expert - Very difficult questions requiring expert-level knowledge, complex synthesis, and the ability to handle nuanced, multi-faceted problems.',
                'level' => 6,
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($levels as $level) {
            QuestionLevel::create($level);
        }
    }
}
