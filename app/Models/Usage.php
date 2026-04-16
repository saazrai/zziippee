<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphedByMany;

class Usage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    /**
     * Get questions associated with this usage.
     */
    public function questions(): MorphedByMany
    {
        return $this->morphedByMany(Question::class, 'usageable');
    }

    /**
     * Get PBQs associated with this usage.
     */
    public function pbqs(): MorphedByMany
    {
        return $this->morphedByMany(Pbq::class, 'usageable');
    }

    /**
     * Get study notes associated with this usage.
     */
    public function studyNotes(): MorphedByMany
    {
        return $this->morphedByMany(StudyNote::class, 'usageable');
    }
}
