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
                ];

                $request->attributes->set('view_shared', $shared);
            }

            $view->with($shared);
        });
    }
}