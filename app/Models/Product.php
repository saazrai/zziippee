<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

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
        'duration_days',
        'access_type',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'starts_at' => 'date',
        'ends_at' => 'date',
        'duration_days' => 'integer',
        'access_type' => 'string',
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

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function prices(): HasMany
    {
        return $this->hasMany(ProductPrice::class);
    }

    public function activePrices(): HasMany
    {
        return $this->hasMany(ProductPrice::class)->where('is_active', true);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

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

    public function productTypes(): BelongsToMany
    {
        return $this->belongsToMany(ProductType::class, 'product_product_type', 'product_id', 'product_type_id')
            ->withPivot('sort_order')
            ->orderByPivot('sort_order', 'asc')
            ->orderBy('name', 'asc');
    }
}
