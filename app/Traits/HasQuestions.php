<?php

namespace App\Traits;

use App\Models\Question;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait HasQuestions
{
    /** @return MorphToMany<Question, $this> */
    public function questions(): MorphToMany
    {
        return $this->morphToMany(Question::class, 'questionable')
            ->withTimestamps();
    }
}
