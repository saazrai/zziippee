<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ConceptImportRun extends BaseModel
{
    use HasUuids;

    protected $table = 'concept_import_runs';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'user_id',
        'course_id',
        'status',
        'total_rows',
        'processed_rows',
        'created_count',
        'updated_count',
        'error_count',
        'progress',
        'original_filename',
        'stored_path',
        'file_extension',
        'message',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Course, $this>
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * @return HasMany<ConceptImportError, $this>
     */
    public function errors(): HasMany
    {
        return $this->hasMany(ConceptImportError::class, 'import_run_id');
    }
}
