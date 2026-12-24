<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    protected $fillable = [
        'name', 'slug', 'sort_order', 'status', 'show_in_navbar',
        'image', 'sub_title', 'show_on_home',
    ];

    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
}