{{-- Expects $c = Product::toCard() array --}}
<div class="prod_cart" data-card="{{ $c['id'] }}">
    <div class="prod-img">
        <a href="{{ $c['url'] }}" class="prod-link">
            <img src="{{ $c['img_url'] }}" alt="{{ $c['name'] }}" loading="lazy" />
            @if (!empty($c['img_hover']))
                <img src="{{ $c['img_hover'] }}" alt="" loading="lazy" />
            @endif
        </a>

        @if ($c['badge'])
            <span class="prod-badge">{{ $c['badge'][2] }}</span>
        @endif

        <div class="prod-actions">
            <button type="button" class="act-btn wish-btn js-card-wish {{ !empty($c['in_wishlist']) ? 'active' : '' }}"
                data-product="{{ $c['id'] }}" aria-label="Wishlist">
                <i class="{{ !empty($c['in_wishlist']) ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>
            </button>
            <button type="button" class="act-btn quick-btn js-quick" data-product="{{ $c['id'] }}"
                data-model=".product-view-pop" aria-label="Quick view">
                <i class="fa-regular fa-eye"></i>
            </button>
        </div>
    </div>

    <div class="prod-info">
        <div class="prod-meta">
            <span class="prod-cat">{{ $c['brand'] ?? '' }}</span>
            @if ($c['rate'])
                <span class="prod-rate"><i class="fa-solid fa-star"></i> {{ $c['rate'] }}</span>
            @endif
        </div>

        <h5 class="prod-name"><a href="{{ $c['url'] }}">{{ $c['name'] }}</a></h5>

        <div class="prod-price">
            <span class="price-now">{{ $c['price'] }}</span>
            @if ($c['old'])
                <span class="price-old">{{ $c['old'] }}</span>
                <span class="price-off">{{ $c['save'] }} OFF</span>
            @endif
        </div>

        @if (!empty($c['save_amt']))
            <p class="prod-save">You save {{ $c['save_amt'] }}</p>
        @endif

        <div class="prod-btns">
            @if (!$c['in_stock'])
                <button type="button" class="btn btn-outline-black prod-cta" disabled>Out of Stock</button>
            @elseif ($c['has_options'])
                {{-- needs a colour/size choice, so open quick view --}}
                <button type="button" class="btn btn-outline-black prod-cta js-quick" data-product="{{ $c['id'] }}"
                    data-model=".product-view-pop">Select Options</button>
                <a href="{{ $c['url'] }}" class="btn btn-primary prod-cta">Buy Now</a>
            @else
                <button type="button" class="btn btn-outline-black prod-cta js-card-cart" data-id="{{ $c['id'] }}"
                    data-name="{{ $c['name'] }}" data-qty="{{ $c['min_qty'] }}">Add to Cart</button>
                <button type="button" class="btn btn-primary prod-cta js-card-buy" data-id="{{ $c['id'] }}"
                    data-name="{{ $c['name'] }}" data-qty="{{ $c['min_qty'] }}">Buy Now</button>
            @endif
        </div>
    </div>
</div>