<?php

namespace App\Models;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read int $sales_count
 * @property-read string $revenue
 * @property-read string|null $access_type
 */
class Product extends BaseModel
{
    use SoftDeletes;

    protected $fillable = [
        'course_id',
        'name',
        'slug',
        'short_description',
        'description',
        'starts_at',
        'ends_at',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'starts_at' => 'date',
        'ends_at' => 'date',
    ];

    protected $appends = ['status'];

    public function getStatusAttribute(): string
    {
        $today = now()->toDateString();

        if ($this->starts_at && $today < $this->starts_at->toDateString()) {
            return 'coming_soon';
        }

        if ($this->ends_at && $today > $this->ends_at->toDateString()) {
            return 'closed';
        }

        return 'available';
    }

    /**
     * @return BelongsTo<Course, $this>
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function resolveChildRouteBinding($childType, $value, $field)
    {
        if ($childType === 'domain') {
            $column = is_numeric($value) ? 'id' : 'slug';

            return Domain::where('course_id', $this->course_id)
                ->where($column, $value)
                ->firstOrFail();
        }

        if ($childType === 'objective') {
            $column = is_numeric($value) ? 'id' : 'slug';

            return Objective::whereHas('domain', fn ($q) => $q->where('course_id', $this->course_id))
                ->where($column, $value)
                ->firstOrFail();
        }

        if ($childType === 'examSetting') {
            if (! is_numeric($value)) {
                throw (new ModelNotFoundException)->setModel(ExamSetting::class);
            }

            return ExamSetting::where('course_id', $this->course_id)
                ->where('id', (int) $value)
                ->firstOrFail();
        }

        return parent::resolveChildRouteBinding($childType, $value, $field);
    }

    /**
     * @return HasMany<ProductPrice, $this>
     */
    public function prices(): HasMany
    {
        return $this->hasMany(ProductPrice::class);
    }

    /**
     * @return HasMany<ProductPrice, $this>
     */
    public function activePrices(): HasMany
    {
        return $this->hasMany(ProductPrice::class)->where('is_active', true);
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * @return HasMany<Enrollment, $this>
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Get the lowest active price for a given currency.
     * DEPRECATED: Use explicit product_price_id instead.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function lowestPrice(string $currency = 'USD'): ?ProductPrice
    {
        return $this->activePrices()
            ->where('currency_code', $currency)
            ->orderBy('price')
            ->first();
    }

    /**
     * @return BelongsToMany<ProductType, $this>
     */
    public function productTypes(): BelongsToMany
    {
        return $this->belongsToMany(ProductType::class, 'product_product_type', 'product_id', 'product_type_id')
            ->withPivot('sort_order')
            ->orderByPivot('sort_order', 'asc')
            ->orderBy('name', 'asc');
    }
}
