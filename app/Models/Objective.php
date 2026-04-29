<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Objective extends BaseModel
{
    protected $table = 'objectives';

    protected $fillable = [
        'domain_id',
        'number',
        'code',
        'name',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function domain(): BelongsTo
    {
        return $this->belongsTo(Domain::class);
    }
}
