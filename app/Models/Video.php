<?php

namespace App\Models;

class Video extends BaseModel
{
    protected $fillable = [
        'title',
        'path',
        'sort_order',
        'duration',
        'lesson_id',
    ];
}
