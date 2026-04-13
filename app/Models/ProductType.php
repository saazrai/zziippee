<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Str;

class ProductType extends BaseModel
{
    use HasFactory;

    protected $fillable = [
         'name',
         'slug',
         'description',
         'is_active',
     ];

    protected $casts = [
         'is_active' => 'boolean',
     ];

    public function products()
     {
        return $this->belongsToMany(Product::class, 'product_product_type', 'product_type_id', 'product_id');
     }
}
