<?php

namespace Tests\Unit;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TestModel extends BaseModel
{
    use HasFactory;

    protected $table = 'test_models';

    protected $fillable = [
        'name',
        'slug',
        'is_active',
        'sort_order',
        'status',
    ];
}
