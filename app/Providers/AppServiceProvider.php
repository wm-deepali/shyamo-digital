<?php

namespace App\Providers;

use App\Models\Announcement;
use App\Models\Attribute;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Collection;
use App\Models\GiftingOccasion;
use App\Models\GoogleSetting;
use App\Models\OfferModal;
use App\Models\SeoPage;
use App\Models\Setting;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;


class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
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

                // ── Header / hamburger menus (cached, cleared from the models' saved/deleted events) ──

                // Shop by Style: parent categories + active subcategories
                $navCategories = Cache::rememberForever(Category::NAV_CACHE_KEY, fn () =>
                    Category::active()->parents()
                        ->where('show_in_navbar', 1)
                        ->orderBy('sort_order')->orderBy('id')
                        ->with(['children' => fn ($q) => $q->where('status', 1)->orderBy('sort_order')->orderBy('id')])
                        ->get(['id', 'name', 'slug', 'parent_id', 'sub_title', 'image', 'is_featured'])
                );

                // Shop by Collection > By Occasions
                $navOccasions = Cache::rememberForever('nav.occasions', fn () =>
                    GiftingOccasion::where('status', 1)->orderBy('title')->get(['id', 'title', 'slug'])
                );

                // Shop by Collection > By Pattern / Work / Fabric (any attribute with "show in navbar")
                $navAttributes = Cache::rememberForever('nav.attributes', fn () =>
                    Attribute::where('status', 1)->where('show_in_navbar', 1)
                        ->with(['values' => fn ($q) => $q->orderBy('id')])
                        ->orderBy('id')->get()
                        ->filter(fn ($a) => $a->values->isNotEmpty())->values()
                );

                // Explore What's Trending (+ the "Premium Suits Collection" link)
                $navCollections = Cache::rememberForever('nav.collections', fn () =>
                    Collection::where('status', 1)->where('show_in_navbar', 1)
                        ->orderBy('sort_order')->orderBy('id')->get(['id', 'name', 'slug'])
                );

                // Shop by Collection > By Price: [label, price_min, price_max] (0 = no limit)
                $navPriceRanges = [
                    ['Under ₹2,999', 0, 2999],
                    ['₹3,000 - ₹5,999', 3000, 5999],
                    ['₹6,000 - ₹9,999', 6000, 9999],
                    ['₹10,000 - ₹14,999', 10000, 14999],
                    ['₹15,000 & Above', 15000, 0],
                ];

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
                    'navCategories' => $navCategories,
                    'navOccasions' => $navOccasions,
                    'navAttributes' => $navAttributes,
                    'navCollections' => $navCollections,
                    'navPriceRanges' => $navPriceRanges,
                ];

                $request->attributes->set('view_shared', $shared);
            }

            $view->with($shared);
        });
    }
}