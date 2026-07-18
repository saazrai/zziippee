<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductPrice extends BaseModel
{
    protected $fillable = [
        'product_id',
        'currency_code',
        'plan',
        'duration',
        'price',
        'discount_percent',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount_percent' => 'integer',
        'duration' => 'integer',
        'is_active' => 'boolean',
    ];

    protected $appends = ['final_price'];

    public function getFinalPriceAttribute(): float
    {
        if ($this->discount_percent > 0) {
            return round((float) $this->price * (1 - $this->discount_percent / 100), 2);
        }

        return (float) $this->price;
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
