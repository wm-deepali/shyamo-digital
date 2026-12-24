<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceBrand extends Model
{
    protected $fillable = ['name', 'slug', 'logo', 'show_in_navbar', 'sort_order', 'status'];

    public function models()
    {
        return $this->hasMany(DeviceModel::class);
    }

    public function getLogoUrlAttribute()
    {
        return $this->logo
            ? asset('storage/' . $this->logo)
            : asset('assets/icon/mobile.svg');
    }
}