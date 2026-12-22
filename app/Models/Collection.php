<?php

namespace App\Models;

use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Model;

class Collection extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'meta_title',
        'meta_description',
        'code',
        'status',
        'sort_order',
        'show_in_navbar'
    ];

    protected $casts = [
        'show_in_navbar' => 'boolean',
    ];


    protected static function booted()
    {
        static::saved(function () {
            Cache::forget('menu.collections');
            Cache::forget('nav.collections'); });
        static::deleted(function () {
            Cache::forget('menu.collections');
            Cache::forget('nav.collections'); });
    }

    public function products()
    {
        return $this->belongsToMany(
            Product::class,
            'collection_product',
            'collection_id',
            'product_id'
        );
    }
}