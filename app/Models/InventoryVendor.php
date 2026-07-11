<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property string $code
 * @property string $slug
 * @property string $drive_folder_id
 * @property bool $is_active
 * @property Carbon|null $last_inventory_scan_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class InventoryVendor extends BaseModel
{
    protected $fillable = [
        'name',
        'code',
        'slug',
        'drive_folder_id',
        'is_active',
        'last_inventory_scan_at',
    ];

    /** @return HasMany<InventoryCourse, $this> */
    public function courses(): HasMany
    {
        return $this->hasMany(InventoryCourse::class);
    }

    protected function casts(): array
    {
        return [
            ...parent::casts(),
            'is_active' => 'boolean',
            'last_inventory_scan_at' => 'datetime',
        ];
    }
}
