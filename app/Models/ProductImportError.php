<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductImportError extends BaseModel
{
    protected $table = 'product_import_errors';

    protected $fillable = [
        'import_run_id',
        'row_number',
        'message',
    ];

    /**
     * @return BelongsTo<ProductImportRun, $this>
     */
    public function run(): BelongsTo
    {
        return $this->belongsTo(ProductImportRun::class, 'import_run_id');
    }
}
