<?php

namespace App\Models;

use App\Enums\InventoryCourseStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $inventory_vendor_id
 * @property int|null $catalog_course_id
 * @property string $name
 * @property string $code
 * @property string $slug
 * @property string $spreadsheet_id
 * @property string|null $drive_folder_id
 * @property bool $is_active
 * @property InventoryCourseStatus $status
 * @property Carbon|null $last_course_scan_at
 * @property Carbon|null $last_worksheet_scan_at
 * @property Carbon|null $last_stats_scan_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class InventoryCourse extends BaseModel
{
    protected $fillable = [
        'inventory_vendor_id',
        'catalog_course_id',
        'name',
        'code',
        'slug',
        'spreadsheet_id',
        'drive_folder_id',
        'is_active',
        'status',
        'last_course_scan_at',
        'last_worksheet_scan_at',
        'last_stats_scan_at',
    ];

    /** @return BelongsTo<InventoryVendor, $this> */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(InventoryVendor::class);
    }

    /** @return BelongsTo<Course, $this> */
    public function catalogCourse(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'catalog_course_id');
    }

    /** @return HasMany<CourseScan, $this> */
    public function scans(): HasMany
    {
        return $this->hasMany(CourseScan::class);
    }

    /** @return HasMany<Worksheet, $this> */
    public function worksheets(): HasMany
    {
        return $this->hasMany(Worksheet::class);
    }

    public function resolveRouteBinding($value, $field = null)
    {
        if ($field) {
            return parent::resolveRouteBinding($value, $field);
        }

        return $this->where(function ($query) use ($value): void {
            if (is_numeric($value)) {
                $query->where('id', $value);
            } else {
                $query->where('slug', $value);
            }
        })->firstOrFail();
    }

    protected function casts(): array
    {
        return [
            ...parent::casts(),
            'is_active' => 'boolean',
            'status' => InventoryCourseStatus::class,
            'last_course_scan_at' => 'datetime',
            'last_worksheet_scan_at' => 'datetime',
            'last_stats_scan_at' => 'datetime',
        ];
    }
}
