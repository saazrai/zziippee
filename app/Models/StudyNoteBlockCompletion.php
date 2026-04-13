<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudyNoteBlockCompletion extends Model
{
    protected $fillable = [
        'user_id',
        'study_note_block_id',
        'is_completed',
        'completed_at',
        'completion_time',
        'is_correct',
        'selected_answer',
        'attempts',
        'view_count',
        'first_viewed_at',
        'last_viewed_at',
        'interaction_data',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'completed_at' => 'datetime',
        'completion_time' => 'decimal:2',
        'is_correct' => 'boolean',
        'selected_answer' => 'array',
        'attempts' => 'integer',
        'view_count' => 'integer',
        'first_viewed_at' => 'datetime',
        'last_viewed_at' => 'datetime',
        'interaction_data' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function studyNoteBlock(): BelongsTo
    {
        return $this->belongsTo(StudyNoteBlock::class);
    }

    public function markCompleted(array $data = []): void
    {
        $this->update([
            'is_completed' => true,
            'completed_at' => now(),
            'completion_time' => $data['completion_time'] ?? null,
            'is_correct' => $data['is_correct'] ?? null,
            'selected_answer' => $data['selected_answer'] ?? null,
            'interaction_data' => array_merge($this->interaction_data ?? [], $data),
        ]);
    }

    public function incrementAttempt(): void
    {
        $this->increment('attempts');
    }

    public function recordView(): void
    {
        $this->increment('view_count');
        $this->update([
            'first_viewed_at' => $this->first_viewed_at ?? now(),
            'last_viewed_at' => now(),
        ]);
    }

    public static function getOrCreateForUser(int $userId, int $blockId): self
    {
        return static::firstOrCreate([
            'user_id' => $userId,
            'study_note_block_id' => $blockId,
        ]);
    }

    public static function getCompletedBlockIds(int $userId, int $studyNoteId): array
    {
        return static::join('study_note_blocks', 'study_note_block_completions.study_note_block_id', '=', 'study_note_blocks.id')
            ->where('study_note_block_completions.user_id', $userId)
            ->where('study_note_blocks.study_note_id', $studyNoteId)
            ->where('study_note_block_completions.is_completed', true)
            ->pluck('study_note_blocks.id')
            ->toArray();
    }
}
