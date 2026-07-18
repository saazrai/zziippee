<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuestionImportError extends BaseModel
{
    protected $table = 'question_import_errors';

    protected $fillable = [
        'import_run_id',
        'row_number',
        'message',
    ];

    /**
     * @return BelongsTo<QuestionImportRun, $this>
     */
    public function importRun(): BelongsTo
    {
        return $this->belongsTo(QuestionImportRun::class, 'import_run_id');
    }
}
