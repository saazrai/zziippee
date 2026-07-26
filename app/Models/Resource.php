<?php

namespace App\Models;

class Resource extends BaseModel
{
    protected $fillable = [
        'name',
        'type',
        'path',
        'size',
        'course_id',
    ];
}
