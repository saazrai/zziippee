<?php

namespace Database\Seeders\StudyNotes;

use App\Models\LearningStage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

abstract class BaseStudyNoteSeeder extends Seeder
{
    protected $difficultyToStageMap = [
        'beginner' => 'foundation',
        'intermediate' => 'intermediate',
        'advanced' => 'mastery',
    ];

    protected function upsertStudyNoteBlock(array $block)
    {
        try {
            // Extract difficulty levels and remove from block array
            $difficultyLevels = json_decode($block['difficulty_levels'] ?? '["beginner"]', true);
            unset($block['difficulty_levels']);

            $existingBlock = DB::table('study_note_blocks')
                ->where('study_note_id', $block['study_note_id'])
                ->where('sort_order', $block['sort_order'])
                ->first();

            if ($existingBlock) {
                // Update existing block
                DB::table('study_note_blocks')
                    ->where('study_note_id', $block['study_note_id'])
                    ->where('sort_order', $block['sort_order'])
                    ->update([
                        'content' => $block['content'],
                        'type' => $block['type'],
                        'updated_at' => now(),
                    ]);
                $blockId = $existingBlock->id;
                $result = 'updated';
            } else {
                // Insert new block
                $blockId = DB::table('study_note_blocks')->insertGetId($block);
                $result = 'inserted';
            }

            // Sync learning stages
            $this->syncBlockStages($blockId, $difficultyLevels);

            return $result;
        } catch (\Exception $e) {
            $this->command->warn('  ✗ Failed to upsert block: '.$e->getMessage());

            return 'failed';
        }
    }

    protected function syncBlockStages($blockId, array $difficultyLevels)
    {
        // Get stage IDs
        $stageIds = [];
        foreach ($difficultyLevels as $difficulty) {
            if (isset($this->difficultyToStageMap[$difficulty])) {
                $stageCode = $this->difficultyToStageMap[$difficulty];
                $stage = LearningStage::where('code', $stageCode)->first();
                if ($stage) {
                    $stageIds[] = $stage->id;
                }
            }
        }

        // Delete existing relationships
        DB::table('study_note_block_stages')
            ->where('study_note_block_id', $blockId)
            ->delete();

        // Insert new relationships
        foreach ($stageIds as $stageId) {
            DB::table('study_note_block_stages')->insert([
                'study_note_block_id' => $blockId,
                'stage_id' => $stageId,
            ]);
        }
    }

    protected function upsertStudyNote(array $studyNote)
    {
        try {
            $existingStudyNote = DB::table('study_notes')
                ->where('study_note_id', $studyNote['id'])
                ->first();

            if ($existingStudyNote) {
                DB::table('study_notes')
                    ->where('study_note_id', $studyNote['id'])
                    ->update([
                        'topic_id' => $studyNote['topic_id'],
                        'title' => $studyNote['title'],
                        'content' => $studyNote['content'],
                        'updated_at' => now(),
                    ]);

                return 'updated';
            } else {
                DB::table('study_notes')->insert($studyNote);

                return 'inserted';
            }
        } catch (\Exception $e) {
            $this->command->warn('  ✗ Failed to upsert study note: '.$e->getMessage());

            return 'failed';
        }
    }

    protected function getTopicIdByCode(string $code): ?int
    {
        return DB::table('topics')->where('code', $code)->value('id');
    }

    protected function createStudyNote(int $topicId, string $title, string $description): string
    {
        $studyNoteData = [
            'topic_id' => $topicId,
            'title' => $title,
            'content' => json_encode([
                'description' => $description,
                'learning_objectives' => [],
                'prerequisites' => [],
            ]),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $existingStudyNote = DB::table('study_notes')
            ->where('topic_id', $topicId)
            ->first();

        if ($existingStudyNote) {
            DB::table('study_notes')
                ->where('study_note_id', $existingStudyNote->study_note_id)
                ->update([
                    'title' => $title,
                    'content' => $studyNoteData['content'],
                    'updated_at' => now(),
                ]);

            return $existingStudyNote->study_note_id;
        } else {
            return DB::table('study_notes')->insertGetId($studyNoteData, 'study_note_id');
        }
    }
}
