<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudyNoteBlock extends Model
{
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

    public function getContentAttribute($value)
     {
         $content = is_string($value) ? json_decode($value, true) : $value;

        if (isset($content['settings']) && is_string($content['settings'])) {
             $content['settings'] = json_decode($content['settings'], true) ?? [];
         }

        return $content;
     }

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

    public function scopeActive($query)
     {
        return $query->where('is_active', true);
     }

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

    public function scopeForDifficultyLevel($query, string|array $levels)
     {
         $levels = is_array($levels) ? $levels : [$levels];

        return $query->whereRaw(
             'difficulty_levels ?| array['.implode(',', array_map(fn ($l) => "'$l'", $levels)).']'
         );
     }

    public function scopeForAllDifficultyLevels($query, array $levels)
     {
        return $query->whereRaw(
             'difficulty_levels @> ?',
             [json_encode($levels)]
         );
     }
}
