<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StudyNoteBlock;
use App\Models\StudyNoteBlockCompletion;
use App\Models\User;

class StudyNoteInteractionService
{
    /**
     * @param  array{action: string, completion_time?: numeric|null, selected_options?: array<int, string>|null}  $data
     * @return array{status: string, is_correct?: bool}
     */
    public function track(User $user, Product $product, StudyNoteBlock $block, array $data): array
    {
        $courseId = $block->studyNote?->topic?->domain?->course_id;
        if (! $block->studyNote || (int) $courseId !== (int) $product->course_id) {
            return ['status' => 'ok'];
        }

        $completion = StudyNoteBlockCompletion::getOrCreateForUser($user->id, $block->id);
        if ($data['action'] === 'answer') {
            $isCorrect = $this->isCorrect($block, $data['selected_options'] ?? []);
            $completion->markCompleted([
                'is_completed' => true,
                'is_correct' => $isCorrect,
                'selected_answer' => $data['selected_options'] ?? null,
                'completion_time' => $data['completion_time'] ?? null,
            ]);

            return ['status' => 'ok', 'is_correct' => $isCorrect];
        }

        $completion->update([
            'is_completed' => true,
            'completed_at' => now(),
            'completion_time' => $data['completion_time'] ?? $completion->completion_time,
        ]);

        return ['status' => 'ok'];
    }

    /** @param array<int, string> $selected */
    private function isCorrect(StudyNoteBlock $block, array $selected): bool
    {
        if ($block->type !== 'quiz' || ! is_array($block->content ?? null)) {
            return false;
        }

        $correct = $block->content['questions'][0]['correct_options'] ?? [];

        return is_array($correct) && $correct !== []
            && collect($selected)->every(fn ($option) => in_array($option, $correct, true))
            && count($selected) === count($correct);
    }
}
