<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ability extends BaseModel
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'domain_id',
        'score',
        'questions_answered',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'score' => 'decimal:4',
        'questions_answered' => 'integer',
    ];

    /**
     * Get the user that owns the ability.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
