<?php

namespace App\Http\Controllers;
use App\Support\Seo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\{Attribute, Category, CategoryAttribute, Collection, Coupon, DeviceBrand, HomeItem, Product, ProductReview, ProductReviewImage, HomeHeading, ShippingSetting, ContactEnquiry, Faq, Setting};

class FrontController extends Controller
{

    private const TYPES = [
        'Product Information',
        'Product Compatibility',
        'Order Status',
        'Payment Related',
        'Shipping & Delivery',
        'Return & Replacement',
        'General Enquiry',
    ];

    public function home()
    {
        $hasProducts = fn($q) => $q->where('status', 1)
            ->whereHas('products', fn($p) => $p->visible());

        $validSale = fn($q) => $q->whereHas('order', fn($o) => $o->whereNotIn('status', ['cancelled', 'rto']));

        $recentIds = session('recently_viewed', []);

        // admin managed sections: brand, deal, lifestyle, why, reel
        $homeItems = HomeItem::active()->get()->groupBy('section');

        return view('front-pages.home', [
            'brands' => $homeItems->get('brand', collect()),
            // first active deal whose offer has not ended
            'deal' => $homeItems->get('deal', collect())
                ->first(fn($d) => !$d->ends_at || $d->ends_at->isFuture()),
            'lifestyles' => $homeItems->get('lifestyle', collect()),
            'reels' => $homeItems->get('reel', collect())->filter(fn($r) => $r->video)->values(),
            'banners' => \App\Models\HomeBanner::active()->ordered()->get(),
            'categories' => Category::active()->parents()->ordered()->get(),
            // products of the "Hot Deals" collection (slug: hot-deals)
            'dealProducts' => $this->cards()
                ->whereHas('collections', fn($q) => $q->where('slug', 'hot-deals')->where('status', 1))
                ->latest('id')
                ->limit(8)
                ->get(),
            // two coupon tickets, the third one is Free Shipping
            'coupons' => Coupon::available()->latest('id')->limit(2)->get(),
            'whys' => $homeItems->get('why', collect()),
            'phoneBrands' => DeviceBrand::where('status', 1)
                ->whereHas('models', $hasProducts)
                ->with(['models' => fn($q) => $hasProducts($q)->latest('id')])
                ->orderBy('sort_order')->orderBy('name')
                ->get(),
            'bestSellers' => $this->cards()
                ->whereHas('orderDetails', $validSale)
                ->withSum(['orderDetails as sold_qty' => $validSale], 'quantity')
                ->orderByDesc('sold_qty')
                ->limit(8)
                ->get(),
            'newArrivals' => $this->cards()->latest()->limit(8)->get(),
            'budgets' => $this->homeBudgets(),
            'homeGroups' => $this->homeGroups(),
            'recent' => $recentIds
                ? $this->cards()->whereIn('id', $recentIds)->get()
                    ->sortBy(fn($p) => array_search($p->id, $recentIds))->values()
                : collect(),
            'reviews' => ProductReview::approved()
                ->with('customer')
                ->whereNotNull('review')
                ->orderByDesc('featured')
                ->latest()
                ->limit(8)
                ->get(),
            'faqs' => \App\Models\Faq::where('status', 1)
                ->where('show_home', 1)
                ->orderBy('sort_order')
                ->limit(6)
                ->get(),
            'points' => $homeItems->get('point', collect()),
            'headings' => HomeHeading::allForHome(),
            'shipping' => ShippingSetting::current(),
        ])->with('seoOverride', Seo::home());
    }

    // price cards: a range is shown only when it has a product
    private function homeBudgets()
    {
        return collect([
            ['0-299', 'Under', '₹299', 0, 299],
            ['0-499', 'Under', '₹499', 0, 499],
            ['0-999', 'Under', '₹999', 0, 999],
            ['0-1499', 'Under', '₹1,499', 0, 1499],
            ['1500+', 'Above', '₹1,499', 1500, null],
        ])->map(function ($row) {
            [$range, $label, $amount, $min, $max] = $row;

            $product = Product::visible()->with('images')
                ->where('price', '>=', $min)
                ->when($max, fn($q) => $q->where('price', '<=', $max))
                ->latest('id')
                ->first();

            return $product ? [
                'label' => $label,
                'amount' => $amount,
                'image' => $product->display_image,
                'url' => route('products', ['budget' => [$range]]) . '#listingMain',
            ] : null;
        })->filter()->values();
    }

