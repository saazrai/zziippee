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
 * @property string $status queued | processing | completed | failed
 * @property int $total_rows
 * @property int $processed_rows
 * @property int $created_count
 * @property int $updated_count
 * @property int $error_count
 * @property int $progress 0–100
 * @property string|null $original_filename
 * @property string|null $stored_path
 * @property string|null $message
 * @property Carbon|null $started_at
 * @property Carbon|null $completed_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection<int, ProductTypeImportError> $errors
 */
class ProductTypeImportRun extends BaseModel
{
    use HasUuids;

    protected $table = 'product_type_import_runs';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'user_id',
        'status',
        'total_rows',
        'processed_rows',
        'created_count',
        'updated_count',
        'error_count',
        'progress',
        'original_filename',
        'stored_path',
        'message',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<ProductTypeImportError, $this> */
    public function errors(): HasMany
    {
        return $this->hasMany(ProductTypeImportError::class, 'import_run_id');
    }
}
