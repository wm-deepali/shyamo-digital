<?php

namespace App\Models;

use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Model;

class GiftingOccasion extends Model
{
    protected $fillable = [
        'title',
        'old_id',
        'sub_title',
        'short_description',
        'slug',
        'meta_title',
        'meta_description',
        'image',
        'icon',
        'status'
    ];


    protected static function booted()
    {
        static::saved(function () {
            Cache::forget('menu.occasions');
            Cache::forget('nav.occasions'); });
        static::deleted(function () {
            Cache::forget('menu.occasions');
            Cache::forget('nav.occasions'); });
    }

    // 🔥 Products linked
    public function products()
    {
        return $this->belongsToMany(
            Product::class,
            'occasion_product',
            'occasion_id',
            'product_id'
        );
    }
}