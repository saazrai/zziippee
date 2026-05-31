<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CurriculumImportError extends BaseModel
{
    protected $table = 'curriculum_import_errors';

    protected $fillable = [
        'import_run_id',
        'sheet_name',
        'row_number',
        'message',
    ];

    /** @return BelongsTo<CurriculumImportRun, $this> */
    public function run(): BelongsTo
    {
        return $this->belongsTo(CurriculumImportRun::class, 'import_run_id');
    }
}