    // tabs: groups marked "Show on Home"
    private function homeGroups()
    {
        return \App\Models\Group::where('status', 1)
            ->where('show_on_home', 1)
            ->with([
                'categories' => fn($q) => $q->active()->parents()->ordered()
                    ->with(['children' => fn($c) => $c->active()->ordered()])
            ])
            ->orderBy('sort_order')->orderBy('name')
            ->get()
            ->filter(fn($g) => $g->categories->isNotEmpty())
            ->map(function ($group) {
                $first = $group->categories->first();

                // a group with one category shows its sub categories
                $useSubs = $group->categories->count() === 1 && $first->children->isNotEmpty();

                $cards = ($useSubs ? $first->children : $group->categories)->map(fn($c) => [
                    'name' => $c->name,
                    'text' => $c->sub_title,
                    'image' => $c->image_url,
                    'url' => $useSubs
                        ? url('category/' . $first->slug) . '?sub=' . $c->slug
                        : url('category/' . $c->slug),
                ]);

                return [
                    'id' => $group->id,
                    'name' => $group->name,
                    'text' => $group->sub_title,
                    'image' => $group->image_url ?? $cards->first()['image'],
                    'url' => route('products', ['category' => $group->categories->pluck('slug')->all()]) . '#listingMain',
                    'cards' => $cards,
                ];
            })
            ->values();
    }

    public function clearRecentlyViewed()
    {
        session()->forget('recently_viewed');

        return back();
    }

    public function categories()
    {
        $categories = Category::active()->parents()->ordered()->get();
        $deviceBrands = DeviceBrand::where('status', 1)->orderBy('sort_order')->orderBy('name')->get();

        $productIds = Product::visible()->pluck('id');

        // only attribute values that some visible product uses
        $usedValueIds = \App\Models\ProductAttributeValue::whereIn('product_id', $productIds)
            ->pluck('attribute_value_id')->filter()->unique();

        $attributes = Attribute::where('status', 1)
            ->whereHas('values', fn($q) => $q->where('status', 1)->whereIn('id', $usedValueIds))
            ->with(['values' => fn($q) => $q->where('status', 1)->whereIn('id', $usedValueIds)->orderBy('sort_order')])
            ->orderBy('name')
            ->get();

        // show only price ranges that have products
        $priceRanges = collect([
            '0-299' => 'Under ₹300',
            '300-499' => '₹300 – ₹499',
            '500-999' => '₹500 – ₹999',
            '1000-1499' => '₹1,000 – ₹1,499',
            '1500+' => '₹1,500 & above',
        ])->filter(function ($label, $range) {
            [$min, $max] = array_pad(explode('-', rtrim($range, '+')), 2, null);

            return Product::visible()
                ->where('price', '>=', (float) $min)
                ->when($max !== null, fn($q) => $q->where('price', '<=', (float) $max))
                ->exists();
        });

        $offers = Collection::where('status', 1)
            ->whereIn('id', \DB::table('collection_product')->whereIn('product_id', $productIds)->select('collection_id'))
            ->orderBy('sort_order')
            ->get();

        $hasRatings = ProductReview::approved()->whereIn('product_id', $productIds)->exists();

        return view('front-pages.categories', compact(
            'categories',
            'deviceBrands',
            'attributes',
            'priceRanges',
            'offers',
            'hasRatings'
        ))->with('seoOverride', Seo::basic('All Categories', 'CollectionPage'));
    }

