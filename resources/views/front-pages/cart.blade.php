@extends('layouts.app')
@section('title', 'My Bag')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/cart/cart.css') }}">
@endpush

@section('content')
  @php
    $items = ($cart?->items ?? collect())->filter(fn($i) => $i->product);
    $inr = fn($n) => '₹' . number_format($n, fmod(round($n, 2), 1) ? 2 : 0);
    $units = $summary['count'];
  @endphp

  @if ($items->isNotEmpty())
  <section class="cart-secA">
    <div class="container">
      <div class="cart-top">
        <ol class="cart-steps" aria-label="Checkout progress">
          <li class="step is-active" aria-current="step"><span class="step-icon"><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i></span><span class="step-label">Bag</span></li>
          <li class="step"><span class="step-icon"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span><span class="step-label">Address</span></li>
          <li class="step"><span class="step-icon"><i class="fa-solid fa-credit-card" aria-hidden="true"></i></span><span class="step-label">Payment</span></li>
        </ol>
        <span class="secure-tag"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Secure Payments</span>
      </div>

      <div class="cart-head">
        <div class="heading">
          <span>Your Selection</span>
          <h3>My <span>Bag</span></h3>
          <p>{{ $items->count() }} {{ Str::plural('item', $items->count()) }} · {{ $units }} {{ Str::plural('unit', $units) }} · <b>{{ $inr($summary['total']) }}</b></p>
        </div>
      </div>

      <div class="cart-layout">
        <div class="cart-main">
          @if ($freeShip)
            <div class="ship-progress {{ $freeShip['done'] ? 'is-done' : '' }}" style="--p: {{ $freeShip['percent'] }}%">
              <span class="ship-icon"><i class="fa-solid fa-truck-fast" aria-hidden="true"></i></span>
              <p><b>Free Shipping</b><span>On orders above {{ $inr($freeShip['threshold']) }}</span></p>
              <em>{{ $freeShip['done'] ? 'Auto Applied' : 'Add ' . $inr($freeShip['remaining']) . ' more' }}</em>
              <div class="ship-bar"><span></span></div>
            </div>
          @endif

          <ul class="cart-list">
            @foreach ($items as $item)
              @php
                $p = $item->product;
                $price = (float) $item->price;
                $mrp = (float) ($item->priceVariant->mrp ?? $p->mrp);
                $moq = max(1, (int) $p->min_qty);
                $sku = $item->skuVariant->sku ?? $p->sku;
                $stock = (int) ($item->stockVariant->stock ?? $p->stock);

                $slabs = $p->price_type === 'slab' ? $p->priceSlabs->whereNull('variant_id')->sortBy('min_qty') : collect();
                $productQty = $items->where('product_id', $p->id)->sum('quantity');
                $current = $slabs->where('min_qty', '<=', $productQty)->last();
                $next = $slabs->firstWhere('min_qty', '>', $productQty);
              @endphp
              <li class="cart-item">
                <a class="item-img" href="{{ route('product.show', $p->slug) }}">
                  <img src="{{ $item->display_image }}" alt="{{ $p->name }}" width="92" height="92" loading="lazy" />
                </a>
                <div class="item-info">
                  <span class="item-cat">{{ $p->subcategory->name ?? $p->category->name ?? '' }}</span>
                  <h4 class="item-name"><a href="{{ route('product.show', $p->slug) }}">{{ $p->name }}</a></h4>
                  <ul class="item-meta">
                    @if ($sku)<li><span>SKU</span><b>{{ $sku }}</b></li>@endif
                    @foreach ($item->selected_attributes ?? [] as $a)
                      <li><span>{{ $a['attribute'] }}</span><b>@if (!empty($a['hex']))<i class="dot" style="--c: {{ $a['hex'] }}"></i> @endif{{ $a['value'] }}</b></li>
                    @endforeach
                    @foreach ($item->addons as $addon)
                      <li><span>Add-on</span><b>{{ $addon->detail }} (+{{ $inr($addon->price) }})</b></li>
                    @endforeach
                    <li><span>MOQ</span><b>{{ $moq }} {{ Str::plural('Unit', $moq) }}</b></li>
                  </ul>
                  <div class="item-price">
                    <strong>{{ $inr($price) }}</strong>
                    @if ($mrp > $price)
                      <del>{{ $inr($mrp) }}</del><span class="item-off">{{ round(($mrp - $price) / $mrp * 100) }}% OFF MRP</span>
                    @endif
                  </div>
                  <div class="item-notes">
                    @if ($current)
                      <p class="item-extra">
                        Bulk price for {{ $current->max_qty ? $current->min_qty . ' – ' . $current->max_qty : $current->min_qty . '+' }} units
                        @if ($mrp > $price) · Margin {{ $inr($mrp - $price) }} per unit @endif
                      </p>
                    @endif
                    <p class="item-stock">
                      <i class="fa-solid fa-circle" aria-hidden="true"></i>
                      {{ $stock <= 0 ? 'Out of stock' : ($stock < $item->quantity ? "Only {$stock} units available" : 'In stock') }}
                    </p>
                    @if ($next)
                      <p class="item-delivery">
                        <i class="fa-solid fa-arrow-trend-down" aria-hidden="true"></i>
                        Add {{ $next->min_qty - $productQty }} more units to get <b>{{ $inr($next->price) }} per unit</b>
                      </p>
                    @elseif ($p->delivery_time)
                      <p class="item-delivery"><i class="fa-solid fa-truck-fast" aria-hidden="true"></i> Dispatch time: {{ $p->delivery_time }}</p>
                    @endif
                  </div>
                  <div class="item-actions">
                    <div class="cart-qty" role="group" aria-label="Quantity for {{ $p->name }}">
                      <button type="button" class="qty-minus js-qty" data-id="{{ $item->id }}" data-action="minus" aria-label="Decrease quantity" @disabled($item->quantity <= $moq)>
                        <i class="fa-solid fa-minus" aria-hidden="true"></i>
                      </button>
                      <input type="text" class="qty-input" value="{{ $item->quantity }}" aria-label="Quantity" readonly />
                      <button type="button" class="qty-plus js-qty" data-id="{{ $item->id }}" data-action="plus" aria-label="Increase quantity">
                        <i class="fa-solid fa-plus" aria-hidden="true"></i>
                      </button>
                    </div>
                    <button type="button" class="item-link js-later" data-id="{{ $item->id }}" data-product="{{ $p->id }}" data-wished="{{ in_array($p->id, $wishedIds) ? 1 : 0 }}">
                      <i class="fa-regular fa-heart" aria-hidden="true"></i> Save for Later
                    </button>
                    <button type="button" class="item-link is-remove js-remove" data-id="{{ $item->id }}">
                      <i class="fa-regular fa-trash-can" aria-hidden="true"></i> Remove
                    </button>
                  </div>
                </div>
                <div class="item-total">
                  <span>Item total</span>
                  <strong>{{ $inr($item->total) }}</strong>
                  <em>{{ $item->quantity }} units × {{ $inr($price + $item->addons->sum('price')) }}</em>
                </div>
              </li>
            @endforeach
          </ul>

          @if ($items->contains(fn($i) => $i->product->min_qty > 1))
            <p class="cart-note"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i> Quantity cannot go below each product's minimum order.</p>
          @endif

          <a href="{{ route('products') }}" class="continue-link"><i class="fa-solid fa-arrow-left-long" aria-hidden="true"></i> Continue Shopping</a>
        </div>

        <aside class="cart-summary" aria-label="Order summary">
          <div class="sum-head">
            <h4>Order Summary</h4>
            <span>{{ $items->count() }} {{ Str::plural('item', $items->count()) }}</span>
          </div>

          <div class="box coupon-box">
            <h5><i class="fa-solid fa-ticket" aria-hidden="true"></i> Coupons &amp; Offers</h5>
            <form class="form coupon-form" action="{{ route('cart.apply.coupon') }}" method="post" novalidate>
              <div class="form-group">
                <input type="text" id="couponInput" name="coupon_code" placeholder=" " autocomplete="off" />
                <label for="couponInput">Enter coupon code</label>
              </div>
              <button type="submit" class="btn btn-outline-black">Apply</button>
            </form>

            @if ($summary['coupon_code'])
              <div class="coupon-applied">
                <span class="applied-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                <div class="applied-text">
                  <strong>{{ $summary['coupon_code'] }} applied</strong>
                  <span>You saved {{ $inr($summary['coupon']) }} with this coupon</span>
                </div>
                <button type="button" class="applied-remove" aria-label="Remove coupon">Remove</button>
              </div>
            @endif

            @if ($offers->isNotEmpty() || $freeShip)
              <p class="offers-title">Available Offers</p>
              <ul class="offer-list">
                @foreach ($offers as $offer)
                  @php $applied = $summary['coupon_code'] === $offer->code; @endphp
                  <li class="{{ $applied ? 'is-applied' : '' }}">
                    <span class="offer-icon"><i class="fa-solid fa-tags" aria-hidden="true"></i></span>
                    <div class="offer-text"><span class="offer-code">{{ $offer->code }}</span><p>{{ $offer->offer_text }}</p></div>
                    @if ($applied)
                      <span class="offer-state">Applied</span>
                    @else
                      <button type="button" class="offer-apply" data-code="{{ $offer->code }}">Apply</button>
                    @endif
                  </li>
                @endforeach
                @if ($freeShip)
                  <li class="{{ $freeShip['done'] ? 'is-applied' : '' }}">
                    <span class="offer-icon"><i class="fa-solid fa-truck-fast" aria-hidden="true"></i></span>
                    <div class="offer-text"><span class="offer-code">Free Shipping</span><p>On orders above {{ $inr($freeShip['threshold']) }}</p></div>
                    @if ($freeShip['done'])<span class="offer-state">Auto Applied</span>@endif
                  </li>
                @endif
              </ul>
            @endif
          </div>

          <div class="box delivery-box">
            <h5><i class="fa-solid fa-location-dot" aria-hidden="true"></i> Check Delivery</h5>
            <form class="form pin-form" action="{{ route('pincode.check') }}" method="get" novalidate>
              <div class="form-group">
                <input type="text" id="cartPin" name="pincode" inputmode="numeric" maxlength="6" placeholder=" " />
                <label for="cartPin">Pincode</label>
              </div>
              <button type="submit" class="btn btn-outline-black">Check</button>
            </form>
            <p class="pin-result"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> <span>Enter your pincode to see delivery time for bulk orders.</span></p>
            <ul class="del-points">
              <li><i class="fa-solid fa-truck-fast" aria-hidden="true"></i> Bulk orders shipped across India</li>
              <li><i class="fa-solid fa-file-invoice" aria-hidden="true"></i> GST invoice with every order</li>
              <li><i class="fa-solid fa-box-open" aria-hidden="true"></i> Packed in retail-ready cartons</li>
            </ul>
          </div>

          <div class="box price-box">
            <h5>Price Details</h5>
            <dl class="rows">
              <div class="row"><dt>Total MRP</dt><dd>{{ $inr($summary['total_mrp']) }}</dd></div>
              @if ($summary['mrp_discount'] > 0)
                <div class="row is-green"><dt>Wholesale Discount</dt><dd>−{{ $inr($summary['mrp_discount']) }}</dd></div>
              @endif
              @foreach ($summary['addons'] as $label => $amount)
                <div class="row"><dt>{{ $label }}</dt><dd>{{ $inr($amount) }}</dd></div>
              @endforeach
              @if ($summary['coupon'] > 0)
                <div class="row is-green"><dt>Coupon ({{ $summary['coupon_code'] }})</dt><dd>−{{ $inr($summary['coupon']) }}</dd></div>
              @endif
              @if ($summary['tax'] > 0)
                <div class="row"><dt>GST</dt><dd>{{ $inr($summary['tax']) }}</dd></div>
              @endif
              <div class="row">
                <dt>Shipping Fee</dt>
                @if (!$summary['shipping_known'])
                  <dd>Calculated at checkout</dd>
                @elseif ($summary['shipping'] > 0)
                  <dd>{{ $inr($summary['shipping']) }}</dd>
                @else
                  <dd class="is-green">Free</dd>
                @endif
              </div>
              <div class="row row-total">
                <dt>Total Amount<small>{{ $units }} units · {{ $summary['tax_included'] > 0 ? 'incl. ' . $inr($summary['tax_included']) . ' GST' : 'GST invoice on every order' }}</small></dt>
                <dd>{{ $inr($summary['total']) }}</dd>
              </div>
            </dl>
            @if ($summary['saved'] > 0)
              <p class="save-chip"><i class="fa-solid fa-piggy-bank" aria-hidden="true"></i> You are saving {{ $inr($summary['saved']) }} on this order</p>
            @endif
            <a href="{{ route('checkout') }}" class="btn btn-black place-btn">Proceed to Address <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i></a>
            <ul class="pay-methods" aria-label="Accepted payment methods">
              <li title="Visa"><i class="fa-brands fa-cc-visa" aria-hidden="true"></i><span class="sr-only">Visa</span></li>
              <li title="Mastercard"><i class="fa-brands fa-cc-mastercard" aria-hidden="true"></i><span class="sr-only">Mastercard</span></li>
              <li title="UPI"><i class="fa-solid fa-mobile-screen-button" aria-hidden="true"></i><span class="sr-only">UPI</span></li>
              <li title="Net Banking"><i class="fa-solid fa-building-columns" aria-hidden="true"></i><span class="sr-only">Net Banking</span></li>
            </ul>
          </div>

          @if ($general->whatsapp_url)
            <a href="{{ $general->whatsapp_url }}" target="_blank" rel="noopener" class="cart-help">
              <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
              <span>Need a bigger quantity? <b>Talk to our team</b></span>
              <i class="fa-solid fa-arrow-right-long go" aria-hidden="true"></i>
            </a>
          @endif
        </aside>
      </div>

      <div class="cart-bar">
        <div class="bar-total"><span>Total</span><strong>{{ $inr($summary['total']) }}</strong></div>
        <a href="{{ route('checkout') }}" class="btn btn-black">Proceed to Address <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i></a>
      </div>
    </div>
  </section>
  @else
  <div class="cart-empty">
    <span class="empty-ico"><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i></span>
    <div class="heading">
      <span>My Bag</span>
      <h3>Your Bag is <span>Empty</span></h3>
      <p>Add chargers, earbuds, cables and power banks to your bag.</p>
    </div>
    <div class="empty-btns">
      <a href="{{ route('products') }}" class="btn btn-black">Shop All Products</a>
      <a href="{{ route('products', ['sort' => 'newest']) }}" class="btn btn-outline-black">Explore New Arrivals</a>
    </div>
    <ul class="empty-links">
      @foreach (\App\Models\Category::active()->parents()->ordered()->take(5)->get() as $category)
        <li><a href="{{ route('category.show', $category->slug) }}">{{ $category->name }}</a></li>
      @endforeach
    </ul>
  </div>
  @endif
@endsection

@push('scripts')
  <script>
    $(window).on("load", function () {
      setInterval(function () { $("header").addClass("header-fixed"); }, 100);
    });
  </script>
@endpush