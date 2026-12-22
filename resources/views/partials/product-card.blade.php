@php $card = $product->toCard(); @endphp
<article class="prod_card">
    <div class="pc-media">
        @if($card['badge'])<span class="pc-badge">{{ $card['badge'][2] }}</span>@endif
        <div class="pc-actions">
            <button type="button" class="pc-act wish-btn" data-id="{{ $product->id }}" aria-label="Add to wishlist"><i class="fa-regular fa-heart"></i></button>
            <button type="button" class="pc-act" data-quick-view data-id="{{ $product->id }}" aria-label="Quick view"><i class="fa-regular fa-eye"></i></button>
        </div>
        <a href="{{ $card['url'] }}" class="pc-link"><img src="{{ $card['img_url'] }}" alt="{{ $card['name'] }}" loading="lazy" /></a>
    </div>
    <div class="pc-body">
        <div class="pc-meta">
            <span class="pc-brand">Goolie</span>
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
            <button type="button" class="pc-cart" data-id="{{ $product->sku ?: $product->id }}" data-name="{{ $card['name'] }}"
                data-toast-title="Added to Cart" data-toast-text="{{ $card['name'] }} has been added to your cart."
                data-toast-type="success">
                Add to Cart
            </button>
            <a href="{{ $card['url'] }}" class="pc-buy">Buy Now</a>
        </div>
    </div>
</article>