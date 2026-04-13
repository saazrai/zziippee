<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Seeder;

class ExamSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the default exam type (Linear Sequential)
        $defaultExamType = DB::table('exam_types')->where('code', 'linear_sequential')->first();

        if (! $defaultExamType) {
            // If exam types haven't been seeded yet, create a fallback
            $defaultExamTypeId = DB::table('exam_types')->insertGetId([
                'name' => 'Linear (Sequential)',
                'code' => 'linear_sequential',
                'description' => 'Questions are selected one at a time from a test blueprint (LOFT-style). The full question set is not pre-selected—each question is dynamically pulled. You cannot navigate back or skip.',
                'configuration' => json_encode([
                    'adaptive_questioning' => false,
                    'pre_selected_question_set' => false,
                    'navigation_allowed' => false,
                    'can_review_skip_questions' => false,
                    'scoring_basis' => 'raw_score_total_correct',
                    'question_selection_method' => 'on_the_fly_by_blueprint',
                    'difficulty_adaptation' => false,
                    'randomize_order' => false,
                    'allow_backtrack' => false,
                    'show_question_palette' => false,
                    'loft_style' => true,
                ]),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $defaultExamTypeId = $defaultExamType->id;
        }

        DB::table('exam_settings')->insert([
            'course_id' => 1,
            'question_count' => 100,
            'duration_minutes' => 180,
            'passing_percentage' => 70,
            'exam_type_id' => $defaultExamTypeId,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
