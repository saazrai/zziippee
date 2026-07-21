<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Usage extends Model
{
    /** @use HasFactory<Factory<static>> */
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    /**
     * Get questions associated with this usage.
     *
     * @return MorphToMany<Question, $this>
     */
    public function questions(): MorphToMany
    {
        return $this->morphedByMany(Question::class, 'usageable');
    }

    /**
     * Get PBQs associated with this usage.
     *
     * @return MorphToMany<PBQ, $this>
     */
    public function pbqs(): MorphToMany
    {
        return $this->morphedByMany(PBQ::class, 'usageable');
    }

    /**
     * Get study notes associated with this usage.
     *
     * @return MorphToMany<StudyNote, $this>
     */
    public function studyNotes(): MorphToMany
    {
        return $this->morphedByMany(StudyNote::class, 'usageable');
    }
}
