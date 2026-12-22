@php
  $mcItems = $miniCart ? $miniCart->items->filter(fn($i) => $i->product) : collect();
  $mcCount = (int) $mcItems->sum('quantity');
@endphp

<div class="cp-head">
  <h3>My Bag <span>{{ $mcCount }} {{ Str::plural('item', $mcCount) }}</span></h3>
</div>

@if ($mcItems->isNotEmpty())
  <ul class="cp-list">
    @foreach ($mcItems as $item)
      @php
        $unit = (float) $item->price;
        $mrp = (float) (($item->priceVariant->mrp ?? $item->product->mrp) ?: $unit);
        $off = $mrp > $unit ? round(($mrp - $unit) / $mrp * 100) : 0;
        $variantText = collect($item->selected_attributes ?? [])->pluck('value')->filter()->implode(' · ');
        $url = route('product.show', $item->product->slug ?? $item->product->id);
      @endphp
      <li class="cp-item" data-item="{{ $item->id }}">
        <a class="cp-img" href="{{ $url }}">
          <img src="{{ $item->display_image }}" alt="{{ $item->product->name }}" width="96" height="128" loading="lazy" />
        </a>
        <div class="cp-info">
          <span class="cp-cat">{{ $item->product->subcategory?->name ?? $item->product->category?->name }}</span>
          <h4 class="cp-name"><a href="{{ $url }}">{{ $item->product->name }}</a></h4>
          @if ($variantText)
            <span class="cp-variant">{{ $variantText }}</span>
          @endif
          <div class="cp-price">
            <strong>₹{{ number_format($unit) }}</strong>
            @if ($off > 0)
              <del>₹{{ number_format($mrp) }}</del><span class="cp-off">{{ $off }}% off</span>
            @endif
          </div>
          <div class="cp-actions">
            <div class="qty" role="group" aria-label="Quantity for {{ $item->product->name }}">
              <button type="button" class="qty-minus" aria-label="Decrease quantity"><i class="fa-solid fa-minus" aria-hidden="true"></i></button>
              <input type="text" inputmode="numeric" value="{{ $item->quantity }}" aria-label="Quantity" readonly />
              <button type="button" class="qty-plus" aria-label="Increase quantity"><i class="fa-solid fa-plus" aria-hidden="true"></i></button>
            </div>
            <button type="button" class="cp-remove"><i class="fa-regular fa-trash-can" aria-hidden="true"></i> Remove</button>
          </div>
        </div>
      </li>
    @endforeach
  </ul>

  <div class="cp-foot">
    <div class="cp-total">
      <span>Subtotal</span>
      <strong>₹{{ number_format($mcItems->sum('total')) }}</strong>
    </div>
    <p class="cp-note">
      <i class="fa-solid fa-truck-fast" aria-hidden="true"></i>
      Shipping and coupons are calculated in your bag and at checkout.
    </p>
    <div class="cp-btns">
      <a href="{{ route('cart') }}" class="btn btn-outline-primary">View Bag</a>
      <a href="{{ route('checkout') }}" class="btn btn-primary">Checkout</a>
    </div>
  </div>
@else
  <div class="cp-empty">
    <span class="cp-empty-icon"><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i></span>
    <h4>Your bag is empty</h4>
    <p>Explore our latest hand-embroidered Chikankari unstitched suits and sets.</p>
    <a href="{{ route('products') }}" class="btn btn-primary">Shop Chikankari Suits</a>
  </div>
@endif