<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorImportError extends BaseModel
{
    protected $table = 'vendor_import_errors';

    protected $fillable = [
        'import_run_id',
        'row_number',
        'message',
    ];

    /** @return BelongsTo<VendorImportRun, $this> */
    public function run(): BelongsTo
    {
        return $this->belongsTo(VendorImportRun::class, 'import_run_id');
    }
}
