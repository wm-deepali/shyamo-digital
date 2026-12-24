<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeItem extends Model
{
    public const SECTIONS = [
        'brand' => ['name' => 'Our Brands', 'fields' => ['label', 'description', 'logo', 'button']],
        'deal' => ['name' => 'Deal Banner', 'fields' => ['label', 'description', 'button', 'coupon_code', 'badge', 'ends_at']],
        'lifestyle' => ['name' => 'Lifestyle', 'fields' => ['label', 'description', 'button']],
        'why' => ['name' => 'Why Goolie', 'fields' => ['description', 'badge']],
        'reel' => ['name' => 'Reels', 'fields' => ['description', 'video']],
        'point' => ['name' => 'Banner Points', 'fields' => []],
    ];

    protected $fillable = [
        'section', 'label', 'title', 'description', 'image', 'logo', 'video',
        'button_text', 'button_url', 'coupon_code', 'badge', 'ends_at', 'sort_order', 'status',
    ];

    protected $casts = ['status' => 'boolean', 'ends_at' => 'datetime'];

    public function scopeActive($q)
    {
        return $q->where('status', 1)->orderBy('sort_order')->orderBy('id');
    }

    public function fileUrl(string $field): ?string
    {
        return $this->$field ? asset('storage/' . $this->$field) : null;
    }
}