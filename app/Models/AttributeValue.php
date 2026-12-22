<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

class AttributeValue extends Model
{
    protected $fillable = [
        'attribute_id',
        'value',
        'image',
        'hex_code',
        'slug',
        'meta_title',
        'meta_description',
        'sort_order',
        'status'
    ];

    public function attribute()
    {
        return $this->belongsTo(Attribute::class);
    }

    protected static function booted()
    {
        static::saved(fn() => Cache::forget('nav.attributes'));
        static::deleted(fn() => Cache::forget('nav.attributes'));
    }

}