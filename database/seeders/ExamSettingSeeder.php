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
        $examTypeIds = DB::table('exam_types')
            ->whereIn('code', ['linear_navigable', 'linear_sequential', 'cat'])
            ->pluck('id', 'code');

        $linearNavigableTypeId = $examTypeIds['linear_navigable'] ?? null;
        $linearSequentialTypeId = $examTypeIds['linear_sequential'] ?? null;
        $catTypeId = $examTypeIds['cat'] ?? null;

        // Fallback if exam types weren't seeded yet.
        if (! $linearNavigableTypeId) {
            $linearNavigableTypeId = DB::table('exam_types')->insertGetId([
                'name' => 'Linear (Navigable)',
                'code' => 'linear_navigable',
                'description' => 'A full set of questions is pre-selected and candidates can navigate freely, skip, and review before final submission.',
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
                    'allow_backtrack' => true,
                    'show_question_palette' => true,
                ]),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        if (! $linearSequentialTypeId) {
            $linearSequentialTypeId = DB::table('exam_types')->insertGetId([
                'name' => 'Linear (Sequential)',
                'code' => 'linear_sequential',
                'description' => 'Questions are selected one at a time with no backtracking or skip.',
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
                    'allow_backtrack' => false,
                    'show_question_palette' => false,
                ]),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $courseIdsByCode = DB::table('courses')
            ->whereIn('code', ['SY0-701', 'CS0-003', 'PT0-002', 'CAS-004', 'CISSP (2024)', 'CCSP (2022)', 'SSCP'])
            ->pluck('id', 'code');

        $settings = [];

        // CompTIA-style practice flow: navigable, skip + review enabled.
        foreach (['SY0-701', 'CS0-003', 'PT0-002', 'CAS-004'] as $courseCode) {
            $courseId = $courseIdsByCode[$courseCode] ?? null;
            if (! $courseId) {
                continue;
            }
            $settings[] = [
                'course_id' => $courseId,
                'exam_type_id' => $linearNavigableTypeId,
                'question_count' => 100,
                'duration_minutes' => 180,
                'passing_percentage' => 70,
                'max_attempts' => 3,
                'cooldown_minutes' => 0,
                'randomize_questions' => true,
                'randomize_answers' => true,
                'show_results' => true,
                'show_correct_answers' => false,
                'allow_review' => true,
                'policy_overrides' => json_encode([]),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // ISC2-style locked flow: no skip/backtrack/review-before-submit.
        $isc2TypeId = $catTypeId ?: $linearSequentialTypeId;
        foreach (['CISSP (2024)', 'CCSP (2022)', 'SSCP'] as $courseCode) {
            $courseId = $courseIdsByCode[$courseCode] ?? null;
            if (! $courseId) {
                continue;
            }
            $settings[] = [
                'course_id' => $courseId,
                'exam_type_id' => $isc2TypeId,
                'question_count' => 125,
                'duration_minutes' => 180,
                'passing_percentage' => 70,
                'max_attempts' => 3,
                'cooldown_minutes' => 0,
                'randomize_questions' => true,
                'randomize_answers' => true,
                'show_results' => true,
                'show_correct_answers' => false,
                'allow_review' => false,
                'policy_overrides' => json_encode([
                    'allow_skip' => false,
                    'allow_backtrack' => false,
                    'allow_mark_for_review' => false,
                    'allow_review_before_submit' => false,
                ]),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        foreach ($settings as $setting) {
            DB::table('exam_settings')->updateOrInsert(
                [
                    'course_id' => $setting['course_id'],
                    'exam_type_id' => $setting['exam_type_id'],
                ],
                $setting
            );
        }
    }
}
