<?php

namespace App\Http\Controllers;
use Str;
use App\Models\Attribute;
use Illuminate\Http\Request;
use App\Models\{Category, CategoryAttribute, Collection, Coupon, GiftingOccasion, Product, ShippingSetting, Wishlist};

class FrontController extends Controller
{
    public function home()
    {
        return view('front-pages.home');
    }

    // /category/{slug}?sub=child-slug&sort=low&page=2
    public function category(Request $request, string $slug)
    {
        $category = Category::active()->where('slug', $slug)->firstOrFail();

        // Tabs = active sub categories of this category
        $tabs = $category->children()->active()->orderBy('sort_order')->get();

        $activeSub = $request->filled('sub')
            ? $tabs->firstWhere('slug', $request->input('sub'))
            : null;

        // Selected tab -> only that sub category, otherwise category + all its children
        $categoryIds = $activeSub
            ? [$activeSub->id]
            : $tabs->pluck('id')->prepend($category->id)->all();

        $sort = $request->input('sort', 'recommended');

        [$min, $max] = array_pad(explode('-', (string) $request->input('price')), 2, null);

        $filters = $request->only(['q', 'in_stock', 'rating', 'discount']);
        $filters['price_min'] = $min;
        $filters['price_max'] = $max;
        $filters['category_ids'] = $categoryIds;
        $filters['occasion'] = array_filter((array) $request->input('occasion'));
        $filters['attrs'] = array_filter(array_map(fn($v) => (array) $v, (array) $request->input('attr')));

        $occasions = GiftingOccasion::where('status', 1)->orderBy('title')->get();

        $attributes = CategoryAttribute::with('attribute.values')
            ->where('show_in_filter', true)->where('status', 1)
            ->whereIn('category_id', $categoryIds)
            ->orderBy('sort_order')->get()
            ->pluck('attribute')->filter()->unique('id')->values();

        $products = Product::visible()
            ->forCard()
            ->filter($filters)
            ->orderForListing($sort)
            ->paginate(12)
            ->withQueryString();

        // "Load More" (AJAX): send only the next batch of cards
        if ($request->ajax()) {
            return response()->json([
                'html' => view('partials.product-grid', compact('products'))->render(),
                'next' => $products->nextPageUrl(),
            ]);
        }

        // Still on your mind? (set by Product::trackView() on the detail page)
        $ids = session('recently_viewed', []);
        $recentlyViewed = $ids
            ? Product::visible()->forCard()->whereIn('products.id', $ids)->get()
                ->sortBy(fn($p) => array_search($p->id, $ids))->values()
            : collect();

        // You may also like
        $related = Product::visible()
            ->forCard()
            ->filter(['category_ids' => $categoryIds])
            ->whereNotIn('products.id', $products->pluck('id'))
            ->inRandomOrder()
            ->limit(8)
            ->get();

        return view('front-pages.category', compact(
            'category',
            'tabs',
            'activeSub',
            'products',
            'sort',
            'recentlyViewed',
            'related',
            'occasions',
            'attributes'
        ));
    }

