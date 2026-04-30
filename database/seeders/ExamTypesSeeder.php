<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExamTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $examTypes = [
            [
                'name' => 'Linear (Navigable)',
                'code' => 'linear_navigable',
                'description' => 'A full set of questions is pre-selected from a test bank for each exam form. The order may be randomized per user, but all candidates get the same coverage. Candidates can navigate freely between questions. Scoring is based on the total number of correct answers (raw score).',
                'configuration' => json_encode([
                    'policy' => [
                        'allow_skip' => true,
                        'allow_backtrack' => true,
                        'allow_mark_for_review' => true,
                        'allow_review_before_submit' => true,
                        'allow_review_after_submit' => true,
                    ],
                    'adaptive_questioning' => false,
                    'pre_selected_question_set' => true,
                    'navigation_allowed' => true,
                    'can_review_skip_questions' => true,
                    'scoring_basis' => 'raw_score_total_correct',
                    'question_selection_method' => 'pre_selected',
                    'difficulty_adaptation' => false,
                    'randomize_order' => true,
                    'allow_backtrack' => true,
                    'show_question_palette' => true,
                ]),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Linear (Sequential)',
                'code' => 'linear_sequential',
                'description' => 'Questions are selected one at a time from a test blueprint (LOFT-style). The full question set is not pre-selected—each question is dynamically pulled. You cannot navigate back or skip. Unlike CAT, the difficulty does not adapt to your performance. Everyone receives a test of equivalent difficulty, but with different questions.',
                'configuration' => json_encode([
                    'policy' => [
                        'allow_skip' => false,
                        'allow_backtrack' => false,
                        'allow_mark_for_review' => false,
                        'allow_review_before_submit' => false,
                        'allow_review_after_submit' => true,
                    ],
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
            ],
            [
                'name' => 'CAT (Computer Adaptive Testing)',
                'code' => 'cat',
                'description' => 'The exam adapts in real time based on how well you answer each question. If you get a question right, the next one is harder. If you get one wrong, the next one is easier. The algorithm estimates your ability and stops once it has enough evidence to determine whether you pass or fail.',
                'configuration' => json_encode([
                    'policy' => [
                        'allow_skip' => false,
                        'allow_backtrack' => false,
                        'allow_mark_for_review' => false,
                        'allow_review_before_submit' => false,
                        'allow_review_after_submit' => false,
                    ],
                    'adaptive_questioning' => true,
                    'pre_selected_question_set' => false,
                    'navigation_allowed' => false,
                    'can_review_skip_questions' => false,
                    'scoring_basis' => 'ability_estimate_irt',
                    'question_selection_method' => 'adaptive_irt',
                    'difficulty_adaptation' => true,
                    'randomize_order' => false,
                    'allow_backtrack' => false,
                    'show_question_palette' => false,
                    'irt_enabled' => true,
                    'stopping_criteria' => [
                        'min_questions' => 10,
                        'max_questions' => 50,
                        'precision_threshold' => 0.3,
                        'confidence_level' => 0.95,
                    ],
                ]),
                'is_active' => false, // Disabled for future implementation
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($examTypes as $examType) {
            DB::table('exam_types')->updateOrInsert(
                ['code' => $examType['code']],
                $examType
            );
        }
    }
}
