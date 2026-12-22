<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;

class Category extends Model
{
    use SoftDeletes;

    public const NAV_CACHE_KEY = 'nav.categories';

    public const SHIPPING_WEIGHT    = 'weight';
    public const SHIPPING_DIMENSION = 'dimension';
    public const SHIPPING_PCS       = 'pcs';

    protected $fillable = [
        'tax_class_id',      // default GST for products (can be changed on product)
        'group_id',          // e.g. Mobile Accessories; null for LED TV
        'name',
        'slug',
        'parent_id',
        'sub_title',         // short line shown on category card
        'meta_title',
        'meta_description',
        'image',
        'size_chart',
        'shipping_type',
        'sort_order',
        'is_popular',
        'status',
        'added_by',
        'is_featured',
        'show_in_navbar',
    ];

    protected static function booted()
    {
        // A sub category inherits the group of its parent.
        static::saving(function (Category $category) {
            if ($category->parent_id) {
                $category->group_id = static::withTrashed()
                    ->whereKey($category->parent_id)
                    ->value('group_id');
            }
        });

        static::saved(function (Category $category) {
            if ($category->wasChanged('group_id') && is_null($category->parent_id)) {
                static::withTrashed()->where('parent_id', $category->id)
                    ->update(['group_id' => $category->group_id]);
            }
            Cache::forget(static::NAV_CACHE_KEY);
        });

        static::deleted(fn () => Cache::forget(static::NAV_CACHE_KEY));
        static::restored(fn () => Cache::forget(static::NAV_CACHE_KEY));
    }

    // Categories shown directly in the main menu
    public static function navCategories()
    {
        return Cache::rememberForever(static::NAV_CACHE_KEY, fn () => static::active()
            ->where('show_in_navbar', 1)
            ->ordered()
            ->get());
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function categoryAttributes()
    {
        return $this->hasMany(CategoryAttribute::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }

    public function subCategoryProducts()
    {
        return $this->hasMany(Product::class, 'subcategory_id');
    }

    public function taxClass()
    {
        return $this->belongsTo(TaxClass::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeParents($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeSubCategories($query)
    {
        return $query->whereNotNull('parent_id');
    }

    public function scopePopular($query)
    {
        return $query->where('is_popular', 1);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function getImageUrlAttribute()
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : asset('assets/images/home/cat1.jpg');
    }

    public function getProductsTotalAttribute()
    {
        return (int) ($this->products_count ?? 0) + (int) ($this->sub_category_products_count ?? 0);
    }
}