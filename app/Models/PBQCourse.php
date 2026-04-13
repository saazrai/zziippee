<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class PBQCourse extends Pivot
{
    protected $table = 'pbq_course';

    protected $fillable = [
        'course_id',
        'pbq_id',
        'sort_order',
        'is_required',
        'assigned_at',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_required' => 'boolean',
        'assigned_at' => 'datetime',
    ];
}
