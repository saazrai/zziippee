<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CurriculumImportRun extends BaseModel
{
    use HasUuids;

    protected $table = 'curriculum_import_runs';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'user_id',
        'course_id',
        'delete_missing',
        'status',
        'total_rows',
        'processed_rows',
        'created_count',
        'updated_count',
        'deleted_count',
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
        'delete_missing' => 'boolean',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function errors(): HasMany
    {
        return $this->hasMany(CurriculumImportError::class, 'import_run_id');
    }
}
