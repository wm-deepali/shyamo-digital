@php
  $lines = ($miniCart->items ?? collect())->filter(fn($i) => $i->product);
  $subtotal = (float) $lines->sum('total');
  $threshold = (float) (\App\Models\ShippingSetting::first()?->free_delivery_threshold ?? 0);
  $left = max(0, $threshold - ($subtotal - (float) ($miniCart->discount ?? 0)));
@endphp
<div class="model cart-pop">
  <button class="close" type="button">
    <p>Close</p>
    <svg width="20" height="20" viewBox="0 0 26 26" fill="none">
      <path d="M0.5 0.5L25.5 25.5M0.5 25.5L25.5 0.5" stroke="black" stroke-linecap="round" stroke-linejoin="round" />
    </svg>
  </button>

  <div class="model-body">
    <div class="cp-head">
      <h3>My Cart <span>{{ $lines->count() }} {{ Str::plural('item', $lines->count()) }}</span></h3>
    </div>

    @if ($lines->isNotEmpty())
      <ul class="cp-list">
        @foreach ($lines as $item)
          @php
            $p = $item->product;
            $mrp = (float) ($item->priceVariant->mrp ?? $p->mrp);
            $variant = collect($item->selected_attributes)->pluck('value')->implode(' · ');
          @endphp
          <li class="cp-item">
            <a class="cp-img" href="{{ route('product.show', $p->slug) }}">
              <img src="{{ $item->display_image }}" alt="{{ $p->name }}" width="88" height="88" loading="lazy" />
            </a>
            <div class="cp-info">
              <span class="cp-cat">{{ $p->subcategory->name ?? $p->category->name ?? '' }}</span>
              <h4 class="cp-name"><a href="{{ route('product.show', $p->slug) }}">{{ $p->name }}</a></h4>
              @if ($variant)<span class="cp-variant">{{ $variant }}</span>@endif
              <div class="cp-price">
                <strong>₹{{ number_format($item->price) }}</strong>
                @if ($mrp > $item->price)
                  <del>₹{{ number_format($mrp) }}</del><span class="cp-off">{{ round(($mrp - $item->price) / $mrp * 100) }}% off</span>
                @endif
              </div>
              <div class="cp-actions">
                <div class="qty" role="group" aria-label="Quantity for {{ $p->name }}">
                  <button type="button" class="qty-minus js-qty" data-id="{{ $item->id }}" data-action="minus" aria-label="Decrease quantity" @disabled($item->quantity <= max(1, $p->min_qty))>
                    <i class="fa-solid fa-minus" aria-hidden="true"></i>
                  </button>
                  <input type="text" value="{{ $item->quantity }}" aria-label="Quantity" readonly />
                  <button type="button" class="qty-plus js-qty" data-id="{{ $item->id }}" data-action="plus" aria-label="Increase quantity">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                  </button>
                </div>
                <button type="button" class="cp-remove js-remove" data-id="{{ $item->id }}">
                  <i class="fa-regular fa-trash-can" aria-hidden="true"></i> Remove
                </button>
              </div>
            </div>
          </li>
        @endforeach
      </ul>

      <div class="cp-foot">
        <div class="cp-total"><span>Subtotal</span><strong>₹{{ number_format($subtotal) }}</strong></div>
        <p class="cp-note">
          <i class="fa-solid fa-truck-fast" aria-hidden="true"></i>
          @if ($threshold > 0)
            {{ $left > 0 ? 'Add ₹' . number_format(ceil($left)) . ' more for FREE shipping.' : 'You have unlocked FREE shipping.' }}
          @endif
          Coupons are applied in your bag.
        </p>
        <div class="cp-btns">
          <a href="{{ route('cart') }}" class="btn btn-outline-black">View Cart</a>
          <a href="{{ route('checkout') }}" class="btn btn-black">Checkout</a>
        </div>
      </div>
    @else
      <div class="cp-empty">
        <span class="cp-empty-icon"><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i></span>
        <h3>Your cart is empty</h3>
        <p>Explore chargers, earbuds, cables, power banks and covers.</p>
        <a href="{{ route('products') }}" class="btn btn-black">Shop Accessories</a>
      </div>
    @endif
  </div>
</div>