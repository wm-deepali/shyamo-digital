<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    protected $fillable = ['name', 'slug', 'sort_order', 'status', 'show_in_navbar'];

    public function categories()
    {
        return $this->hasMany(Category::class);
    }
}