    public function products(Request $request)
    {
        $ids = fn($key) => array_values(array_filter(array_map('intval', (array) $request->input($key))));

        $categories = Category::active()->parents()->orderBy('sort_order')
            ->with(['children' => fn($q) => $q->active()->orderBy('sort_order')])->get();
        $subCategories = $categories->flatMap->children;

        $selected = [
            'category' => $ids('category'),
            'sub' => $ids('sub'),
            'collection' => $ids('collection'),
            'occasion' => $ids('occasion'),
            'attr' => array_filter(array_map(fn($v) => array_map('intval', (array) $v), (array) $request->input('attr'))),
        ];

        // A chosen sub category narrows its parent
        $parentsOfSubs = $subCategories->whereIn('id', $selected['sub'])->pluck('parent_id')->all();
        $parentIds = array_diff($selected['category'], $parentsOfSubs);
        $categoryIds = collect($parentIds)
            ->merge($subCategories->whereIn('parent_id', $parentIds)->pluck('id'))
            ->merge($selected['sub'])->unique()->values()->all();

        // Price slider limits from real products
        $low = (int) Product::visible()->min('price');
        $high = (int) Product::visible()->max('price');
        $minPrice = (int) floor($low / 500) * 500;
        $maxPrice = max((int) ceil($high / 500) * 500, $minPrice + 500);

        // Attributes marked "show in filter"
        $attributes = CategoryAttribute::with('attribute.values')
            ->where('show_in_filter', true)->where('status', 1)
            ->when($categoryIds, fn($q) => $q->whereIn('category_id', array_merge($categoryIds, $parentsOfSubs)))
            ->orderBy('sort_order')->get()
            ->pluck('attribute')->filter()->unique('id')->values();

        $sort = $request->input('sort', 'recommended');

        $products = Product::visible()->forCard()
            ->filter([
                'q' => $request->input('q'),
                'category_ids' => $categoryIds,
                'collection' => $selected['collection'],
                'occasion' => $selected['occasion'],
                'attrs' => $selected['attr'],
                'in_stock' => $request->boolean('in_stock'),
                'price_min' => (int) $request->input('price_min'),
                'price_max' => (int) $request->input('price_max'),
                'rating' => (float) $request->input('rating'),
                'discount' => (int) $request->input('discount'),
            ])
            ->orderForListing($sort)
            ->paginate(24)
            ->withQueryString()
            ->fragment('listingMain');

        $seen = session('recently_viewed', []);
        $recentlyViewed = Product::visible()->forCard()->whereIn('products.id', $seen)->get()
            ->sortBy(fn($p) => array_search($p->id, $seen))->values();

        $related = Product::visible()->forCard()
            ->whereNotIn('products.id', $products->pluck('id'))
            ->inRandomOrder()->limit(8)->get();

        return view('front-pages.products', [
            'categories' => $categories,
            'subCategories' => $subCategories,
            'collections' => Collection::where('status', 1)->orderBy('sort_order')->get(),
            'occasions' => GiftingOccasion::where('status', 1)->orderBy('title')->get(),
            'attributes' => $attributes,
            'selected' => $selected,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'sort' => $sort,
            'products' => $products,
            'recentlyViewed' => $recentlyViewed,
            'related' => $related,
        ]);
    }

    // Paste inside FrontController. Add to the top: use App\Models\Attribute;
    public function productDetail(string $slug)
    {
        $product = Product::visible()->forCard()
            ->with(['category', 'subcategory', 'addons', 'attributeValues', 'variants.values'])
            ->withCount('approvedReviews')
            ->where('slug', $slug)->firstOrFail();

        $images = $product->images->sortByDesc('is_default')->values();

        // Attribute settings: the sub category's row wins over the parent's
        $settings = CategoryAttribute::with('attribute')
            ->whereIn('category_id', array_filter([$product->category_id, $product->subcategory_id]))
            ->where('status', 1)->get()
            ->sortByDesc(fn($s) => $s->category_id == $product->subcategory_id)
            ->unique('attribute_id')
            ->sortBy('sort_order');

        // Only the values saved on this product
        $values = (new Attribute)->values()->getRelated()->newQuery()
            ->whereIn('id', $product->attributeValues->pluck('attribute_value_id'))
            ->get()->groupBy('attribute_id');

        [$options, $facts] = $settings
            ->filter(fn($s) => $s->attribute && $values->has($s->attribute_id))
            ->partition(fn($s) => $s->is_selectable);

        $sizeChart = $product->subcategory?->size_chart ?: $product->category?->size_chart;

        // Reviews: list (latest 100) + exact star counts for the bars
        $reviews = $product->approvedReviews()->with(['customer', 'images'])->latest()->limit(100)->get();
        $ratingCounts = $product->approvedReviews()
            ->selectRaw('rating, count(*) as total')->groupBy('rating')->pluck('total', 'rating');

        // You may also love: same category / sub category
        $related = Product::visible()->forCard()
            ->where('products.id', '<>', $product->id)
            ->where(function ($q) use ($product) {
                $q->where('category_id', $product->category_id);
                if ($product->subcategory_id) {
                    $q->orWhere('subcategory_id', $product->subcategory_id);
                }
            })
            ->inRandomOrder()->limit(8)->get();

        // Still on your mind? (everything viewed before this product)
        $seen = array_values(array_diff(session('recently_viewed', []), [$product->id]));
        $recentlyViewed = $seen
            ? Product::visible()->forCard()->whereIn('products.id', $seen)->get()
                ->sortBy(fn($p) => array_search($p->id, $seen))->take(8)->values()
            : collect();

        // Offers & Coupons box: only coupons that are live right now
        $coupons = Coupon::available()->orderByDesc('discount_value')->limit(4)->get();

        // Variants the page needs to pick price / stock / image / sku for the chosen options
        $variantData = $product->variants
            ->filter(fn($v) => $v->status && $v->is_available !== false)
            ->map(fn($v) => [
                'id' => $v->id,
                'type' => $v->type,
                'sku' => $v->sku,
                'price' => $v->price !== null ? (float) $v->price : null,
                'mrp' => $v->mrp !== null ? (float) $v->mrp : null,
                'stock' => (int) $v->stock,
                'values' => $v->values->pluck('attribute_value_id')->map(fn($i) => (int) $i)->values()->all(),
                'images' => $v->images->map(fn($i) => [
                    'full' => asset('storage/' . $i->image),
                    'thumb' => asset('storage/' . ($i->thumb ?? $i->image)),
                ])->values(),
            ])->values();

        $inWishlist = Wishlist::current()->where('product_id', $product->id)->exists();

        // Review button: guest -> login, buyer -> form, everyone else -> message
        $reviewState = 'guest';
        if ($customer = auth('customer')->user()) {
            $reviewState = $product->reviewableOrderItemFor($customer->id) ? 'ok' : 'no_purchase';
        }

        $freeShipping = (float) (ShippingSetting::first()?->free_delivery_threshold ?? 0);

        Product::trackView($product->id);

        return view('front-pages.product-detail', compact(
            'product',
            'images',
            'options',
            'facts',
            'values',
            'sizeChart',
            'coupons',
            'reviews',
            'ratingCounts',
            'related',
            'recentlyViewed',
            'variantData',
            'inWishlist',
            'reviewState',
            'freeShipping'
        ));
    }

