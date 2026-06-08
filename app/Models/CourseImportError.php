<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseImportError extends BaseModel
{
    protected $table = 'course_import_errors';

    protected $fillable = [
        'import_run_id',
        'row_number',
        'message',
    ];

    /** @return BelongsTo<CourseImportRun, $this> */
    public function run(): BelongsTo
    {
        return $this->belongsTo(CourseImportRun::class, 'import_run_id');
    }
}
