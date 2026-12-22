<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    protected $fillable = ['name', 'slug', 'sort_order', 'status'];

    public function categories()
    {
        return $this->hasMany(Category::class);
    }
}