    public function quickView(Product $product)
    {
        $product->load(['category', 'subcategory']);

        // Reuse exactly the same code your detail() method uses to build these two
        $variantData = /* same as detail page */ collect();
        $options = /* same as detail page: selectable attributes */ collect();
        $values = /* same as detail page: attribute_id => values */ collect();

        $card = $product->toCard();
        $minQty = max(1, (int) $product->min_qty);

        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'url' => route('product.show', $product->slug), // your detail route name
            'image' => $product->display_image,
            'badge' => $card['badge'][2] ?? null,
            'category' => $product->subcategory?->name ?? $product->category?->name,
            'rating' => $product->approved_reviews_count ? number_format($product->avg_rating, 1) : null,
            'description' => Str::limit(strip_tags((string) $product->short_description), 220),
            'price' => (float) $product->price,
            'mrp' => (float) ($product->mrp ?: $product->price),
            'stock' => (int) $product->stock,
            'minQty' => $minQty,
            'hasStockVariants' => $variantData->where('type', 'stock')->isNotEmpty(),
            'variants' => $variantData->values(),
            'options' => $options->map(function ($o) use ($values) {
                $attr = $o->attribute;
                $kind = Str::lower(($attr->type ?? $attr->display_type ?? '') . ' ' . $attr->name);
                return [
                    'id' => $attr->id,
                    'name' => $attr->name,
                    'swatch' => Str::contains($kind, ['swatch', 'color', 'colour']),
                    'values' => $values[$o->attribute_id]->values()->map(fn($v) => [
                        'id' => $v->id,
                        'name' => $v->value ?? $v->name,
                        'hex' => $v->hex_code,
                    ]),
                ];
            })->values(),
        ]);
    }

    // Header live search: /search/suggest?q=chikan  (empty q = newest products)
    public function searchSuggest(Request $request)
    {
        $term = trim((string) $request->input('q'));

        $query = Product::visible()->forCard();

        if (mb_strlen($term) >= 2) {
            $query->search($term);
        } elseif ($term !== '') {
            return response()->json(['items' => [], 'term' => $term]);
        }

        $items = $query->orderByDesc('id')->limit(6)->get()->map(fn($p) => [
            'name' => $p->name,
            'sub' => $p->subcategory?->name ?? $p->category?->name,
            'url' => route('product.show', $p->slug),
            'img' => $p->display_image,
            'price' => '₹' . number_format($p->price),
        ])->values();

        return response()->json(['items' => $items, 'term' => $term]);
    }

}