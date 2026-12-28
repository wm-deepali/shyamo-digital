<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceCentre extends Model
{
    protected $fillable = ['state_id', 'city_id', 'title', 'address', 'pincode', 'map_url', 'status'];

    protected $casts = ['status' => 'boolean'];

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }
}
