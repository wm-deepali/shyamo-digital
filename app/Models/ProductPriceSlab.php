<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductPriceSlab extends Model
{
    protected $fillable = ['product_id', 'variant_id', 'min_qty', 'max_qty', 'price'];

    protected $casts = ['price' => 'decimal:2'];
}
