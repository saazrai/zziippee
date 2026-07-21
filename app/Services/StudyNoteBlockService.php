<?php

namespace App\Services;

use App\Models\StudyNote;
use App\Models\StudyNoteBlock;
use Illuminate\Support\Facades\DB;

class StudyNoteBlockService
{
    public function __construct() {}

    /** @param  array<string, mixed>  $payload */
    public function store(StudyNote $studyNote, array $payload): StudyNoteBlock
    {
        return DB::transaction(function () use ($studyNote, $payload) {
            $payload['study_note_id'] = $studyNote->id;
            $maxSortOrder = ($studyNote->blocks()->max('sort_order') ?? -1);

            if (! array_key_exists('sort_order', $payload) || $payload['sort_order'] === null) {
                $payload['sort_order'] = $maxSortOrder + 1;
            } else {
                $sortOrder = max(0, (int) $payload['sort_order']);
                $payload['sort_order'] = min($sortOrder, $maxSortOrder + 1);

                $studyNote->blocks()
                    ->where('sort_order', '>=', $payload['sort_order'])
                    ->increment('sort_order');
            }

            return StudyNoteBlock::create($payload);
        });
    }

    /** @param  array<string, mixed>  $payload */
    public function update(StudyNoteBlock $block, array $payload): StudyNoteBlock
    {
        $block->update($payload);

        return $block->refresh();
    }

    public function destroy(StudyNoteBlock $block): void
    {
        $block->delete();
    }

    /** @param  array<int, int>  $orderedIds */
    public function reorder(StudyNote $studyNote, array $orderedIds): void
    {
        DB::transaction(function () use ($studyNote, $orderedIds) {
            foreach ($orderedIds as $index => $blockId) {
                $studyNote->blocks()->whereKey($blockId)->update(['sort_order' => $index]);
            }
        });
    }

    public function duplicate(StudyNoteBlock $block): StudyNoteBlock
    {
        return DB::transaction(function () use ($block) {
            $targetSortOrder = ($block->sort_order ?? 0) + 1;
            $block->studyNote()
                ->first()
                ?->blocks()
                ->where('sort_order', '>=', $targetSortOrder)
                ->increment('sort_order');

            $copy = $block->replicate();
            $copy->sort_order = $targetSortOrder;
            $copy->save();

            return $copy;
        });
    }

    public function toggleVisibility(StudyNoteBlock $block): StudyNoteBlock
    {
        $block->update(['is_active' => ! $block->is_active]);

        return $block->refresh();
    }
}
