<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property string $import_run_id
 * @property int|null $row_number
 * @property string $message
 * @property-read ProductTypeImportRun $run
 */
class ProductTypeImportError extends BaseModel
{
    protected $table = 'product_type_import_errors';

    protected $fillable = [
        'import_run_id',
        'row_number',
        'message',
    ];

    /** @return BelongsTo<ProductTypeImportRun, $this> */
    public function run(): BelongsTo
    {
        return $this->belongsTo(ProductTypeImportRun::class, 'import_run_id');
    }
}
