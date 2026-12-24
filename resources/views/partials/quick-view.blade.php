@php
  $mrp = (float) $product->mrp;
  $off = $mrp > $price ? (int) round((($mrp - $price) / $mrp) * 100) : 0;
  $inStock = $product->stock >= $moq;
@endphp

<div class="pvp-grid">
  <div class="pvp-visual">
    <img class="pvp-main-img" src="{{ $images->first() ? asset('storage/' . $images->first()->image) : $card['img_url'] }}" alt="{{ $product->name }}" />

    @if ($card['badge'])
      <span class="pvp-badge">{{ $card['badge'][2] }}</span>
    @endif

    @if ($images->count() > 1)
      <div class="pvp-thumbs" style="display:flex;gap:8px;margin-top:10px;overflow-x:auto;">
        @foreach ($images as $img)
          <button type="button" class="pvp-thumb" data-src="{{ asset('storage/' . $img->image) }}"
            style="flex:0 0 60px;height:60px;padding:0;border:1px solid #ddd;background:none;cursor:pointer;">
            <img src="{{ asset('storage/' . ($img->thumb ?? $img->image)) }}" alt="" style="width:100%;height:100%;object-fit:cover;" />
          </button>
        @endforeach
      </div>
    @endif
  </div>

  <div class="pvp-content" data-mrp="{{ $mrp }}" data-base="{{ (float) $product->price }}" data-slabs="{{ $slabs->toJson() }}">
    <div class="pvp-meta">
      <span class="pvp-cat">{{ $product->category?->name }}</span>
      @if ($card['rate'])
        <span class="pvp-rate"><i class="fa-solid fa-star"></i> {{ $card['rate'] }} ({{ $product->approved_reviews_count }})</span>
      @endif
    </div>

    <h3 class="pvp-title">{{ $product->name }}</h3>

    <div class="pvp-price">
      <span class="price-now">₹{{ number_format($price) }}</span>
      <del class="price-old" @if (!$off) style="display:none" @endif>₹{{ number_format($mrp) }}</del>
      <span class="price-off" @if (!$off) style="display:none" @endif>{{ $off }}% OFF</span>
    </div>

    @if ($product->short_description)
      <p class="pvp-desc">{{ \Illuminate\Support\Str::limit(strip_tags($product->short_description), 180) }}</p>
    @endif

    @if ($moq > 1)
      <p class="pvp-desc">Minimum order quantity: {{ $moq }}</p>
    @endif

    @if (!$inStock)
      <p class="pvp-desc">Out of stock</p>
    @elseif ($card['has_options'])
      <a href="{{ $card['url'] }}" class="btn btn-black pvp-buy">
        Select Options <i class="fa-solid fa-arrow-right-long"></i>
      </a>
    @else
      <div class="pvp-actions">
        <div class="pvp-qty qty">
          <button type="button" class="qty-minus" aria-label="Decrease quantity"><i class="fa-solid fa-minus"></i></button>
          <input type="text" class="qty-input" value="{{ $moq }}" data-min="{{ $moq }}" data-max="{{ (int) $product->stock }}" readonly />
          <button type="button" class="qty-plus" aria-label="Increase quantity"><i class="fa-solid fa-plus"></i></button>
        </div>
        <button type="button" class="btn btn-outline-black pvp-cart js-add-cart" data-id="{{ $product->id }}" data-qty="{{ $moq }}">
          Add to Cart
        </button>
      </div>

      <button type="button" class="btn btn-black pvp-buy js-buy-now" data-id="{{ $product->id }}" data-qty="{{ $moq }}">
        Buy Now <i class="fa-solid fa-arrow-right-long"></i>
      </button>
    @endif

    <a href="{{ $card['url'] }}" style="display:inline-block;margin-top:12px;text-decoration:underline;">View full details</a>
  </div>
</div>