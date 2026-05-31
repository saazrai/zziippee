<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $id UUID primary key
 * @property int $user_id
 * @property int $course_id
 * @property bool $delete_missing
 * @property string $status queued | processing | completed | failed
 * @property int $total_rows
 * @property int $processed_rows
 * @property int $created_count
 * @property int $updated_count
 * @property int $deleted_count
 * @property int $error_count
 * @property int $progress 0–100
 * @property string|null $original_filename
 * @property string|null $stored_path
 * @property string|null $file_extension
 * @property string|null $message
 * @property Carbon|null $started_at
 * @property Carbon|null $completed_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection<int, CurriculumImportError> $errors
 */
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

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<Course, $this> */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /** @return HasMany<CurriculumImportError, $this> */
    public function errors(): HasMany
    {
        return $this->hasMany(CurriculumImportError::class, 'import_run_id');
    }
}
