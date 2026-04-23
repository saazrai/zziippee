<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AIProviderSetting extends Model
{
    protected $table = 'ai_provider_settings';

    protected $fillable = [
        'provider',
        'is_enabled',
        'is_default',
        'models',
        'task_models',
        'priority',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'is_default' => 'boolean',
        'models' => 'array',
        'task_models' => 'array',
        'priority' => 'integer',
    ];
}