    public function category(Request $request, string $slug)
    {
        $category = Category::active()->where('slug', $slug)->firstOrFail();
        $subCategories = $category->children()->active()->ordered()->get();
        $activeSub = $subCategories->firstWhere('slug', $request->query('sub'));

        $filterAttributes = CategoryAttribute::with(['attribute.values' => fn($q) => $q->where('status', 1)->orderBy('sort_order')])
            ->whereIn('category_id', $subCategories->pluck('id')->push($category->id))
            ->where('status', 1)
            ->orderBy('sort_order')
            ->get()
            ->unique('attribute_id')
            ->filter(fn($ca) => $ca->attribute && $ca->attribute->status && $ca->attribute->values->isNotEmpty());

        $query = $this->cards()->where(function ($q) use ($category, $activeSub) {
            $id = $activeSub->id ?? $category->id;
            $q->where('category_id', $id)->orWhere('subcategory_id', $id);
        });

        // compatible device
        $devices = array_filter((array) $request->query('device'));
        if ($devices) {
            $query->whereHas('deviceBrands', fn($q) => $q->whereIn('slug', $devices));
        }

        // price: "0-299", "1500+"; several ticked ranges are OR-ed
        $ranges = array_filter((array) $request->query('price'));
        if ($ranges) {
            $query->where(function ($q) use ($ranges) {
                foreach ($ranges as $range) {
                    [$min, $max] = array_pad(explode('-', rtrim($range, '+')), 2, null);
                    $q->orWhere(function ($w) use ($min, $max) {
                        $w->where('price', '>=', (float) $min);
                        if ($max !== null) {
                            $w->where('price', '<=', (float) $max);
                        }
                    });
                }
            });
        }

        // attributes: OR inside one attribute, AND across attributes
        foreach ((array) $request->query('attr') as $valueIds) {
            $query->whereHas('attributeValues', fn($q) => $q->whereIn('attribute_value_id', (array) $valueIds));
        }

        // "Dual Port" chip
        if ($request->query('port') === 'dual') {
            $query->whereHas('attributeValues.value', fn($q) => $q->where('value', 'Dual Port'));
        }

        if ($request->filled('rating')) {
            $min = (float) min((array) $request->query('rating'));
            $query->whereRaw(
                "(select avg(rating) from product_reviews where product_reviews.product_id = products.id and product_reviews.status = 'approved') >= ?",
                [$min]
            );
        }

        $offers = array_filter((array) $request->query('offer'));
        if ($offers) {
            $query->whereHas('collections', fn($q) => $q->whereIn($q->getModel()->getQualifiedKeyName(), $offers));
        }

        $sort = $request->query('sort', 'recommended');
        $products = $query->orderForListing($sort)->paginate(8)->withQueryString();

        $recentIds = session('recently_viewed', []);
        $recent = $recentIds
            ? $this->cards()->whereIn('id', $recentIds)->get()->sortBy(fn($p) => array_search($p->id, $recentIds))->values()
            : collect();

        $alsoLike = $this->cards()
            ->where('category_id', '!=', $category->id)
            ->inRandomOrder()
            ->limit(8)
            ->get();

        return view('front-pages.category', [
            'category' => $category,
            'subCategories' => $subCategories,
            'activeSub' => $activeSub,
            'products' => $products,
            'recent' => $recent,
            'alsoLike' => $alsoLike,
            'sort' => $sort,
            'filterAttributes' => $filterAttributes,
            'filterCategories' => Category::active()->parents()->ordered()->get(),
            'deviceBrands' => DeviceBrand::where('status', 1)->orderBy('sort_order')->orderBy('name')->get(),
            'offers' => Collection::where('status', 1)->orderBy('sort_order')->get(),
        ])->with('seoOverride', Seo::category($category, $activeSub, $products));
    }

