<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceModel extends Model
{
    protected $fillable = ['device_brand_id', 'name', 'slug', 'status'];

    public function brand()
    {
        return $this->belongsTo(DeviceBrand::class, 'device_brand_id');
    }
}