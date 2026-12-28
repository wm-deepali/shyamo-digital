<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\Group;
use App\Models\Setting;
use App\Models\SeoPage;
use App\Models\Wishlist;
use App\Models\Category;
use App\Models\Attribute;
use App\Models\OfferModal;
use App\Models\Collection;
use App\Models\DeviceBrand;
use App\Models\Announcement;
use App\Models\GoogleSetting;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Collection as SupportCollection;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        \Illuminate\Pagination\Paginator::useBootstrapFour();
        View::composer('*', function ($view) {
            $request = request();

            // Built once per request. Request-scoped, so it is safe under Octane.
            $shared = $request->attributes->get('view_shared');

            if ($shared === null) {
                $name = Route::currentRouteName();
                $customerId = auth('customer')->id();
                $sessionId = $request->hasSession() ? session()->getId() : null;

                $cart = null;
                if ($customerId) {
                    $cart = Cart::where('customer_id', $customerId)->first();
                } elseif ($sessionId) {
                    $cart = Cart::where('session_id', $sessionId)->first();
                }

                $cart?->load([
                    'items.product.category',
                    'items.product.subcategory',
                    'items.product.images',
                    'items.imageVariant.images',
                    'items.priceVariant',
                    'items.stockVariant',
                    'items.addons',
                ]);

                $wishedIds = $customerId
                    ? Wishlist::where('customer_id', $customerId)->pluck('product_id')->all()
                    : [];

                $shared = [
                    'seo' => $name ? SeoPage::forKey($name) : null,
                    'general' => Setting::current(),
                    'miniCart' => $cart ?? new Cart(),
                    'cartCount' => $cart ? (int) $cart->items->sum('quantity') : 0,
                    'wishedIds' => $wishedIds,
                    'wishCount' => count($wishedIds),
                    'announcements' => Announcement::where('status', 1)->orderBy('id')->get(['id', 'title', 'link']),
                    'offerModal' => OfferModal::current(),
                    'googleSetting' => GoogleSetting::current(),
                    'shopMenu' => $this->shopMenu(),
                    'navMenu' => $this->navMenu(),
                    'collectionMenu' => $this->collectionMenu(),
                    'footerCategories' => Category::active()->parents()
                        ->orderByDesc('is_popular')->ordered()->limit(5)->get(),
                    'navCollections' => Collection::where('status', 1)->where('show_in_navbar', 1)->orderBy('sort_order')->get(),
                ];

                $request->attributes->set('view_shared', $shared);
            }

            $view->with($shared);
        });
    }

    // Shop All: every active group, plus every category without a group
    private function shopMenu(): SupportCollection
    {
        $groups = $this->menuGroups()->map(fn($g) => $this->groupItem($g));

        $single = $this->menuCategories()->whereNull('group_id')->get()
            ->toBase()->map(fn($c) => $this->categoryItem($c));

        return $groups->concat($single)->values();
    }

    // Navbar: only what the admin marked "Show in Navbar"
    private function navMenu(): SupportCollection
    {
        $groups = $this->menuGroups(true)->map(fn($g) => $this->groupItem($g));

        $categories = $this->menuCategories()->where('show_in_navbar', 1)->get()
            ->toBase()->map(fn($c) => $this->categoryItem($c));

        return $groups->concat($categories)
            ->sortBy([['sort_order', 'asc'], ['name', 'asc']])
            ->values();
    }

    private function menuGroups(bool $navOnly = false): SupportCollection
    {
        return Group::where('status', 1)
            ->when($navOnly, fn($q) => $q->where('show_in_navbar', 1))
            ->with(['categories' => fn($q) => $q->active()->parents()->ordered()])
            ->orderBy('sort_order')->orderBy('name')
            ->get()
            ->filter(fn($g) => $g->categories->isNotEmpty())
            ->toBase();
    }

    private function menuCategories()
    {
        return Category::active()->parents()
            ->with(['children' => fn($q) => $q->active()->ordered()])
            ->ordered();
    }

    private function groupItem(Group $group): array
    {
        return [
            'name' => $group->name,
            'sort_order' => $group->sort_order,
            'url' => url('products') . '?' . http_build_query(['category' => $group->categories->pluck('slug')->all()]),
            'items' => $group->categories->each(fn($c) => $c->menu_url = url('category/' . $c->slug)),
        ];
    }

    private function categoryItem(Category $category): array
    {
        $url = url('category/' . $category->slug);

        return [
            'name' => $category->name,
            'sort_order' => $category->sort_order,
            'url' => $url,
            'items' => $category->children->each(fn($s) => $s->menu_url = $url . '?sub=' . $s->slug),
        ];
    }

    private function collectionMenu(): SupportCollection
    {
        $link = fn(array $query) => url('products') . '?' . http_build_query($query) . '#listingMain';

        $brands = DeviceBrand::where('status', 1)->where('show_in_navbar', 1)->orderBy('name')->get()->toBase()
            ->map(fn($b) => ['label' => $b->name, 'url' => $link(['device' => [$b->slug]])]);

        $budgets = collect(['0-299' => 'Under ₹299', '300-499' => '₹300 – ₹499', '500-999' => '₹500 – ₹999', '1000-1999' => '₹1,000 – ₹1,999', '2000+' => '₹2,000 & Above'])
            ->map(fn($label, $value) => ['label' => $label, 'url' => $link(['budget' => [$value]])])
            ->values();

        $attributes = Attribute::where('status', 1)->where('show_in_navbar', 1)->with('values')->orderBy('name')->get()->toBase()
            ->map(fn($a) => [
                'title' => 'Shop by ' . $a->name,
                'links' => $a->values->toBase()->map(fn($v) => ['label' => $v->value, 'url' => $link(['attr' => [$a->id => [$v->id]]])]),
            ]);

        return collect([
            ['title' => 'Shop by Phone Model', 'links' => $brands],
            ['title' => 'Shop by Budget', 'links' => $budgets],
        ])
            ->concat($attributes)
            ->filter(fn($col) => $col['links']->isNotEmpty())
            ->values();
    }

}