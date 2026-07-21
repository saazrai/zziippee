<?php

namespace App\Models;

use Database\Factories\QuestionTypeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class QuestionType extends BaseModel
{
    /** @use HasFactory<QuestionTypeFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'description',
        'is_active',
    ];
}
