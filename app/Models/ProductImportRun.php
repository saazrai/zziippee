<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductImportRun extends BaseModel
{
    use HasUuids;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $table = 'product_import_runs';

    protected $fillable = [
        'id',
        'user_id',
        'status',
        'total_rows',
        'processed_rows',
        'created_count',
        'updated_count',
        'price_created_count',
        'price_updated_count',
        'type_synced_count',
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

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<ProductImportError, $this>
     */
    public function errors(): HasMany
    {
        return $this->hasMany(ProductImportError::class, 'import_run_id');
    }
}
