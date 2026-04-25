<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\QueriesDifficultyLevels;

/**
 * A structured block within a study note (text, quiz, flashcards, etc.).
 *
 * Each block carries a type, content (JSON), sort order, difficulty levels,
 * and Bloom's taxonomy level. Supports JSONB array containment queries
 * via the QueriesDifficultyLevels trait.
 */
class StudyNoteBlock extends Model
{
    use HasFactory, QueriesDifficultyLevels;
    protected $fillable = [
          'study_note_id',
          'type',
          'content',
          'sort_order',
          'is_active',
          'difficulty_levels',
      ];

    protected $casts = [
          'content' => 'array',
          'is_active' => 'boolean',
          'sort_order' => 'integer',
          'difficulty_levels' => 'array',
      ];

    /**
     * Cast content string to array, recursively decoding nested JSON in 'settings'.
     *
     * @param  mixed   $value  Raw attribute value
     * @return array<string, mixed>|null  Parsed content array
     */
    public function getContentAttribute($value)
      {
          $content = is_string($value) ? json_decode($value, true) : $value;

        if (isset($content['settings']) && is_string($content['settings'])) {
              $content['settings'] = json_decode($content['settings'], true) ?? [];
          }

        return $content;
      }

    /**
     * Encode content as JSON, recursively stringifying any nested JSON objects.
     *
     * @param  array<string, mixed>|string|null   $value  Content to encode
     */
    public function setContentAttribute($value)
      {
        if (is_array($value) && isset($value['settings'])) {
            if (is_string($value['settings'])) {
                  $value['settings'] = json_decode($value['settings'], true) ?? [];
              }
          }

          $this->attributes['content'] = json_encode($value);
      }

    public function studyNote(): \Illuminate\Database\Eloquent\Relations\BelongsTo
      {
        return $this->belongsTo(StudyNote::class);
      }

    public function completions(): HasMany
      {
        return $this->hasMany(StudyNoteBlockCompletion::class);
      }

    public function completionForUser(int $userId): \Illuminate\Database\Eloquent\Relations\HasOne
      {
        return $this->hasOne(StudyNoteBlockCompletion::class)->where('user_id', $userId);
      }

    /** Eloquent scope: only active blocks. */
    public function scopeActive($query)
      {
        return $query->where('is_active', true);
      }

    /** Eloquent scope: order blocks by sort_order ascending. */
    public function scopeOrdered($query)
      {
        return $query->orderBy('sort_order');
      }

    public function isQuiz(): bool
      {
        return $this->type === 'quiz';
      }

    public function hasDifficultyLevel(string $level): bool
      {
        return in_array($level, $this->difficulty_levels ?? []);
      }

    public function addDifficultyLevel(string $level): void
      {
          $levels = $this->difficulty_levels ?? [];
        if (! in_array($level, $levels)) {
              $levels[] = $level;
              $this->difficulty_levels = $levels;
          }
      }

    public function removeDifficultyLevel(string $level): void
      {
          $levels = $this->difficulty_levels ?? [];
          $this->difficulty_levels = array_values(array_filter($levels, fn ($l) => $l !== $level));
      }

}
