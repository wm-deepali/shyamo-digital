<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Attribute extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'type',
        'has_values',
        'status',
        'show_in_navbar', // added
    ];

    protected $casts = [
        'has_values' => 'boolean',
        'status' => 'boolean',
        'show_in_navbar' => 'boolean', // added
    ];

    public function values()
    {
        return $this->hasMany(AttributeValue::class);
    }

    public function categoryAttributes()
    {
        return $this->hasMany(CategoryAttribute::class);
    }

    protected static function booted()
    {
        static::saved(fn() => Cache::forget('nav.attributes'));
        static::deleted(fn() => Cache::forget('nav.attributes'));
    }
}