    public function products(Request $request)
    {
        $categoryTree = Category::active()->parents()->ordered()
            ->with(['children' => fn($q) => $q->active()->ordered()])->get();

        $attributes = Attribute::where('status', 1)
            ->whereHas('values', fn($q) => $q->where('status', 1))
            ->with(['values' => fn($q) => $q->where('status', 1)->orderBy('sort_order')])
            ->orderBy('name')
            ->get()
            ->keyBy('name');

        $query = $this->cards();

        if ($request->filled('q')) {
            $query->search($request->query('q'));
        }

        // ticked sub categories narrow their parent; other ticked parents stay whole
        $catSlugs = (array) $request->query('category');
        $subSlugs = (array) $request->query('sub');

        if ($catSlugs || $subSlugs) {
            $ids = [];

            foreach ($categoryTree as $parent) {
                $subs = $parent->children->whereIn('slug', $subSlugs);

                if ($subs->isNotEmpty()) {
                    $ids = array_merge($ids, $subs->pluck('id')->all());
                } elseif (in_array($parent->slug, $catSlugs)) {
                    $ids[] = $parent->id;
                }
            }

            $query->where(fn($q) => $q->whereIn('category_id', $ids)->orWhereIn('subcategory_id', $ids));
        }

        if ($devices = array_filter((array) $request->query('device'))) {
            $query->whereHas('deviceBrands', fn($q) => $q->whereIn('slug', $devices));
        }

        if ($models = array_filter((array) $request->query('model'))) {
            $query->whereHas('deviceModels', fn($q) => $q->whereIn('slug', $models));
        }

        if ($ranges = array_filter((array) $request->query('budget'))) {
            $query->where(function ($q) use ($ranges) {
                foreach ($ranges as $range) {
                    [$min, $max] = array_pad(explode('-', rtrim($range, '+')), 2, null);
                    $q->orWhere(fn($w) => $w->where('price', '>=', (float) $min)
                        ->when($max !== null, fn($x) => $x->where('price', '<=', (float) $max)));
                }
            });
        }

        // slider: 0 and 5000 mean "no limit"
        if ((int) $request->query('price_min') > 0) {
            $query->where('price', '>=', (int) $request->query('price_min'));
        }

        if ($request->filled('price_max') && (int) $request->query('price_max') < 5000) {
            $query->where('price', '<=', (int) $request->query('price_max'));
        }

        foreach ((array) $request->query('attr') as $valueIds) {
            $query->whereHas('attributeValues', fn($q) => $q->whereIn('attribute_value_id', (array) $valueIds));
        }

        if ($offers = array_filter((array) $request->query('offer'))) {
            $query->whereHas('collections', fn($q) => $q->whereIn($q->getModel()->getQualifiedKeyName(), $offers));
        }

        if ($collections = array_filter((array) $request->query('collection'))) {
            $query->whereHas('collections', fn($q) => $q->whereIn('slug', $collections));
        }

        if ($request->filled('rating')) {
            $query->whereRaw(
                "(select avg(rating) from product_reviews where product_reviews.product_id = products.id and product_reviews.status = 'approved') >= ?",
                [(float) $request->query('rating')]
            );
        }

        $availability = (array) $request->query('availability');

        if (in_array('in-stock', $availability)) {
            $query->where('stock', '>', 0);
        }

        if (in_array('new', $availability)) {
            $query->where('created_at', '>=', now()->subDays(30));
        }

        $sort = $request->query('sort', 'recommended');
        $products = $query->orderForListing($sort)->paginate(8)->withQueryString();

        $recentIds = session('recently_viewed', []);
        $recent = $recentIds
            ? $this->cards()->whereIn('id', $recentIds)->get()->sortBy(fn($p) => array_search($p->id, $recentIds))->values()
            : collect();

        return view('front-pages.products', [
            'categoryTree' => $categoryTree,
            'attributes' => $attributes,
            'products' => $products,
            'sort' => $sort,
            'recent' => $recent,
            'alsoLike' => $this->cards()->inRandomOrder()->limit(8)->get(),
            'deviceBrands' => DeviceBrand::where('status', 1)->orderBy('sort_order')->orderBy('name')->get(),
            'offers' => Collection::where('status', 1)->orderBy('sort_order')->get(),
        ])->with('seoOverride', Seo::products($products));
    }

