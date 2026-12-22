<?php

namespace App\Http\Controllers;

use App\Models\{Attribute, Category, CategoryAttribute, Collection, DeviceBrand, Product};
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function home()
    {
        return view('front-pages.home');
    }

    public function categories()
    {
        $categories = Category::active()->parents()->ordered()->get();
        $deviceBrands = DeviceBrand::where('status', 1)->orderBy('sort_order')->orderBy('name')->get();

        return view('front-pages.categories', compact('categories', 'deviceBrands'));
    }

    public function category(Request $request, string $slug)
    {
        $category = Category::active()->where('slug', $slug)->firstOrFail();
        $subCategories = $category->children()->active()->ordered()->get();
        $activeSub = $subCategories->firstWhere('slug', $request->query('sub'));

        $filterAttributes = CategoryAttribute::with('attribute.values')
            ->whereIn('category_id', $subCategories->pluck('id')->push($category->id))
            ->where('status', 1)
            ->orderBy('sort_order')
            ->get()
            ->unique('attribute_id')
            ->filter(fn($ca) => $ca->attribute && $ca->attribute->values->isNotEmpty());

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

        return view('front-pages.category-listing', [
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
        ]);
    }

    public function products(Request $request)
    {
        $categoryTree = Category::active()->parents()->ordered()
            ->with(['children' => fn($q) => $q->active()->ordered()])->get();

        $attributes = Attribute::with('values')->whereIn('name', ['Usage', 'Wattage', 'Port Type'])->get()->keyBy('name');

        $query = $this->cards();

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
        ]);
    }

    private function cards()
    {
        return Product::visible()->forCard()->withCount('approvedReviews');
    }
}