@php
  $card = $product->toCard();
  $wishedIds = once(fn() => \App\Models\Wishlist::current()->pluck('product_id')->all());
  $wished = in_array($product->id, $wishedIds);
@endphp
<article class="prod_card">
    <div class="pc-media">
        @if($card['badge'])<span class="pc-badge">{{ $card['badge'][2] }}</span>@endif
        <div class="pc-actions">
            <button type="button" class="pc-act wish-btn js-wish {{ $wished ? 'active' : '' }}" data-id="{{ $product->id }}" aria-label="Add to wishlist" aria-pressed="{{ $wished ? 'true' : 'false' }}"><i class="{{ $wished ? 'fa-solid' : 'fa-regular' }} fa-heart"></i></button>
            <button type="button" class="pc-act" data-quick-view data-id="{{ $product->id }}" aria-label="Quick view"><i class="fa-regular fa-eye"></i></button>
        </div>
        <a href="{{ $card['url'] }}" class="pc-link"><img src="{{ $card['img_url'] }}" alt="{{ $card['name'] }}" loading="lazy" /></a>
    </div>
    <div class="pc-body">
        <div class="pc-meta">
            <span class="pc-brand">{{ ($general->brand_name ?? null) ?: 'Goolie' }}</span>
            @if($card['rate'])
                <span class="pc-rate"><i class="fa-solid fa-star"></i>{{ $card['rate'] }}
                    <small>({{ number_format($product->approved_reviews_count) }})</small></span>
            @endif
        </div>
        <h4 class="pc-name"><a href="{{ $card['url'] }}">{{ $card['name'] }}</a></h4>
        <div class="pc-price">
            <strong class="price-now">{{ $card['price'] }}</strong>
            @if($card['old'])
                <del class="price-old">{{ $card['old'] }}</del>
                <span class="pc-off">{{ $card['save'] }} OFF</span>
            @endif
        </div>
        @if($card['save_amt'])<p class="pc-save">You save {{ $card['save_amt'] }}</p>@endif
        <div class="pc-btns">
            <button type="button" class="pc-cart js-add-cart" data-id="{{ $product->id }}">Add to Cart</button>
            <a href="{{ $card['url'] }}" class="pc-buy js-buy-now" data-id="{{ $product->id }}">Buy Now</a>
        </div>
    </div>
</article>