    public function product(Request $request, string $slug)
    {
        $product = Product::where('status', 1)->where('slug', $slug)
            ->with([
                'images',
                'category',
                'subcategory',
                'priceSlabs',
                'deviceModels',
                'deviceBrands',
                'collections',
                'attributeValues.attribute',
                'attributeValues.value',
                'variants.values',
                'variants.images'
            ])
            ->firstOrFail();

        $product->loadCount('approvedReviews')->loadAvg('approvedReviews as avg_rating', 'rating');

        $variantAttributeIds = CategoryAttribute::whereIn('category_id', array_filter([$product->category_id, $product->subcategory_id]))
            ->where('used_for_variant', 1)
            ->pluck('attribute_id')
            ->all();
        $grouped = $product->attributeValues->toBase()
            ->filter(fn($v) => $v->attribute && $v->value)
            ->groupBy('attribute_id');

        $options = CategoryAttribute::with('parent')
            ->whereIn('category_id', array_filter([$product->category_id, $product->subcategory_id]))
            ->where('status', 1)
            ->where('is_selectable', 1)
            ->get()
            ->toBase()
            ->sortBy(fn($c) => $c->category_id == $product->subcategory_id ? 0 : 1)
            ->unique('attribute_id')
            ->sortBy('sort_order')
            ->map(function ($c) use ($grouped) {
                $rows = $grouped->get($c->attribute_id);

                if (!$rows) {
                    return null;
                }

                return [
                    'id' => $c->attribute_id,
                    'name' => $rows->first()->attribute->name,
                    'type' => $rows->first()->attribute->type,
                    'values' => $rows->map(fn($r) => $r->value)->where('status', 1)->sortBy('sort_order')->values(),
                    'parent' => $c->parent?->attribute_id,
                    'when' => array_map('intval', $c->show_when_value_ids ?? []),
                ];
            })
            ->filter(fn($o) => $o && $o['values']->isNotEmpty())
            ->values();

        $facts = $grouped->except($options->pluck('id')->all());

        $slabs = $product->price_type === 'slab' ? $product->priceSlabs->whereNull('variant_id')->values() : collect();
        $moq = max(1, (int) $product->min_qty, (int) ($slabs->first()->min_qty ?? 1));

        // images: default first, then variant images
        $gallery = $product->images->sortByDesc('is_default')->pluck('image')
            ->merge($product->variants->flatMap(fn($v) => $v->images->pluck('image')))
            ->unique()->values();

        $jsData = [
            'name' => $product->name,
            'sku' => $product->sku,
            'price' => (float) $product->price,
            'mrp' => (float) $product->mrp,
            'stock' => (int) $product->stock,
            'moq' => $moq,
            'slabs' => $slabs->map(fn($s) => ['min' => (int) $s->min_qty, 'price' => (float) $s->price])->all(),
            'variants' => $product->variants->map(fn($v) => [
                'id' => $v->id,
                'type' => $v->type,
                'values' => $v->values->pluck('attribute_value_id')->map(fn($id) => (int) $id)->all(),
                'available' => (bool) $v->is_available,
                'price' => (float) $v->price,
                'mrp' => (float) $v->mrp,
                'stock' => (int) $v->stock,
                'sku' => $v->sku,
                'slide' => ($img = $v->images->first()) ? $gallery->search($img->image) : null,
            ])->values()->all(),
        ];

        Product::trackView($product->id);

        $approved = fn() => ProductReview::approved()->where('product_id', $product->id);
        $ratingCounts = $approved()->selectRaw('rating, count(*) as total')->groupBy('rating')->pluck('total', 'rating');
        $reviewSort = $request->query('review_sort', 'recent');

        $reviewList = fn($filter = null) => $approved()
            ->with(['customer', 'images', 'orderItem'])
            ->when($filter, $filter)
            ->when($reviewSort === 'featured', fn($q) => $q->orderByDesc('featured'))
            ->when($reviewSort === 'high', fn($q) => $q->orderByDesc('rating'))
            ->when($reviewSort === 'low', fn($q) => $q->orderBy('rating'))
            ->latest()
            ->limit(12)
            ->get();

        $photos = ProductReviewImage::whereIn('product_review_id', $approved()->select('id'))->latest()->get();

        $guard = config('auth.guards.customer') ? 'customer' : 'web';

        $recentIds = array_values(array_diff(session('recently_viewed', []), [$product->id]));

        $viewItemScript = \App\Services\Tracking\PixelTracker::viewItemScript($product);

        return view('front-pages.product-detail', [
            'ratingCounts' => $ratingCounts,
            'reviewSort' => $reviewSort,
            'reviewTabs' => [
                1 => ['All', $approved()->count(), $reviewList()],
                2 => ['Verified', $approved()->where('verified_purchase', true)->count(), $reviewList(fn($q) => $q->where('verified_purchase', true))],
                3 => ['5 Star', (int) ($ratingCounts[5] ?? 0), $reviewList(fn($q) => $q->where('rating', 5))],
            ],
            'reviewPhotos' => $photos,
            'customer' => auth($guard)->user(),
            'product' => $product,
            'options' => $options,
            'facts' => $facts,
            'slabs' => $slabs,
            'moq' => $moq,
            'gallery' => $gallery,
            'jsData' => $jsData,
            'alsoLike' => $this->cards()->where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)->inRandomOrder()->limit(8)->get(),
            'recent' => $recentIds
                ? $this->cards()->whereIn('id', $recentIds)->get()->sortBy(fn($p) => array_search($p->id, $recentIds))->values()
                : collect(),
            'viewItemScript' => $viewItemScript,
        ])->with('seoOverride', Seo::product($product));
    }

    private function cards()
    {
        return Product::visible()->forCard()->withCount('approvedReviews');
    }

    public function suggestions(Request $request)
    {
        $items = Product::visible()
            ->with(['images', 'category:id,name'])
            ->search($request->query('q'))
            ->latest('id')
            ->limit(6)
            ->get()
            ->map(fn($p) => [
                'name' => $p->name,
                'url' => url('product/' . $p->slug),
                'image' => $p->display_image,
                'category' => $p->category?->name,
                'price' => '₹' . number_format($p->price),
            ]);

        return response()->json($items);
    }

    public function quickView(int $id)
    {
        $product = $this->cards()->with('priceSlabs')->findOrFail($id);

        $slabs = $product->price_type === 'slab'
            ? $product->priceSlabs->whereNull('variant_id')
                ->map(fn($s) => ['min' => (int) $s->min_qty, 'price' => (float) $s->price])
                ->values()
            : collect();

        $moq = max(1, (int) $product->min_qty, (int) ($slabs->first()['min'] ?? 1));

        return view('partials.quick-view', [
            'product' => $product,
            'card' => $product->toCard(),
            'slabs' => $slabs,
            'moq' => $moq,
            'price' => $product->unitPriceFor($moq),
            'images' => $product->images->sortByDesc('is_default')->values(),
        ]);
    }

    public function serviceCentres()
    {
        $centres = \App\Models\ServiceCentre::with(['state', 'city'])->where('status', 1)->inRandomOrder()->get();

        $states = $centres->filter->state
            ->mapWithKeys(fn($c) => [$c->state_id => $c->state->name])
            ->sort();

        return view('front-pages.service-centres', compact('centres', 'states'))->with('seoOverride', Seo::basic('Service Centre'));
    }

    public function page(string $slug)
    {
        $page = \App\Models\DynamicPage::active()->where('slug', $slug)->firstOrFail();
        $setting = \App\Models\Setting::first();

        return view('front-pages.dynamic-page', compact('page', 'setting'))->with('seoOverride', Seo::cms($page));
    }

    public function faqs()
    {
        $faqs = \App\Models\Faq::where('status', 1)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->groupBy('faq_category_id');

        // sirf wahi categories jinme active FAQ hai
        $categories = \App\Models\FaqCategory::whereIn('id', $faqs->keys())
            ->orderBy('id')
            ->get();

        return view('front-pages.faqs', compact('categories', 'faqs'))->with('seoOverride', Seo::faqs($faqs));
    }

    public function blogs(Request $request)
    {
        $categories = \App\Models\Blog::published()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $active = $request->query('category');
        $tag = $request->query('tag');

        $latest = fn() => \App\Models\Blog::published()
            ->orderByDesc('published_at')
            ->orderByDesc('id');

        // featured card sirf "All Stories" par
        $featured = ($active || $tag)
            ? null
            : ($latest()->where('is_featured', 1)->first() ?? $latest()->first());

        $blogs = $latest()
            ->when($active, fn($q) => $q->where('category', $active))
            ->when($tag, fn($q) => $q->where('tags', 'like', '%' . $tag . '%'))
            ->when($featured, fn($q) => $q->where('id', '!=', $featured->id))
            ->paginate(6)
            ->withQueryString()
            ->fragment('blog-latest');

        return view('front-pages.blogs', compact('categories', 'active', 'featured', 'blogs'))->with('seoOverride', Seo::blogs($blogs));
    }

    public function blogDetail(string $slug)
    {
        $blog = \App\Models\Blog::published()->where('slug', $slug)->firstOrFail();

        $others = fn() => \App\Models\Blog::published()
            ->where('id', '!=', $blog->id)
            ->orderByDesc('published_at')
            ->orderByDesc('id');

        $recent = $others()->limit(3)->get();

        // pehle same category wale, kam pade to latest
        $related = $others()->where('category', $blog->category)->limit(5)->get();

        if ($related->count() < 5) {
            $related = $related->concat(
                $others()
                    ->whereNotIn('id', $related->pluck('id'))
                    ->limit(5 - $related->count())
                    ->get()
            );
        }

        return view('front-pages.blog-detail', compact('blog', 'recent', 'related'))->with('seoOverride', Seo::blog($blog));
    }

    public function contact()
    {
        $setting = Setting::current();
        $query = urlencode($setting->business_address ?: 'New Delhi India');

        // admin may save an embed URL or the full <iframe> code; a normal share link can't be framed
        $map = trim((string) $setting->google_map_url);
        if (preg_match('/src=["\']([^"\']+)["\']/', $map, $m)) {
            $map = html_entity_decode($m[1]);
        }
        if (!str_contains($map, '/embed') && !str_contains($map, 'output=embed')) {
            $map = "https://www.google.com/maps?q={$query}&output=embed";
        }

        return view('front-pages.contact', [
            'setting' => $setting,
            'tel' => preg_replace('/[^\d+]/', '', (string) $setting->phone),
            'mapSrc' => $map,
            'directionsUrl' => "https://www.google.com/maps/dir/?api=1&destination={$query}",
            'faqs' => Faq::where('status', 1)->orderBy('sort_order')->limit(5)->get(),
            'types' => self::TYPES,
        ])->with('seoOverride', Seo::basic('Contact Us', 'ContactPage'));
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => ['required', 'max:20', 'regex:/^\+?[0-9\s\-]{10,}$/'],
            'email' => 'required|email|max:150',
            'enquiry_type' => ['required', Rule::in(self::TYPES)],
            'order_id' => 'nullable|string|max:50',
            'message' => 'required|string|max:2000',
        ]);

        $data['topic'] = $data['enquiry_type'];
        unset($data['enquiry_type']);

        ContactEnquiry::create($data + ['ip_address' => $request->ip()]);

        $message = 'Thank you! Your enquiry has been sent.';

        return $request->expectsJson()
            ? response()->json(['message' => $message])
            : back()->with('success', $message);
    }

    public function about()
    {
        return view('front-pages.about', ['about' => \App\Models\AboutSection::keyed()])->with('seoOverride', Seo::basic('About Us', 'AboutPage'));
    }

}