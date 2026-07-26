<?php

namespace App\Models;

class Flashcard extends BaseModel
{
    protected $fillable = [
        'question',
        'answer',
        'lesson_id',
    ];
}
