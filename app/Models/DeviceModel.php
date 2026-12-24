<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceModel extends Model
{
    protected $fillable = ['device_brand_id', 'name', 'slug', 'series', 'image', 'status'];

    public function brand()
    {
        return $this->belongsTo(DeviceBrand::class, 'device_brand_id');
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'device_model_product');
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
}