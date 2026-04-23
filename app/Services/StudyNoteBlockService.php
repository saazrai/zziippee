<?php

namespace App\Services;

use App\Models\StudyNote;
use App\Models\StudyNoteBlock;
use App\Support\AI\AIResponseValidator;
use App\Support\AI\PromptBuilder;
use Illuminate\Support\Facades\DB;

class StudyNoteBlockService
{
    public function __construct(
        protected readonly AIService $aiService,
        protected readonly PromptBuilder $promptBuilder,
        protected readonly AIResponseValidator $validator,
    ) {}

    public function store(StudyNote $studyNote, array $payload): StudyNoteBlock
    {
        return DB::transaction(function () use ($studyNote, $payload) {
            $payload['study_note_id'] = $studyNote->study_note_id;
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

    public function update(StudyNoteBlock $block, array $payload): StudyNoteBlock
    {
        $block->update($payload);

        return $block->refresh();
    }

    public function destroy(StudyNoteBlock $block): void
    {
        $block->delete();
    }

    public function reorder(StudyNote $studyNote, array $orderedIds): void
    {
        DB::transaction(function () use ($studyNote, $orderedIds) {
            foreach ($orderedIds as $index => $blockId) {
                $studyNote->blocks()->whereKey($blockId)->update(['sort_order' => $index]);
            }
        });
    }

    public function regenerate(StudyNoteBlock $block, StudyNote $studyNote): StudyNoteBlock
    {
        $studyNote->loadMissing('topic.domain.course');
        $courseName = $studyNote->topic?->domain?->course?->name ?? 'Unknown Course';
        $domainName = $studyNote->topic?->domain?->name ?? '';

        $prompt = $this->promptBuilder->buildBlockRegenerationPrompt($block->toArray(), [
            'course_name' => $courseName,
            'domain' => $domainName,
            'topic' => $studyNote->title,
            'level' => $studyNote->level,
        ]);
        $raw = $this->aiService->run('regenerate', $prompt, null, null, [
            'json_mode' => true,
            'max_tokens' => 2048,
            // Encourage meaningful variation for single-block regeneration.
            'temperature' => 1.0,
        ]);
        $parsed = $this->validator->parse($raw);
        if ($block->type === 'text') {
            $this->validator->validateRegeneratedTextBlock($parsed);
        }
        $content = $parsed['content'] ?? data_get($parsed, 'blocks.0.content');

        if (is_array($content)) {
            $updates = ['content' => $content];
            if (isset($parsed['difficulty_levels']) && is_array($parsed['difficulty_levels'])) {
                $updates['difficulty_levels'] = $parsed['difficulty_levels'];
            }
            if (isset($parsed['type']) && is_string($parsed['type'])) {
                $updates['type'] = $parsed['type'];
            }
            $block->update($updates);
        }

        return $block->refresh();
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
        $block->update(['is_visible' => ! $block->is_visible]);

        return $block->refresh();
    }
}
