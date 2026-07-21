<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudyNoteBlockCompletion extends Model
{
    protected $table = 'study_note_block_completions';

    protected $fillable = [
        'user_id',
        'study_note_block_id',
        'is_completed',
        'completed_at',
        'completion_time',
        'is_correct',
        'selected_answer',
        'attempts',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'completed_at' => 'datetime',
        'completion_time' => 'decimal:2',
        'is_correct' => 'boolean',
        'selected_answer' => 'array',
        'attempts' => 'integer',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<StudyNoteBlock, $this>
     */
    public function studyNoteBlock(): BelongsTo
    {
        return $this->belongsTo(StudyNoteBlock::class);
    }

    /** @param  array<string, mixed>  $data */
    public function markCompleted(array $data = []): void
    {
        $this->update([
            'is_completed' => true,
            'completed_at' => now(),
            'completion_time' => $data['completion_time'] ?? null,
            'is_correct' => $data['is_correct'] ?? null,
            'selected_answer' => $data['selected_answer'] ?? null,
        ]);
    }

    public function incrementAttempt(): void
    {
        $this->increment('attempts');
    }

    public static function getOrCreateForUser(int $userId, int $blockId): self
    {
        return static::firstOrCreate([
            'user_id' => $userId,
            'study_note_block_id' => $blockId,
        ]);
    }

    /** @return array<int, int> */
    public static function getCompletedBlockIds(int $userId, string $studyNoteId): array
    {
        return static::join('study_note_blocks', 'study_note_block_completions.study_note_block_id', '=', 'study_note_blocks.id')
            ->where('study_note_block_completions.user_id', $userId)
            ->where('study_note_blocks.id', $studyNoteId)
            ->where('study_note_block_completions.is_completed', true)
            ->pluck('study_note_blocks.id')
            ->toArray();
    }
}
