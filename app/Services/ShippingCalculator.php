<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CustomerAddress;
use App\Models\InvoiceSetting;
use App\Models\ShippingSetting;
use Illuminate\Support\Collection;

class ShippingCalculator
{
    /**
     * @param float|null $payable  Raw items total minus coupon discount. Pass it from
     *                             recalculateTotals(); if omitted it is computed here.
     * @return array{charge: float, known: bool, free: bool, zone: ?string}
     * known = false when the zone can't be worked out yet (guest / no default address)
     */
    public static function forCart(Cart $cart, ?float $payable = null): array
    {
        $s = ShippingSetting::first();

        if (!$s) {
            return self::result(0, true);
        }

        // Same basis as the free-delivery progress bar: items total minus coupon discount.
        // Never use $cart->subtotal here, it has tax stripped out in inclusive mode.
        $payable ??= max(0, (float) $cart->items()->sum('total') - (float) $cart->discount);

        // Free delivery overrides every shipping type (and works for guests too)
        if ($s->free_delivery_threshold > 0 && $payable >= (float) $s->free_delivery_threshold) {
            return self::result(0, true, true);
        }

        $address = $cart->customer_id
            ? CustomerAddress::where('customer_id', $cart->customer_id)->where('is_default', 1)->first()
            : null;

        if (!$address) {
            return self::result(0, false);
        }

        $zone = self::zone($address);

        // load(), not loadMissing(): items may have just changed in this request
        $cart->load('items.product.category', 'items.product.subcategory');

        // sub category type, then category type, then the default from settings
        $groups = $cart->items
            ->filter(fn($i) => $i->product)
            ->groupBy(fn($i) => $i->product->subcategory?->shipping_type
                ?: $i->product->category?->shipping_type
                ?: $s->shipping_type);

        $charge = self::byWeight($s, $groups->get(ShippingSetting::TYPE_WEIGHT, collect()), $zone)
            + self::byDimension($s, $groups->get(ShippingSetting::TYPE_DIMENSION, collect()), $zone)
            + self::byPcs($s, $groups->get(ShippingSetting::TYPE_PCS, collect()), $zone);

        return self::result($charge, true, false, $zone);
    }

    protected static function zone(CustomerAddress $address): string
    {
        $company = InvoiceSetting::first();

        if (!$company || !$company->company_state) {
            return 'state';
        }

        if ((int) $address->state_id !== (int) $company->company_state) {
            return 'inter';
        }

        return (int) $address->city_id === (int) $company->company_city ? 'local' : 'state';
    }

    protected static function byWeight(ShippingSetting $s, Collection $items, string $zone): float
    {
        if ($items->isEmpty()) {
            return 0;
        }

        $grams = $items->sum(fn($i) => (int) $i->product->weight * $i->quantity);

        return self::stepped($s, 'weight', $zone, $grams - (int) $s->min_weight, (int) $s->weight_step);
    }

    protected static function byDimension(ShippingSetting $s, Collection $items, string $zone): float
    {
        if ($items->isEmpty()) {
            return 0;
        }

        $divisor = $s->dim_divisor ?: 5000;

        // per piece: the higher of volumetric weight and actual weight
        $grams = $items->sum(function ($i) use ($divisor) {
            $p = $i->product;
            $volumetric = (float) $p->length * (float) $p->width * (float) $p->height / $divisor * 1000;

            return max($volumetric, (int) $p->weight) * $i->quantity;
        });

        return self::stepped($s, 'dim', $zone, $grams - (int) $s->min_dim_weight, (int) $s->dim_step);
    }

    protected static function byPcs(ShippingSetting $s, Collection $items, string $zone): float
    {
        if ($items->isEmpty()) {
            return 0;
        }

        $extra = (int) $items->sum('quantity') - (int) $s->min_pcs;

        return self::stepped($s, 'pcs', $zone, $extra, 1);
    }

    // base charge plus one extra charge for every started step above the minimum
    protected static function stepped(ShippingSetting $s, string $type, string $zone, float $extra, int $step): float
    {
        $steps = $step > 0 ? (int) ceil(max(0, $extra) / $step) : 0;

        return (float) $s->{"{$type}_{$zone}_charge"} + $steps * (float) $s->{"{$type}_{$zone}_extra"};
    }

    protected static function result(float $charge, bool $known, bool $free = false, ?string $zone = null): array
    {
        return ['charge' => round($charge, 2), 'known' => $known, 'free' => $free, 'zone' => $zone];
    }
}