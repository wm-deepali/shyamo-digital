@extends('layouts.app')
@section('title', 'Cart | Orizaa in Style')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/cart/cart.css') }}">
  <style>
    .pin-result.ok { color: #2e7d32; }
    .pin-result.err { color: #c62828; }
  </style>
@endpush

@php
  $items = $cart ? $cart->items->filter(fn($i) => $i->product)->values() : collect();
  $isEmpty = $items->isEmpty();
  $count = $summary['count'];
  $appliedCode = $summary['coupon_code'];
@endphp

@section('content')

  <section class="cart-secA" @if ($isEmpty) hidden @endif>
    <div class="container">
      <div class="cart-top">
        <ol class="cart-steps" aria-label="Checkout progress">
          <li class="step is-active" aria-current="step">
            <span class="step-icon"><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i></span>
            <span class="step-label">Bag</span>
          </li>
          <li class="step">
            <span class="step-icon"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
            <span class="step-label">Address</span>
          </li>
          <li class="step">
            <span class="step-icon"><i class="fa-solid fa-credit-card" aria-hidden="true"></i></span>
            <span class="step-label">Payment</span>
          </li>
        </ol>
        <span class="secure-tag"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> 100% Secure Checkout</span>
      </div>

      <div class="cart-head">
        <span class="eyebrow">Your Selection</span>
        <h1>My Bag</h1>
        <p>{{ $count }} {{ Str::plural('item', $count) }} · <b>₹{{ number_format($summary['total']) }}</b></p>
      </div>

      <div class="cart-layout">
        <div class="cart-main">

          @if ($freeShip)
            <div class="ship-progress {{ $freeShip['done'] ? 'is-done' : '' }}" style="--p: {{ $freeShip['percent'] }}%">
              <span class="ship-icon"><i class="fa-solid fa-truck-fast" aria-hidden="true"></i></span>
              <p>
                @if ($freeShip['done'])
                  <b>Free shipping unlocked</b><span>Your order is above ₹{{ number_format($freeShip['threshold']) }}</span>
                @else
                  <b>Add ₹{{ number_format($freeShip['remaining']) }} more for free shipping</b>
                  <span>Free shipping on orders above ₹{{ number_format($freeShip['threshold']) }}</span>
                @endif
              </p>
              <div class="ship-bar"><span></span></div>
            </div>
          @endif

          <ul class="cart-list">
            @foreach ($items as $item)
              @php
                $product = $item->product;
                $unit = (float) $item->price;
                $mrp = (float) (($item->priceVariant->mrp ?? $product->mrp) ?: $unit);
                $off = $mrp > $unit ? round(($mrp - $unit) / $mrp * 100) : 0;
                $stock = (int) ($item->stockVariant->stock ?? $product->stock);
                $url = route('product.show', $product->slug ?? $product->id);
              @endphp
              <li class="cart-item" data-item="{{ $item->id }}" data-product="{{ $product->id }}">
                <a class="item-img" href="{{ $url }}">
                  <img src="{{ $item->display_image }}" alt="{{ $product->name }}" width="130" height="173" loading="lazy" />
                </a>
                <div class="item-info">
                  <span class="item-cat">{{ $product->subcategory?->name ?? $product->category?->name }}</span>
                  <h2 class="item-name"><a href="{{ $url }}">{{ $product->name }}</a></h2>

                  @if (!empty($item->selected_attributes))
                    <ul class="item-meta">
                      @foreach ($item->selected_attributes as $attr)
                        <li>
                          <span>{{ $attr['attribute'] ?? '' }}</span>
                          <b>@if (!empty($attr['hex']))<i class="dot" style="--c: {{ $attr['hex'] }}"></i> @endif{{ $attr['value'] ?? '' }}</b>
                        </li>
                      @endforeach
                    </ul>
                  @endif

                  <div class="item-price">
                    <strong>₹{{ number_format($unit) }}</strong>
                    @if ($off > 0)
                      <del>₹{{ number_format($mrp) }}</del><span class="item-off">{{ $off }}% OFF</span>
                    @endif
                  </div>

                  @foreach ($item->addons as $addon)
                    <p class="item-extra">+ ₹{{ number_format($addon->price) }} {{ $addon->detail }}</p>
                  @endforeach

                  @if ($stock <= 5)
                    <p class="item-stock">
                      <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                      {{ $stock > 0 ? "Only {$stock} left in stock" : 'Currently out of stock' }}
                    </p>
                  @endif

                  <p class="item-delivery" style="display:none">
                    <i class="fa-solid fa-truck" aria-hidden="true"></i>
                    Delivery by <b data-eta></b>
                  </p>

                  <div class="item-actions">
                    <div class="cart-qty" role="group" aria-label="Quantity for {{ $product->name }}">
                      <button type="button" class="qty-minus" aria-label="Decrease quantity"><i class="fa-solid fa-minus" aria-hidden="true"></i></button>
                      <input type="text" class="qty-input" value="{{ $item->quantity }}" readonly aria-label="Quantity" />
                      <button type="button" class="qty-plus" aria-label="Increase quantity"><i class="fa-solid fa-plus" aria-hidden="true"></i></button>
                    </div>
                    <button type="button" class="item-link js-move-wish">
                      <i class="fa-regular fa-heart" aria-hidden="true"></i> Move to Wishlist
                    </button>
                    <button type="button" class="item-link is-remove js-remove">
                      <i class="fa-regular fa-trash-can" aria-hidden="true"></i> Remove
                    </button>
                  </div>
                </div>
                <div class="item-total">
                  <span>Item total</span>
                  <strong>₹{{ number_format($item->total) }}</strong>
                </div>
              </li>
            @endforeach
          </ul>

          <a href="{{ route('products') }}" class="continue-link">
            <i class="fa-solid fa-arrow-left-long" aria-hidden="true"></i> Continue Shopping
          </a>
        </div>

        <aside class="cart-summary" aria-label="Order summary">
          <div class="sum-head">
            <h4>Order Summary</h4>
            <span>{{ $count }} {{ Str::plural('item', $count) }}</span>
          </div>

          <div class="box coupon-box">
            <h5><i class="fa-solid fa-ticket" aria-hidden="true"></i> Coupons &amp; Offers</h5>
            <form class="form coupon-form" action="#" method="post" novalidate>
              @csrf
              <div class="form-group">
                <input type="text" id="couponInput" name="coupon_code" placeholder=" " autocomplete="off" />
                <label for="couponInput">Enter coupon code</label>
              </div>
              <button type="submit" class="btn btn-outline-primary">Apply</button>
            </form>

            @if ($appliedCode)
              <div class="coupon-applied">
                <span class="applied-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                <div class="applied-text">
                  <strong>{{ $appliedCode }} applied</strong>
                  <span>You saved ₹{{ number_format($summary['coupon']) }} with this coupon</span>
                </div>
                <button type="button" class="applied-remove" aria-label="Remove coupon {{ $appliedCode }}">Remove</button>
              </div>
            @endif

            @if ($offers->isNotEmpty())
              <p class="offers-title">Available Offers</p>
              <ul class="offer-list">
                @foreach ($offers as $offer)
                  @php $isApplied = $appliedCode && strcasecmp($appliedCode, $offer->code) === 0; @endphp
                  <li class="{{ $isApplied ? 'is-applied' : '' }}">
                    <span class="offer-icon"><i class="fa-solid fa-tag" aria-hidden="true"></i></span>
                    <div class="offer-text">
                      <span class="offer-code">{{ $offer->code }}</span>
                      <p>{{ $offer->headline }}. {{ $offer->terms }}</p>
                    </div>
                    @if ($isApplied)
                      <span class="offer-state">Applied</span>
                    @else
                      <button type="button" class="offer-apply" data-code="{{ $offer->code }}">Apply</button>
                    @endif
                  </li>
                @endforeach
              </ul>
            @endif
          </div>

          <div class="box delivery-box">
            <h5><i class="fa-solid fa-location-dot" aria-hidden="true"></i> Delivery Details</h5>
            <form class="form pin-form" action="{{ route('pincode.check') }}" method="get" novalidate>
              <div class="form-group">
                <input type="text" id="cartPin" name="pincode" inputmode="numeric" maxlength="6" placeholder=" " />
                <label for="cartPin">Pincode</label>
              </div>
              <button type="submit" class="btn btn-outline-primary">Check</button>
            </form>
            <p class="pin-result">
              <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
              <span>Enter your pincode to see delivery time and availability.</span>
            </p>
            <ul class="del-points">
              <li><i class="fa-solid fa-box" aria-hidden="true"></i> Dispatch in 2–4 working days</li>
              <li><i class="fa-solid fa-gem" aria-hidden="true"></i> Tailored orders dispatch in 7–9 days</li>
              <li><i class="fa-solid fa-hand-holding-dollar" aria-hidden="true"></i> Cash on Delivery available</li>
            </ul>
          </div>

          <div class="box price-box">
            <h5>Price Details</h5>
            <dl class="rows">
              <div class="row">
                <dt>Total MRP</dt>
                <dd>₹{{ number_format($summary['total_mrp']) }}</dd>
              </div>
              @if ($summary['mrp_discount'] > 0)
                <div class="row is-green">
                  <dt>Discount on MRP</dt>
                  <dd>−₹{{ number_format($summary['mrp_discount']) }}</dd>
                </div>
              @endif
              @foreach ($summary['addons'] as $label => $amount)
                <div class="row">
                  <dt>{{ $label }}</dt>
                  <dd>+₹{{ number_format($amount) }}</dd>
                </div>
              @endforeach
              @if ($summary['coupon_code'] && $summary['coupon'] > 0)
                <div class="row is-green">
                  <dt>Coupon ({{ $summary['coupon_code'] }})</dt>
                  <dd>−₹{{ number_format($summary['coupon']) }}</dd>
                </div>
              @endif
              @if ($summary['tax'] > 0)
                <div class="row">
                  <dt>GST</dt>
                  <dd>+₹{{ number_format($summary['tax'], 2) }}</dd>
                </div>
              @endif
              <div class="row">
                <dt>Shipping Fee</dt>
                @if ($summary['shipping'] > 0)
                  <dd>+₹{{ number_format($summary['shipping']) }}</dd>
                @elseif (!$summary['shipping_known'])
                  <dd>Calculated at checkout</dd>
                @else
                  <dd class="is-green">Free</dd>
                @endif
              </div>
              <div class="row row-total">
                <dt>Total Amount<small>{{ $summary['tax_inclusive'] ? 'Inclusive of all taxes' : 'Final amount payable' }}</small></dt>
                <dd>₹{{ number_format($summary['total']) }}</dd>
              </div>
            </dl>
            @if ($summary['saved'] > 0)
              <p class="save-chip">
                <i class="fa-solid fa-piggy-bank" aria-hidden="true"></i>
                You are saving ₹{{ number_format($summary['saved']) }} on this order
              </p>
            @endif
            <a href="{{ route('checkout') }}" class="btn btn-primary place-btn">
              Proceed to Address <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
            </a>
            <ul class="pay-methods" aria-label="Accepted payment methods">
              <li title="Visa"><i class="fa-brands fa-cc-visa" aria-hidden="true"></i><span class="sr-only">Visa</span></li>
              <li title="Mastercard"><i class="fa-brands fa-cc-mastercard" aria-hidden="true"></i><span class="sr-only">Mastercard</span></li>
              <li title="UPI and Wallets"><i class="fa-solid fa-mobile-screen-button" aria-hidden="true"></i><span class="sr-only">UPI</span></li>
              <li title="Net Banking"><i class="fa-solid fa-building-columns" aria-hidden="true"></i><span class="sr-only">Net Banking</span></li>
              <li title="Cash on Delivery"><i class="fa-solid fa-indian-rupee-sign" aria-hidden="true"></i><span class="sr-only">Cash on Delivery</span></li>
            </ul>
          </div>

          <a href="https://wa.me/919911645425" target="_blank" rel="noopener" class="cart-help">
            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
            <span>Need help? <b>Chat with our stylists</b></span>
            <i class="fa-solid fa-arrow-right-long go" aria-hidden="true"></i>
          </a>
        </aside>
      </div>

      <div class="cart-bar">
        <div class="bar-total">
          <span>Total</span>
          <strong>₹{{ number_format($summary['total']) }}</strong>
        </div>
        <a href="{{ route('checkout') }}" class="btn btn-primary">
          Proceed to Address <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
        </a>
      </div>
    </div>
  </section>

  <div class="cart-empty" @if (!$isEmpty) hidden @endif>
    <span class="empty-ico"><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i></span>
    <h2>Your bag is empty</h2>
    <p>
      Looks like you have not added anything yet. Explore our latest
      Lucknowi Chikankari unstitched sets, ready to be tailored your way.
    </p>
    <div class="empty-btns">
      <a href="{{ route('products') }}" class="btn btn-primary">Shop Now</a>
      <a href="{{ route('products', ['sort' => 'newest']) }}" class="btn btn-outline-primary">View New Arrivals</a>
    </div>
    <ul class="empty-links">
      <li><a href="{{ route('products') }}">Chikankari Suits</a></li>
      <li><a href="{{ route('products') }}">2-Piece Sets</a></li>
      <li><a href="{{ route('products') }}">With Dupatta</a></li>
      <li><a href="{{ route('products') }}">Wedding Collection</a></li>
    </ul>
  </div>

@endsection

@push('scripts')
  <script>
    $(function () {
      var csrf = $('meta[name="csrf-token"]').attr("content");
      var headers = { "X-CSRF-TOKEN": csrf, "Accept": "application/json" };
      var URL = {
        qty: "{{ route('cart.update-quantity') }}",
        remove: "{{ route('cart.remove', '__ID__') }}",
        apply: "{{ route('cart.apply.coupon') }}",
        removeCoupon: "{{ route('cart.remove.coupon') }}",
        wishlist: "{{ route('wishlist.toggle') }}"
      };
      var busy = false;
      var pinState = null;

      // main.js already binds a client-only qty handler (max 10) on .cart-qty; the server decides here
      $(".cart-qty").off("click", ".qty-plus, .qty-minus");

      var notify = function (type, title, text) {
        if (typeof window.showToast === "function") window.showToast(title, text || "", type);
        else window.alert((title ? title + ": " : "") + (text || ""));
      };

      var failMessage = function (xhr) {
        var j = xhr.responseJSON || {};
        if (j.errors) return j.errors[Object.keys(j.errors)[0]][0];
        if (j.message) return j.message;
        if (xhr.status === 419) return "Your session expired. Please refresh the page.";
        if (xhr.status === 429) return "Too many attempts. Please try again in a minute.";
        return "Something went wrong. Please try again.";
      };

      /* ---------- re-render the page from the server (no full reload) ---------- */
      var paintPin = function () {
        if (!pinState) return;
        var $res = $(".cart-summary .pin-result");
        $(".cart-summary [name=pincode]").val(pinState.pin);
        $res.removeClass("ok err").addClass(pinState.ok ? "ok" : "err");
        $res.find("i").attr("class", pinState.ok ? "fa-solid fa-circle-check" : "fa-solid fa-circle-xmark");
        $res.find("span").text(pinState.msg);
        if (pinState.ok && pinState.etaDate) {
          $(".item-delivery").show().find("[data-eta]").text(pinState.etaDate);
        }
      };

      var refreshCart = function () {
        return $.get(window.location.href).done(function (html) {
          var doc = new DOMParser().parseFromString(html, "text/html");
          var main = doc.querySelector("main");
          if (!main) return;
          $("main").html(main.innerHTML);
          $(".cart-qty").off("click", ".qty-plus, .qty-minus");
          paintPin();
        });
      };
      window.refreshCartPage = refreshCart;

      var afterChange = function (r) {
        if (window.applyCart) window.applyCart(r);
        if (r.coupon_removed && r.coupon_message) notify("warning", "Coupon", r.coupon_message);
        return refreshCart();
      };

      /* ---------- quantity ---------- */
      $(document).on("click", ".cart-item .qty-plus, .cart-item .qty-minus", function () {
        if (busy) return;
        var id = $(this).closest(".cart-item").data("item");
        busy = true;
        $.ajax({
          url: URL.qty, type: "POST", dataType: "json", headers: headers,
          data: { item_id: id, action: $(this).hasClass("qty-plus") ? "plus" : "minus" }
        })
          .done(function (r) { if (r.status) afterChange(r); else notify("error", "Bag", r.message); })
          .fail(function (xhr) { notify("error", "Bag", failMessage(xhr)); })
          .always(function () { busy = false; });
      });

      /* ---------- remove ---------- */
      $(document).on("click", ".cart-item .js-remove", function () {
        if (busy) return;
        var id = $(this).closest(".cart-item").data("item");
        busy = true;
        $.ajax({ url: URL.remove.replace("__ID__", id), type: "DELETE", dataType: "json", headers: headers })
          .done(function (r) {
            if (!r.status) return notify("error", "Bag", r.message);
            notify("success", "Bag", "Item removed from your bag.");
            afterChange(r);
          })
          .fail(function (xhr) { notify("error", "Bag", failMessage(xhr)); })
          .always(function () { busy = false; });
      });

      /* ---------- move to wishlist (guests get the login popup) ---------- */
      $(document).on("click", ".cart-item .js-move-wish", function () {
        if (busy) return;
        var $li = $(this).closest(".cart-item");
        var itemId = $li.data("item"), productId = $li.data("product");
        busy = true;

        var toggle = function () {
          return $.ajax({ url: URL.wishlist, type: "POST", dataType: "json", headers: headers, data: { product_id: productId } });
        };

        toggle()
          .then(function (r) {
            if (!r.success) return $.Deferred().reject({ responseJSON: r });
            // toggle removes when already saved: toggle again so it stays in the wishlist
            return r.added ? r : toggle();
          })
          .then(function () {
            return $.ajax({ url: URL.remove.replace("__ID__", itemId), type: "DELETE", dataType: "json", headers: headers });
          })
          .done(function (r) {
            notify("success", "Wishlist", "Moved to your wishlist.");
            afterChange(r);
          })
          .fail(function (xhr) {
            if (xhr.status === 401) {
              notify("error", "Wishlist", "Please login to use your wishlist.");
              $('[data-model=".login-pop"]').first().trigger("click");
              return;
            }
            notify("error", "Wishlist", failMessage(xhr));
          })
          .always(function () { busy = false; });
      });

      /* ---------- coupons ---------- */
      var applyCoupon = function (code) {
        code = $.trim(code);
        if (!code) return notify("error", "Coupon", "Please enter a coupon code.");
        if (busy) return;
        busy = true;
        $.ajax({ url: URL.apply, type: "POST", dataType: "json", headers: headers, data: { coupon_code: code } })
          .done(function (r) {
            if (!r.status) return notify("error", "Coupon", r.message);
            notify("success", "Coupon", r.message);
            refreshCart();
          })
          .fail(function (xhr) { notify("error", "Coupon", failMessage(xhr)); })
          .always(function () { busy = false; });
      };

      $(document).on("submit", ".coupon-form", function (e) {
        e.preventDefault();
        applyCoupon($(this).find("[name=coupon_code]").val());
      });

      $(document).on("click", ".offer-apply", function () {
        applyCoupon($(this).data("code"));
      });

      $(document).on("click", ".applied-remove", function () {
        if (busy) return;
        busy = true;
        $.ajax({ url: URL.removeCoupon, type: "POST", dataType: "json", headers: headers })
          .done(function () { notify("success", "Coupon", "Coupon removed."); refreshCart(); })
          .fail(function (xhr) { notify("error", "Coupon", failMessage(xhr)); })
          .always(function () { busy = false; });
      });

      /* ---------- pincode ---------- */
      $(document).on("input", ".cart-summary [name=pincode]", function () {
        this.value = this.value.replace(/\D/g, "").slice(0, 6);
      });

      $(document).on("submit", ".cart-summary .pin-form", function (e) {
        e.preventDefault();
        var $form = $(this), $btn = $form.find("button[type=submit]");
        var pin = $.trim($form.find("[name=pincode]").val());

        if (!/^\d{6}$/.test(pin)) {
          pinState = { pin: pin, ok: false, msg: "Please enter a valid 6-digit pincode." };
          return paintPin();
        }

        $btn.prop("disabled", true).text("Checking...");
        $.ajax({ url: $form.attr("action"), type: "GET", dataType: "json", data: { pincode: pin } })
          .done(function (r) {
            if (!r.status) {
              pinState = { pin: pin, ok: false, msg: r.message || "Delivery is not available for this pincode." };
              return;
            }
            var place = [r.district, r.state].filter(Boolean).join(", ");
            var msg = "Delivery available" + (place ? " to " + place : "") + ".";
            if (r.eta_date) msg += " Estimated by " + r.eta_date + ".";
            else if (r.eta) msg += " Delivery in " + r.eta + ".";
            pinState = { pin: pin, ok: true, msg: msg, etaDate: r.eta_date || null };
          })
          .fail(function (xhr) {
            var err = xhr.responseJSON && xhr.responseJSON.errors && xhr.responseJSON.errors.pincode;
            pinState = { pin: pin, ok: false, msg: err ? err[0] : failMessage(xhr) };
          })
          .always(function () {
            $btn.prop("disabled", false).text("Check");
            paintPin();
          });
      });
    });
  </script>
@endpush