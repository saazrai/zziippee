<?php

namespace App\Traits;

use App\Models\Question;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait HasQuestions
{
    public function questions(): MorphToMany
    {
        return $this->morphToMany(Question::class, 'questionable')
            ->withTimestamps();
    }
}
