<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'tax_class_id',
        'category_id',
        'subcategory_id',

        'name',
        'slug',
        'sku',

        'short_description',
        'description',
        'inclusions',
        'size_fit',          // "What's in the Box"
        'care_instructions', // "Warranty"
        'shipping_delivery',
        'returns_exchange',
        'compatibility_guide',

        'price_type',        // single | slab
        'mrp',
        'discount_type',
        'discount',
        'price',

        'stock',
        'min_qty',
        'delivery_time',

        'weight',            // grams
        'length',            // cm
        'width',
        'height',

        'meta_title',
        'meta_description',

        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
        'weight' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(Category::class, 'subcategory_id');
    }

    public function taxClass()
    {
        return $this->belongsTo(TaxClass::class);
    }

    public function priceSlabs()
    {
        return $this->hasMany(ProductPriceSlab::class)->orderBy('min_qty');
    }

    public function deviceBrands()
    {
        return $this->belongsToMany(DeviceBrand::class, 'device_brand_product');
    }

    public function deviceModels()
    {
        return $this->belongsToMany(DeviceModel::class, 'device_model_product');
    }

    public function attributeValues()
    {
        return $this->hasMany(ProductAttributeValue::class);
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function videos()
    {
        return $this->hasMany(ProductVideo::class);
    }

    public function addons()
    {
        return $this->hasMany(ProductAddon::class);
    }

    public function occasions()
    {
        return $this->belongsToMany(GiftingOccasion::class, 'occasion_product', 'product_id', 'occasion_id');
    }

    public function collections()
    {
        return $this->belongsToMany(Collection::class, 'collection_product', 'product_id', 'collection_id');
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }

    public function approvedReviews()
    {
        return $this->hasMany(ProductReview::class)->where('status', 'approved');
    }

    public function orderDetails()
    {
        return $this->hasMany(OrderItem::class, 'product_id');
    }

    /*
    |--------------------------------------------------------------------------
    | PRICING
    |--------------------------------------------------------------------------
    */

    // use in cart and checkout; $qty = total quantity of this product
    public function unitPriceFor(int $qty): float
    {
        if ($this->price_type !== 'slab') {
            return (float) $this->price;
        }

        $slab = $this->priceSlabs
            ->whereNull('variant_id')
            ->where('min_qty', '<=', $qty)
            ->sortByDesc('min_qty')
            ->first();

        return (float) ($slab->price ?? $this->price);
    }

    public function getDiscountPercentAttribute(): int
    {
        return $this->mrp > $this->price
            ? (int) round((($this->mrp - $this->price) / $this->mrp) * 100)
            : 0;
    }

    /*
    |--------------------------------------------------------------------------
    | IMAGES / TEXT
    |--------------------------------------------------------------------------
    */

    // thumb for grids, full image for older rows without a thumb
    public function getDisplayImageAttribute()
    {
        $img = $this->images->firstWhere('is_default', 1) ?? $this->images->first();

        return $img
            ? asset('storage/' . ($img->thumb ?? $img->image))
            : asset('assets/images/home/cat1.jpg');
    }

    public function getHoverImageAttribute(): ?string
    {
        $default = $this->images->firstWhere('is_default', 1) ?? $this->images->first();
        $second = $this->images->first(fn($i) => $i->id !== $default?->id);

        return $second ? asset('storage/' . ($second->thumb ?? $second->image)) : null;
    }

    public function getInclusionListAttribute(): array
    {
        return array_values(array_filter(array_map(
            'trim',
            preg_split('/\r\n|\r|\n/', strip_tags((string) $this->inclusions))
        )));
    }

    /*
    |--------------------------------------------------------------------------
    | CARDS
    |--------------------------------------------------------------------------
    */

    // needs forCard()
    public function toCard(?array $badge = null): array
    {
        $pct = $this->discount_percent;

        return [
            'id' => $this->id,
            'name' => $this->name,
            'img_url' => $this->display_image,
            'img_hover' => $this->hover_image,
            'save_amt' => $pct ? '₹' . number_format($this->mrp - $this->price) : null,
            'url' => url('product/' . $this->slug),
            'brand' => $this->deviceBrands->first()?->name,
            'rate' => $this->avg_rating ? number_format($this->avg_rating, 1) : null,
            'sub' => Str::limit(strip_tags((string) $this->short_description), 70),
            'price' => '₹' . number_format($this->price),
            'old' => $pct ? '₹' . number_format($this->mrp) : null,
            'save' => $pct ? $pct . '%' : null,
            'in_stock' => $this->stock > 0,
            'min_qty' => max(1, (int) $this->min_qty),
            'has_options' => ($this->variants_count ?? 0) > 0,
            'badge' => $badge
                ?? $this->collectionBadge()
                ?? (($this->created_at && $this->created_at->gt(now()->subDays(30)))
                    ? ['new', 'fa-sparkles', 'New']
                    : null),
        ];
    }

    public function collectionBadge(): ?array
    {
        $slugs = $this->collections->map(fn($c) => Str::slug($c->name))->all();

        foreach (config('product_badges', []) as $slug => $badge) {
            if (in_array($slug, $slugs, true)) {
                return $badge;
            }
        }

        $first = $this->collections->first();

        return $first ? ['collection', 'fa-gem', $first->name] : null;
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeVisible($query)
    {
        $query->where('status', 1);

        if (StockSetting::current()->auto_disable_out_of_stock) {
            $query->where('stock', '>', 0);
        }

        return $query;
    }

    public function scopeForCard($query)
    {
        return $query->with(['images', 'deviceBrands:device_brands.id,name', 'collections:id,name', 'category:id,name', 'subcategory:id,name'])
            ->withCount(['variants as variants_count' => fn($q) => $q->where('is_available', true)])
            ->withAvg('approvedReviews as avg_rating', 'rating');
    }

    /**
     * Keys of $f (all optional): q, brand (device brand id), model (device model id),
     * category_ids[], price_min, price_max, in_stock, occasion[], collection[],
     * rating, discount, attrs[attribute_id => value_ids[]]
     */
    public function scopeFilter($query, array $f)
    {
        return $query
            ->when(!empty($f['q']), fn($q) => $q->search($f['q']))
            ->when(!empty($f['brand']), fn($q) => $q->whereHas(
                'deviceBrands',
                fn($b) => $b->where('device_brands.id', $f['brand'])
            ))
            ->when(!empty($f['model']), fn($q) => $q->whereHas(
                'deviceModels',
                fn($m) => $m->where('device_models.id', $f['model'])
            ))
            ->when(!empty($f['category_ids']), fn($q) => $q->where(function ($w) use ($f) {
                $w->whereIn('category_id', $f['category_ids'])
                    ->orWhereIn('subcategory_id', $f['category_ids']);
            }))
            ->when(!empty($f['price_min']), fn($q) => $q->where('price', '>=', $f['price_min']))
            ->when(!empty($f['price_max']), fn($q) => $q->where('price', '<=', $f['price_max']))
            ->when(!empty($f['in_stock']), fn($q) => $q->where('stock', '>', 0))
            ->when(!empty($f['occasion']), fn($q) => $q->whereHas(
                'occasions',
                fn($o) => $o->whereIn($o->getModel()->getQualifiedKeyName(), $f['occasion'])
            ))
            ->when(!empty($f['collection']), fn($q) => $q->whereHas(
                'collections',
                fn($c) => $c->whereIn($c->getModel()->getQualifiedKeyName(), $f['collection'])
            ))
            ->when(!empty($f['rating']), fn($q) => $q->whereRaw(
                '(select avg(rating) from product_reviews where product_reviews.product_id = products.id and product_reviews.status = ?) >= ?',
                ['approved', $f['rating']]
            ))
            ->when(!empty($f['discount']), fn($q) => $q->whereRaw(
                'mrp > 0 and ((mrp - price) / mrp) * 100 >= ?',
                [$f['discount']]
            ))
            // OR within one attribute, AND across different attributes
            ->when(!empty($f['attrs']), function ($q) use ($f) {
                foreach ($f['attrs'] as $valueIds) {
                    $q->whereHas('attributeValues', fn($a) => $a->whereIn('attribute_value_id', $valueIds));
                }
            });
    }

    public function scopeOrderForListing($query, ?string $sort)
    {
        switch ($sort) {
            case 'low':
                $query->orderBy('price');
                break;
            case 'high':
                $query->orderByDesc('price');
                break;
            case 'rating':
                $query->orderByDesc('avg_rating');
                break;
            case 'sold':
                $query->withSum('orderDetails as sold_qty', 'quantity')->orderByDesc('sold_qty');
                break;
            case 'newest':
                $query->orderByDesc('created_at');
                break;
            case 'discount':
                $query->orderByRaw('CASE WHEN mrp > 0 THEN (mrp - price) / mrp ELSE 0 END DESC');
                break;
        }

        return $query->orderByDesc('id');
    }

    // every word must match name, SKU, description, category or compatible device
    public function scopeSearch($query, ?string $term)
    {
        $words = collect(preg_split('/\s+/', trim((string) $term), -1, PREG_SPLIT_NO_EMPTY))
            ->map(fn($w) => str_replace(['%', '_'], ['\%', '\_'], $w))
            ->take(6);

        foreach ($words as $w) {
            $like = '%' . $w . '%';

            $query->where(function ($q) use ($like) {
                $q->where('products.name', 'like', $like)
                    ->orWhere('products.sku', 'like', $like)
                    ->orWhere('products.short_description', 'like', $like)
                    ->orWhereHas('category', fn($c) => $c->where('name', 'like', $like))
                    ->orWhereHas('subcategory', fn($c) => $c->where('name', 'like', $like))
                    ->orWhereHas('deviceBrands', fn($b) => $b->where('name', 'like', $like))
                    ->orWhereHas('deviceModels', fn($m) => $m->where('name', 'like', $like));
            });
        }

        return $query;
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    public static function trackView(int $id, int $limit = 10): void
    {
        $ids = array_values(array_diff(session('recently_viewed', []), [$id]));
        array_unshift($ids, $id);
        session(['recently_viewed' => array_slice($ids, 0, $limit)]);
    }

    // first delivered order item of this customer that has no review yet
    public function reviewableOrderItemFor(int $customerId): ?OrderItem
    {
        $reviewed = ProductReview::where('customer_id', $customerId)
            ->where('product_id', $this->id)
            ->whereNotNull('order_item_id')
            ->pluck('order_item_id');

        return OrderItem::where('product_id', $this->id)
            ->whereNotIn('id', $reviewed)
            ->whereHas('order', function ($q) use ($customerId) {
                $q->where('customer_id', $customerId)
                    ->whereIn('status', ['delivered', 'completed']);
            })
            ->orderBy('id')
            ->first();
    }
}