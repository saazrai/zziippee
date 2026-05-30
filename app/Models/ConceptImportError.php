<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConceptImportError extends BaseModel
{
    protected $table = 'concept_import_errors';

    protected $fillable = [
          'import_run_id',
          'row_number',
          'message',
      ];

    public function importRun(): BelongsTo
      {
        return $this->belongsTo(ConceptImportRun::class, 'import_run_id');
      }
}
