<?php

namespace Tests\Unit;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property-read string $name
 * @property-read bool $is_active
 */
class TestModel extends BaseModel
{
    /** @use HasFactory<Factory<static>> */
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
