@extends('layouts.app')
@section('title', ($product->meta_title ?: $product->name) . ' | ' . ($general->site_name ?: 'Orizaa in Style'))

@push('styles')
  <meta name="description"
    content="{{ $product->meta_description ?: Str::limit(strip_tags((string) $product->short_description), 155) }}">
  <meta property="og:type" content="product">
  <meta property="og:site_name" content="{{ $general->site_name ?: 'Orizaa in Style' }}">
  <meta property="og:title" content="{{ $product->meta_title ?: $product->name }}">
  <meta property="og:image" content="{{ $product->display_image }}">
  <link rel="stylesheet" href="{{ asset('assets/sass/detail/detail.css') }}">
  <style>
    .pin-result.ok {
      color: #2e7d32;
    }

    .pin-result.err {
      color: #c62828;
    }

    .pin-form button[disabled] {
      opacity: .6;
      pointer-events: none;
    }

    .btn[disabled] {
      opacity: .55;
      cursor: not-allowed;
    }
  </style>
@endpush

@php
  $slides = $images->map(fn($i) => ['full' => asset('storage/' . $i->image), 'thumb' => asset('storage/' . ($i->thumb ?? $i->image))]);
  if ($slides->isEmpty())
    $slides = collect([['full' => $product->display_image, 'thumb' => $product->display_image]]);
  $badge = $product->toCard()['badge'];
  $text = fn($v) => $v->value ?? $v->name;
  $reviewTotal = (int) $product->approved_reviews_count;
  $reviewPhotos = $reviews->flatMap(fn($r) => $r->images);
  $photoUrl = fn($i) => asset('storage/' . ($i->image ?? $i->path));
  $reviewTabs = [
    1 => ['All', $reviews],
    2 => ['With Photos', $reviews->filter(fn($r) => $r->images->isNotEmpty())->values()],
    3 => ['5 Star', $reviews->where('rating', 5)->values()],
  ];
  $has = fn($t) => trim(str_replace("\xC2\xA0", ' ', html_entity_decode(strip_tags((string) $t)))) !== '';
  $details = $facts->concat($options)->sortBy('sort_order')
    ->map(fn($s) => [$s->attribute->name, $values[$s->attribute_id]->map($text)->join(', ')])->values();
  if ($product->collections->isNotEmpty())
    $details->push(['Collection', $product->collections->pluck('name')->join(', ')]);
  if ($product->brand)
    $details->push(['Brand', $product->brand->name]);
  $hasChart = $has($sizeChart);

  // WhatsApp / phone come from Admin > Settings (falls back to the old number if nothing is saved)
  $waNumber = preg_replace('/\D+/', '', (string) $general->whatsapp);
  if (strlen($waNumber) === 10)
    $waNumber = '91' . $waNumber;
  if ($waNumber === '')
    $waNumber = '919911645425';
  $callNumber = preg_replace('/[^\d+]/', '', (string) ($general->phone ?: $waNumber));
  $waLink = 'https://wa.me/' . $waNumber . '?text=' . urlencode('Hi, I am interested in ' . $product->name . ' (' . $product->sku . ')');

  $minQty = max(1, (int) $product->min_qty);
  $stockRows = $variantData->where('type', 'stock');
  $hasStockVariants = $stockRows->isNotEmpty();
  $inStock = $hasStockVariants
    ? $stockRows->where('stock', '>=', $minQty)->isNotEmpty()
    : (int) $product->stock >= $minQty;

  $reviewAttr = match ($reviewState) {
    'ok' => 'data-model=".review-pop"',
    'guest' => 'data-model=".login-pop"',
    default => 'data-review-blocked',
  };

  $pd = [
    'id' => $product->id,
    'name' => $product->name,
    'sku' => $product->sku,
    'price' => (float) $product->price,
    'mrp' => (float) ($product->mrp ?: $product->price),
    'stock' => (int) $product->stock,
    'minQty' => $minQty,
    'hasStockVariants' => $hasStockVariants,
    'variants' => $variantData,
    'inWishlist' => $inWishlist,
    'urls' => [
      'cart' => route('cart.add'),
      'cartPage' => route('cart'),
      'wishlist' => route('wishlist.toggle'),
    ],
  ];
@endphp

@section('content')

  <section class="detail-secA">
    <div class="container">

      <ul class="crumb">
        <li><a href="{{ url('/') }}">Home</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li><a href="{{ route('products') }}">All Collections</a></li>
        @if ($product->category)
          <li><i class="fa-solid fa-chevron-right"></i></li>
          <li><a href="{{ route('category.show', $product->category->slug) }}">{{ $product->category->name }}</a></li>
          @if ($product->subcategory)
            <li><i class="fa-solid fa-chevron-right"></i></li>
            <li><a
                href="{{ route('category.show', [$product->category->slug, 'sub' => $product->subcategory->slug]) }}">{{ $product->subcategory->name }}</a>
            </li>
          @endif
        @endif
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li class="current">{{ $product->name }}</li>
      </ul>


      <div class="detail-layout">

        <div class="detail-gallery">
          <div class="thumb-list">
            @foreach ($slides as $slide)
              <button type="button" class="{{ $loop->first ? 'active' : '' }}"
                aria-label="View image {{ $loop->iteration }}"><img src="{{ $slide['thumb'] }}" alt=""
                  loading="lazy" /></button>
            @endforeach
          </div>

          <div class="gallery-main">
            @if ($badge) <span class="gallery-tag">{{ $badge[2] }}</span> @endif
            <div class="swiper detailMain">
              <div class="swiper-wrapper">
                @foreach ($slides as $slide)
                  <div class="swiper-slide">
                    <a href="{{ $slide['full'] }}" class="gallery-img glightbox" data-gallery="product"><img
                        src="{{ $slide['full'] }}" alt="{{ $product->name }}" @if (!$loop->first) loading="lazy"
                        @endif /></a>
                  </div>
                @endforeach
              </div>
            </div>
            <button type="button" class="g-prev" aria-label="Previous image"><i
                class="fa-solid fa-chevron-left"></i></button>
            <button type="button" class="g-next" aria-label="Next image"><i
                class="fa-solid fa-chevron-right"></i></button>
            <span class="gallery-counter">01 / {{ str_pad($slides->count(), 2, '0', STR_PAD_LEFT) }}</span>
          </div>
        </div>

        <div class="detail-info">


          <span class="eyebrow">{{ $product->subcategory?->name ?? $product->category?->name }}</span>
          <h1>{{ $product->name }}</h1>

          <div class="info-rate">
            @if ($product->approved_reviews_count)
              <span class="rate-pill"><i class="fa-solid fa-star"></i> {{ number_format($product->avg_rating, 1) }}</span>
              <a href="#reviews" class="rate-count">{{ $product->approved_reviews_count }}
                {{ Str::plural('Review', $product->approved_reviews_count) }}</a>
            @endif
            <span class="info-sku">SKU: <span data-sku>{{ $product->sku }}</span></span>
          </div>

          <div class="info-price">
            <span class="price-now" data-price-now>₹{{ number_format($product->price) }}</span>
            <span class="price-old" data-price-old @if (!$product->discount_percent) style="display:none"
            @endif>₹{{ number_format($product->mrp) }}</span>
            <span class="price-off" data-price-off @if (!$product->discount_percent) style="display:none"
            @endif>{{ $product->discount_percent }}% OFF</span>
            <p class="price-tax">Inclusive of all taxes<span data-price-save>@if ($product->discount_percent) · You save
            ₹{{ number_format($product->mrp - $product->price) }} @endif</span></p>
          </div>

          <p class="info-desc">{{ strip_tags($product->short_description) }}</p>

          @if ($facts->isNotEmpty())
            <ul class="info-facts">
              @foreach ($facts as $fact)
                <li>
                  <small>{{ $fact->attribute->name }}</small><b>{{ $values[$fact->attribute_id]->map($text)->join(', ') }}</b>
                </li>
              @endforeach
            </ul>
          @endif



          @foreach ($options as $option)
            @php
              $attribute = $option->attribute;
              $list = $values[$option->attribute_id]->values();
              $kind = Str::lower(($attribute->type ?? $attribute->display_type ?? '') . ' ' . $attribute->name);
              $swatch = Str::contains($kind, ['swatch', 'color', 'colour']);
            @endphp
            <div class="opt-group">
              <div class="opt-head">
                <span>{{ $attribute->name }}</span><b class="opt-value">{{ $text($list->first()) }}</b>
              </div>
              <div class="{{ $swatch ? 'opt-swatches' : 'opt-sizes' }}">
                @foreach ($list as $value)
                  <label class="{{ $swatch ? 'opt-swatch' : 'opt-size' }}" title="{{ $text($value) }}">
                    <input type="radio" name="attr[{{ $attribute->id }}]" value="{{ $value->id }}"
                      data-name="{{ $text($value) }}" @checked($loop->first) />
                    @if ($swatch)
                      <span style="--c: {{ $value->hex_code ?? '#cccccc' }}"></span>
                    @else
                      <span>{{ $text($value) }}</span>
                    @endif
                  </label>
                @endforeach
              </div>
            </div>
          @endforeach

          @if ($hasChart)
            <div class="opt-group">
              <div class="opt-head">
                <span>Size Guide</span>
                <button type="button" class="size-guide" data-model=".size-pop"><i class="fa-solid fa-ruler"></i> Size
                  Chart</button>
              </div>
            </div>
          @endif

          @foreach ($product->addons as $addon)
            <div class="opt-group">
              <label class="opt-switch">
                <input type="checkbox" name="addons[]" value="{{ $addon->id }}" data-price="{{ (float) $addon->price }}" />
                <span class="os-text">{{ $addon->detail }}<small>{{ $addon->description }}</small></span>
                <strong>+ ₹{{ number_format($addon->price) }}</strong>
                <span class="os-track"></span>
              </label>
            </div>
          @endforeach

          <p class="info-stock"><i class="fa-solid fa-circle"></i>
            <b>{{ $inStock ? 'In Stock' : 'Out of Stock' }}</b>
            <em data-stock-left @if (!($inStock && !$hasStockVariants && $product->stock <= 5)) style="display:none"
            @endif>Only {{ $product->stock }} left</em>
          </p>

          <div class="info-actions">
            <div class="act-top">
              <div class="qty-box">
                <button type="button" class="qty-minus" aria-label="Decrease quantity"><i
                    class="fa-solid fa-minus"></i></button>
                <input type="text" class="qty-input" value="{{ $minQty }}" readonly aria-label="Quantity" />
                <button type="button" class="qty-plus" aria-label="Increase quantity"><i
                    class="fa-solid fa-plus"></i></button>
              </div>
            </div>

            <div class="act-row">
              <button type="button" data-cart-add data-label="Add to Cart" @disabled(!$inStock)
                class="btn btn-primary">Add to Cart</button>
              <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-primary btn-wa"><i
                  class="fa-brands fa-whatsapp"></i><span>WhatsApp</span></a>
              <button type="button" class="wish-link wish-icon js-wish" aria-label="Add to Wishlist"><i
                  class="fa-regular fa-heart"></i></button>
            </div>

            <div class="act-btns">
              <button type="button" data-cart-buy class="btn btn-primary">Buy Now</button>
            </div>

            <a href="{{ $waLink }}" target="_blank" rel="noopener" class="order-wa">
              <span class="wa-ico"><i class="fa-brands fa-whatsapp"></i></span>
              <span class="wa-txt">
                <b>Order on WhatsApp</b>
                <small>Skip the checkout. Chat with our stylist, get a quick reply.</small>
              </span>
              <i class="fa-solid fa-arrow-right-long wa-arrow"></i>
            </a>
          </div>

          <div class="info-delivery">
            <div class="del-head"><i class="fa-solid fa-location-dot"></i><b>Check Delivery</b></div>
            <form class="pin-form" action="{{ route('pincode.check') }}" method="get" novalidate>
              <input type="text" name="pincode" inputmode="numeric" maxlength="6" pattern="[0-9]{6}"
                placeholder="Enter your pincode" aria-label="Pincode" autocomplete="postal-code" />
              <button type="submit">Check</button>
            </form>
            <p class="pin-result"><i class="fa-solid fa-circle-info"></i><span>Enter your pincode to see delivery time and
                availability.</span></p>
            <ul class="del-points">
              @if ($freeShipping > 0)
                <li><i class="fa-solid fa-truck-fast"></i> Free shipping on orders above ₹{{ number_format($freeShipping) }}
                </li>
              @endif
              <li><i class="fa-solid fa-hand-holding-dollar"></i> Cash on Delivery on selected pincodes</li>
              <li><i class="fa-solid fa-arrow-right-arrow-left"></i> Easy 7-day return and exchange</li>
            </ul>
          </div>

          @if ($coupons->isNotEmpty())
            <div class="info-offers">
              <div class="offers-head">
                <h5>Offers &amp; Coupons</h5>
              </div>
              @foreach ($coupons as $coupon)
                <div class="offer-row">
                  <span class="offer-ico"><i
                      class="fa-solid {{ $coupon->is_percent ? 'fa-tag' : 'fa-indian-rupee-sign' }}"></i></span>
                  <div class="offer-text"><b>{{ $coupon->headline }}</b>
                    @if ($coupon->terms)
                      <p>{{ $coupon->terms }}</p>
                    @endif
                  </div>
                  <button type="button" class="coupon-copy" data-copy="{{ $coupon->code }}" aria-label="Copy coupon code">
                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.8"
                      stroke-linecap="round" stroke-linejoin="round">
                      <rect x="9" y="9" width="11" height="11" rx="2" />
                      <path d="M5 15V6a2 2 0 012-2h9" />
                    </svg>
                    <span>{{ $coupon->code }}</span>
                  </button>
                </div>
              @endforeach
            </div>
          @endif

          <ul class="info-perks">
            <li><i class="fa-solid fa-gem"></i>
              <div><b>Hand Embroidered</b>
                <p>Worked by skilled Lucknowi artisans.</p>
              </div>
            </li>
            <li><i class="fa-solid fa-shield-halved"></i>
              <div><b>Secure Payments</b>
                <p>Safe and trusted checkout.</p>
              </div>
            </li>
            <li><i class="fa-solid fa-arrow-right-arrow-left"></i>
              <div><b>Easy Returns</b>
                <p>7-day return and exchange.</p>
              </div>
            </li>
            <li><i class="fa-solid fa-truck-fast"></i>
              <div><b>Pan-India Delivery</b>
                <p>Reliable and tracked.</p>
              </div>
            </li>
          </ul>

          <div class="info-help">
            <div class="help-text">
              <b>Need help choosing?</b>
              <p>Talk to our styling team about colour, set and tailoring.</p>
            </div>
            <div class="help-links">
              <a href="{{ $waLink }}" class="help-link"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
              <a href="tel:{{ $callNumber }}" class="help-link"><i class="fa-solid fa-phone"></i> Call Us</a>
            </div>
          </div>

          <div class="accordion-wrapper">
            @if ($details->isNotEmpty())
              <div class="accordion-item active">
                <button type="button" class="accordion-header">
                  <h4>Product Details</h4><span class="accordion-icon">+</span>
                </button>
                <div class="accordion-content">
                  <ul class="spec-list">
                    @foreach ($details as [$label, $value])
                      <li><span>{{ $label }}</span><b>{{ $value }}</b></li>
                    @endforeach
                  </ul>
                </div>
              </div>
            @endif

            @if ($has($product->description))
              <div class="accordion-item {{ $details->isEmpty() ? 'active' : '' }}">
                <button type="button" class="accordion-header">
                  <h4>Embroidery &amp; Fabric</h4><span class="accordion-icon">+</span>
                </button>
                <div class="accordion-content">
                  @include('partials.rich-text', ['html' => $product->description])
                </div>
              </div>
            @endif

            @if ($has($product->size_fit) || $hasChart)
              <div class="accordion-item">
                <button type="button" class="accordion-header">
                  <h4>Size &amp; Fit</h4><span class="accordion-icon">+</span>
                </button>
                <div class="accordion-content">
                  @include('partials.info-lines', ['text' => $product->size_fit])
                  @if ($hasChart)
                    <button type="button" class="policy-link" data-model=".size-pop">Open Size Guide <i
                        class="fa-solid fa-arrow-right-long"></i></button>
                  @endif
                </div>
              </div>
            @endif

            @if ($has($product->care_instructions))
              <div class="accordion-item">
                <button type="button" class="accordion-header">
                  <h4>Care Instructions</h4><span class="accordion-icon">+</span>
                </button>
                <div class="accordion-content">
                  @include('partials.info-lines', ['text' => $product->care_instructions])
                </div>
              </div>
            @endif

            @if ($has($product->shipping_delivery))
              <div class="accordion-item">
                <button type="button" class="accordion-header">
                  <h4>Shipping &amp; Delivery</h4><span class="accordion-icon">+</span>
                </button>
                <div class="accordion-content">
                  @include('partials.info-lines', ['text' => $product->shipping_delivery])
                </div>
              </div>
            @endif

            @if ($has($product->returns_exchange))
              <div class="accordion-item">
                <button type="button" class="accordion-header">
                  <h4>Returns &amp; Exchange</h4><span class="accordion-icon">+</span>
                </button>
                <div class="accordion-content">
                  @include('partials.info-lines', ['text' => $product->returns_exchange])
                </div>
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="detail-secB">
    <div class="container">
      <div class="craft-grid">
        <div class="craft-content">
          <div class="heading">
            <span>Behind This Piece</span>
            <h3>Made by Hand,<br /><span>Stitch by Stitch</span></h3>
            <p>Every Orizaa unstitched set is hand-embroidered by master Chikankari artisans of Lucknow.</p>
          </div>
          <ol class="craft-steps">
            <li><span class="step-no">01</span>
              <div><b>Tepchi: The Foundation Stitch</b>
                <p>A fine running stitch worked on the surface, the first step of most Chikankari motifs.</p>
              </div>
            </li>
            <li><span class="step-no">02</span>
              <div><b>Shadow Work</b>
                <p>Stitched on the reverse side so a soft, shadowy outline shows through on the front.</p>
              </div>
            </li>
            <li><span class="step-no">03</span>
              <div><b>The Lace-Like Net</b>
                <p>Fabric threads are gently drawn apart, never cut, to form tiny net-like openings.</p>
              </div>
            </li>
          </ol>
          <ul class="craft-stats">
            <li><b>Lucknow</b><small>Handcrafted origin</small></li>
            <li><b>3-Piece</b><small>Unstitched set</small></li>
            <li><b>Mul Cotton</b><small>Soft, breathable fabric</small></li>
          </ul>
        </div>
        <div class="craft-visual">
          <figure class="craft-photo">
            <img src="{{ asset('assets/images/new/model1.png') }}"
              alt="Lucknowi chikankari embroidery detail on unstitched fabric" loading="lazy" />
            <figcaption class="craft-cap">Handcrafted in Lucknow</figcaption>
          </figure>
          <div class="craft-badge"><small>Artisan Made</small><b>No two outfits are exactly alike</b></div>
        </div>
      </div>
    </div>
  </section>

  <section class="detail-secC" id="reviews">
    <div class="container">
      <div class="heading">
        <span>Customer Reviews</span>
        <h3>What Our <span>Customers Say</span></h3>
        <p>A little love from the women who wear Orizaa.</p>
      </div>

      @if ($reviewTotal)
        <div class="review-summary">
          <div class="rs-score">
            <b>{{ number_format($product->avg_rating, 1) }}</b><span>/ 5</span>
            <div class="rs-stars">
              @for ($i = 1; $i <= 5; $i++)
                <i class="fa-{{ $i <= round($product->avg_rating) ? 'solid' : 'regular' }} fa-star"></i>
              @endfor
            </div>
            <p>Based on {{ $reviewTotal }} {{ Str::plural('review', $reviewTotal) }}</p>
          </div>
          <ul class="rs-bars">
            @foreach ([5, 4, 3, 2, 1] as $star)
              @php $n = (int) ($ratingCounts[$star] ?? 0); @endphp
              <li><span>{{ $star }} <i class="fa-solid fa-star"></i></span>
                <div class="bar"><i style="width: {{ round($n / $reviewTotal * 100) }}%"></i></div><em>{{ $n }}</em>
              </li>
            @endforeach
          </ul>
          <div class="rs-fit">
            <h5>Bought this piece?</h5>
            <p>Share your experience with other customers.</p>
            <button type="button" class="btn btn-primary" {!! $reviewAttr !!}>Write a Review</button>
          </div>
        </div>

        @if ($reviewPhotos->isNotEmpty())
          <div class="review-photos">
            <h5>Customer Photos <span>({{ $reviewPhotos->count() }})</span></h5>
            <div class="rp-grid">
              @foreach ($reviewPhotos as $img)
                @if ($loop->index < 6)
                  @php $more = $loop->index === 5 && $reviewPhotos->count() > 6; @endphp
                  <a href="{{ $photoUrl($img) }}" class="rp-item {{ $more ? 'more' : '' }} glightbox"
                    data-gallery="customer-photos"><img src="{{ $photoUrl($img) }}" alt="Customer photo {{ $loop->iteration }}"
                      loading="lazy" />@if ($more)<span>+{{ $reviewPhotos->count() - 5 }}</span>@endif</a>
                @else
                  <a href="{{ $photoUrl($img) }}" class="glightbox" data-gallery="customer-photos" style="display:none"
                    aria-hidden="true"></a>
                @endif
              @endforeach
            </div>
          </div>
        @endif

        <div class="review-bar">
          <ul class="tab-nav">
            @foreach ($reviewTabs as $n => [$label, $list])
              <li class="{{ $loop->first ? 'active' : '' }}" data-tab="{{ $n }}">{{ $label }}
                ({{ $n === 1 ? $reviewTotal : $list->count() }})</li>
            @endforeach
          </ul>
        </div>

        <div class="tab-nav-content">
          @foreach ($reviewTabs as $n => [$label, $list])
            <div class="tabs {{ $loop->first ? 'active' : '' }}" data-tab="{{ $n }}">
              @if ($list->isEmpty())
                <p class="rev-empty" style="text-align:center;padding:24px 0">No reviews in this tab yet.</p>
              @else
                <div class="swiper-wrap">
                  <div class="swiper fourSlider" data-mob="1.1" data-sm="2.2" data-lg="3" data-xl="3">
                    <div class="swiper-wrapper">
                      @foreach ($list as $review)
                        <div class="swiper-slide">
                          @include('partials.review-card', ['review' => $review, 'gallery' => 'rv-' . $n . '-' . $review->id])
                        </div>
                      @endforeach
                    </div>
                  </div>
                  <div class="swiper-group">
                    <button type="button" class="btn-prev" aria-label="Previous"><svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 5l-7 7 7 7" />
                      </svg></button>
                    <button type="button" class="btn-next" aria-label="Next"><svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 5l7 7-7 7" />
                      </svg></button>
                  </div>
                </div>
              @endif
            </div>
          @endforeach
        </div>
      @else
        <div class="review-empty" style="text-align:center;padding:30px 0">
          <p style="margin-bottom:16px">No reviews yet. Be the first to share your experience.</p>
          <button type="button" class="btn btn-primary" {!! $reviewAttr !!}>Write a Review</button>
        </div>
      @endif
    </div>
  </section>

  @if ($related->isNotEmpty())
    <section class="detail-secD">
      <div class="container">
        <div class="heading">
          <span>Curated for You</span>
          <h3>You May <span>Also Love</span></h3>
          <p>Our most-loved Lucknowi Chikankari unstitched sets, ready to be tailored your way.</p>
        </div>
        <div class="swiper-wrap">
          <div class="swiper fourSlider" data-mob="2" data-sm="2" data-lg="3" data-xl="4">
            <div class="swiper-wrapper">
              @foreach ($related as $item)
                <div class="swiper-slide">
                  @include('partials.product-card', ['c' => $item->toCard()])
                </div>
              @endforeach
            </div>
          </div>
          <div class="swiper-group">
            <button type="button" class="btn-prev" aria-label="Previous"><svg viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M15 5l-7 7 7 7" />
              </svg></button>
            <button type="button" class="btn-next" aria-label="Next"><svg viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 5l7 7-7 7" />
              </svg></button>
          </div>
        </div>
      </div>
    </section>
  @endif

  @if ($recentlyViewed->isNotEmpty())
    <section class="detail-secE">
      <div class="container">
        <div class="heading">
          <span>Picked by You</span>
          <h3>Still on Your <span>Mind?</span></h3>
          <p>Revisit the Chikankari sets that caught your eye and find your perfect match.</p>
        </div>
        <div class="swiper-wrap">
          <div class="swiper fourSlider" data-mob="2" data-sm="2" data-lg="3" data-xl="4">
            <div class="swiper-wrapper">
              @foreach ($recentlyViewed as $item)
                <div class="swiper-slide">
                  @include('partials.product-card', ['c' => $item->toCard()])
                </div>
              @endforeach
            </div>
          </div>
          <div class="swiper-group">
            <button type="button" class="btn-prev" aria-label="Previous"><svg viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M15 5l-7 7 7 7" />
              </svg></button>
            <button type="button" class="btn-next" aria-label="Next"><svg viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 5l7 7-7 7" />
              </svg></button>
          </div>
        </div>
      </div>
    </section>
  @endif

  <!-- STICKY BAR -->
  <div class="detail-sticky" aria-hidden="true">
    <div class="ds-product">
      <img src="{{ $slides->first()['thumb'] }}" alt="{{ $product->name }}" loading="lazy" />
      <div class="ds-text">
        <b>{{ $product->name }}</b>
        <span><strong data-price-now>₹{{ number_format($product->price) }}</strong><em data-price-off @if (!$product->discount_percent) style="display:none" @endif>{{ $product->discount_percent }}% OFF</em></span>
      </div>
    </div>

    <div class="ds-actions">
      <div class="qty-box">
        <button type="button" class="qty-minus" aria-label="Decrease quantity"><i class="fa-solid fa-minus"></i></button>
        <input type="text" class="qty-input" value="{{ $minQty }}" readonly aria-label="Quantity" />
        <button type="button" class="qty-plus" aria-label="Increase quantity"><i class="fa-solid fa-plus"></i></button>
      </div>

      <button type="button" data-cart-add data-label="Add to Cart" @disabled(!$inStock)
        class="btn btn-outline-black ds-cart">Add to Cart</button>

      <button type="button" data-cart-buy class="btn btn-primary ds-buy">Buy Now</button>

      <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-primary btn-wa ds-wa">
        <i class="fa-brands fa-whatsapp"></i>
        <span class="t-desk">Order on WhatsApp</span>
        <span class="t-mob">WhatsApp</span>
      </a>
    </div>
  </div>

  @if ($reviewState === 'ok')
    <!-- ===================== REVIEW POP ===================== -->
    <div class="model review-pop">
      <button type="button" class="close" aria-label="Close review">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <path d="M5 5l14 14M19 5L5 19" />
        </svg>
      </button>
      <div class="model-body">
        <div class="title">
          <h4>Write a Review</h4>
          <p>{{ $product->name }}</p>
        </div>
        <form class="form review-form" action="{{ route('product.review.store', $product) }}" method="post"
          enctype="multipart/form-data">
          @csrf
          <div class="rf-rate">
            <span>Your Rating</span>
            <div class="rate-input">
              <input type="radio" name="rating" id="rate5" value="5" required />
              <label for="rate5" aria-label="5 stars"><i class="fa-solid fa-star"></i></label>
              <input type="radio" name="rating" id="rate4" value="4" />
              <label for="rate4" aria-label="4 stars"><i class="fa-solid fa-star"></i></label>
              <input type="radio" name="rating" id="rate3" value="3" />
              <label for="rate3" aria-label="3 stars"><i class="fa-solid fa-star"></i></label>
              <input type="radio" name="rating" id="rate2" value="2" />
              <label for="rate2" aria-label="2 stars"><i class="fa-solid fa-star"></i></label>
              <input type="radio" name="rating" id="rate1" value="1" />
              <label for="rate1" aria-label="1 star"><i class="fa-solid fa-star"></i></label>
            </div>
          </div>
          <div class="form-group">
            <input type="text" id="rvTitle" name="title" placeholder=" " required />
            <label for="rvTitle">Review Title</label>
          </div>
          <div class="form-group">
            <textarea id="rvText" name="review" placeholder=" " required></textarea>
            <label for="rvText">Tell us about the embroidery, fabric and fit</label>
          </div>
          <div class="rf-upload">
            <label class="upload-box" for="rvPhotos">
              <i class="fa-regular fa-image"></i>
              <b>Add Photos <em>(optional)</em></b>
              <span>Up to 5 photos · JPG, PNG or WebP · max 5MB each</span>
              <input type="file" id="rvPhotos" name="photos[]" accept="image/*" multiple />
            </label>
            <div class="upload-preview"></div>
          </div>
          <div class="rf-submit">
            <button type="submit" class="btn btn-primary">Submit Review</button>
            <p>
              Only verified purchasers can review. Reviews appear after approval.
            </p>
          </div>
        </form>
      </div>
    </div>
  @endif

  @if ($hasChart)
    <!-- ===================== SIZE GUIDE POP ===================== -->
    <div class="model size-pop">
      <button type="button" class="close" aria-label="Close size guide">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <path d="M5 5l14 14M19 5L5 19" />
        </svg>
      </button>
      <div class="model-body">
        <div class="title">
          <h4>Size Guide</h4>
          <p>Choose the size closest to your body measurements.</p>
        </div>
        <div class="size-table-wrap">
          @php
            $raw = (string) ($sizeChart ?? '');
            if ($raw !== strip_tags($raw)) {
              $clean = strip_tags($raw, '<p><br><ul><ol><li><strong><b><em><i><h3><h4><table><thead><tbody><tr><th><td>');
              $clean = preg_replace('/<(\w+)(\s[^>]*)?>/', '<$1>', $clean);
              $clean = str_replace('<table>', '<table class="size-table">', $clean);
            } else {
              $clean = nl2br(e(trim($raw)));
            }
          @endphp
          {!! $clean !!}
        </div>
      </div>
    </div>
  @endif

@endsection

@push('scripts')
  <script>
    $(function () {
      var pad = function (n) {
        return ("0" + n).slice(-2);
      };

      var main = new Swiper(".detailMain", {
        speed: 600,
        navigation: { nextEl: ".g-next", prevEl: ".g-prev" },
        pagination: {
          el: ".gallery-counter",
          type: "fraction",
          formatFractionCurrent: pad,
          formatFractionTotal: pad,
        },
      });

      main.on("slideChange", function () {
        $(".thumb-list button")
          .removeClass("active")
          .eq(main.activeIndex)
          .addClass("active");
      });

      $(document).on("click", ".thumb-list button", function () {
        main.slideTo($(this).index());
      });

      /* ---------- BUYING: options, price, stock, cart, wishlist ---------- */
      var P = @json($pd);

      // Normalize types (JSON may give strings) and make sure variants is an array
      P.variants = $.map(P.variants, function (v) { return v; }).map(function (v) {
        return {
          id: v.id,
          type: v.type,
          sku: v.sku,
          price: v.price !== null && v.price !== undefined && v.price !== "" ? parseFloat(v.price) : null,
          mrp: v.mrp !== null && v.mrp !== undefined && v.mrp !== "" ? parseFloat(v.mrp) : null,
          stock: v.stock !== null && v.stock !== undefined ? parseInt(v.stock, 10) : null,
          values: (v.values || []).map(function (x) { return parseInt(x, 10); }),
          images: v.images || []
        };
      });
      var lightbox = null;
      var $wrapper = $(".detailMain .swiper-wrapper");
      var $thumbList = $(".thumb-list");
      var galleryOriginal = { slides: $wrapper.html(), thumbs: $thumbList.html() };
      var galleryKey = "default";

      var setGallery = function (imgs) {
        var key = imgs && imgs.length ? imgs.map(function (i) { return i.full; }).join("|") : "default";
        if (key === galleryKey) return;
        galleryKey = key;

        if (key === "default") {
          $wrapper.html(galleryOriginal.slides);
          $thumbList.html(galleryOriginal.thumbs);
        } else {
          var slides = "", thumbs = "";
          $.each(imgs, function (i, img) {
            slides += '<div class="swiper-slide"><a href="' + img.full + '" class="gallery-img glightbox" data-gallery="product"><img src="' + img.full + '" alt="' + P.name + '" /></a></div>';
            thumbs += '<button type="button" class="' + (i === 0 ? "active" : "") + '" aria-label="View image ' + (i + 1) + '"><img src="' + img.thumb + '" alt="" /></button>';
          });
          $wrapper.html(slides);
          $thumbList.html(thumbs);
        }

        main.update();
        main.slideTo(0, 0);
        $thumbList.find("button").removeClass("active").eq(0).addClass("active");
        if (lightbox) lightbox.reload();
      };
      var ajaxHeaders = { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"), "Accept": "application/json" };
      var $qty = $(".info-actions .qty-input, .detail-sticky .qty-input");
      var state = { min: P.minQty, max: 1000, ids: {}, canBuy: true };

      var money = function (n) {
        return "₹" + Math.round(n).toLocaleString("en-IN");
      };

      // Uses the site toast from main.js: showToast(title, text, type)
      var notify = function (type, title, text) {
        if (typeof window.showToast === "function") {
          window.showToast(title, text || "", type);
        } else {
          window.alert((title ? title + ": " : "") + (text || ""));
        }
      };

      var failMessage = function (xhr) {
        var j = xhr.responseJSON || {};
        if (j.errors) {
          var k = Object.keys(j.errors)[0];
          return j.errors[k][0];
        }
        if (j.message) return j.message;
        if (xhr.status === 419) return "Your session expired. Please refresh the page and try again.";
        if (xhr.status === 429) return "Too many attempts. Please try again in a minute.";
        return "Something went wrong. Please try again.";
      };

      var selectedValues = function () {
        var ids = [];
        $('.detail-info input[type=radio][name^="attr["]:checked').each(function () {
          ids.push(parseInt(this.value, 10));
        });
        return ids;
      };

      // Same rule the server uses: every value of the variant must be inside the
      // selection; the variant with the most values wins.
      var bestVariant = function (type, sel) {
        var found = null;
        $.each(P.variants, function (_, v) {
          if (v.type !== type || !v.values.length) return;
          var fits = v.values.every(function (id) { return sel.indexOf(id) !== -1; });
          if (fits && (!found || v.values.length > found.values.length)) found = v;
        });
        return found;
      };

      var refresh = function () {
        var sel = selectedValues();
        var v = {
          price_variant_id: bestVariant("price", sel),
          image_variant_id: bestVariant("image", sel),
          stock_variant_id: bestVariant("stock", sel),
          sku_variant_id: bestVariant("sku", sel)
        };

        state.ids = {};
        $.each(v, function (k, row) { if (row) state.ids[k] = row.id; });

        setGallery(v.image_variant_id ? v.image_variant_id.images : null);

        var pv = v.price_variant_id, sv = v.stock_variant_id;
        var addonTotal = 0;
        $('input[name="addons[]"]:checked').each(function () {
          addonTotal += parseFloat($(this).data("price")) || 0;
        });

        var price = (pv && pv.price !== null ? pv.price : P.price) + addonTotal;
        var mrp = (pv && pv.mrp ? pv.mrp : P.mrp) + addonTotal;
        var stock = sv ? sv.stock : P.stock;
        var unavailable = P.hasStockVariants && !sv;
        var inStock = !unavailable && stock >= P.minQty;
        var off = mrp > price ? Math.round((mrp - price) / mrp * 100) : 0;

        $("[data-price-now]").text(money(price));
        $("[data-price-old]").text(money(mrp)).toggle(off > 0);
        $("[data-price-off]").text(off + "% OFF").toggle(off > 0);
        $("[data-price-save]").text(off > 0 ? " · You save " + money(mrp - price) : "");
        $("[data-sku]").text(v.sku_variant_id && v.sku_variant_id.sku ? v.sku_variant_id.sku : P.sku);

        $(".info-stock b").text(unavailable ? "Unavailable" : inStock ? "In Stock" : "Out of Stock");
        $("[data-stock-left]").text("Only " + stock + " left").toggle(inStock && stock <= 5);

        $("[data-cart-add]").each(function () {
          var $b = $(this);
          $b.prop("disabled", !inStock).text(inStock ? $b.data("label") : (unavailable ? "Unavailable" : "Out of Stock"));
        });
        $("[data-cart-buy]").toggle(inStock);

        state.canBuy = inStock;
        state.min = P.minQty;
        state.max = Math.max(P.minQty, Math.min(stock, 1000));
        var q = parseInt($qty.first().val(), 10) || state.min;
        $qty.val(Math.min(Math.max(q, state.min), state.max));
      };

      var updateCounts = function (n) {
        $('[data-model=".cart-pop"] .count').text(n);
        $('.float-link[href*="cart"] .f-count').text(n);
      };

      var payload = function () {
        var data = { product_id: P.id, quantity: parseInt($qty.first().val(), 10) || state.min };
        $.extend(data, state.ids);
        var sel = selectedValues();
        if (sel.length) data.selected_values = sel;
        var addons = $('input[name="addons[]"]:checked').map(function () { return this.value; }).get();
        if (addons.length) data.addon_ids = addons;
        return data;
      };

      var addToCart = function ($btn, onDone) {
        if ($btn.data("busy") || !state.canBuy) return;
        $btn.data("busy", true).prop("disabled", true).text("Adding...");

        $.ajax({ url: P.urls.cart, type: "POST", data: payload(), dataType: "json", headers: ajaxHeaders })
          .done(function (r) {
            if (!r.status) {
              notify("error", "Could not add to cart", r.message);
              return;
            }
            window.applyCart(r);
            if (onDone) return onDone(r);
            notify("success", "Added to Cart", P.name + " has been added to your cart.");
          })
          .fail(function (xhr) {
            notify("error", "Could not add to cart", failMessage(xhr));
          })
          .always(function () {
            $btn.data("busy", false);
            refresh();
          });
      };

      $(document).on("click", "[data-cart-add]", function () {
        addToCart($(this));
      });

      $(document).on("click", "[data-cart-buy]", function () {
        addToCart($(this), function () { window.location.href = P.urls.cartPage; });
      });

      $(document).on("change", '.detail-info input[name^="attr["]', function () {
        $(this).closest(".opt-group").find(".opt-value").text($(this).data("name"));
        refresh();
      });

      $(document).on("change", 'input[name="addons[]"]', refresh);

      $(document).on("click", ".info-actions .qty-plus, .info-actions .qty-minus, .detail-sticky .qty-plus, .detail-sticky .qty-minus", function () {
        var q = parseInt($qty.first().val(), 10) || state.min;
        if ($(this).hasClass("qty-plus")) {
          if (q + 1 > state.max) {
            notify("error", "Quantity", "Only " + state.max + " units available.");
            return;
          }
          q++;
        } else {
          if (q - 1 < state.min) {
            if (state.min > 1) notify("error", "Quantity", "Minimum order quantity is " + state.min + ".");
            return;
          }
          q--;
        }
        $qty.val(q);
      });

      /* ---------- WISHLIST ---------- */
      var setHeart = function ($b, added) {
        $b.toggleClass("active", added).attr("aria-label", added ? "Remove from Wishlist" : "Add to Wishlist");
        $b.find("i").attr("class", added ? "fa-solid fa-heart" : "fa-regular fa-heart");
      };

      $(".js-wish").on("click", function (e) {
        e.preventDefault();
        e.stopPropagation();
        var $b = $(this);
        if ($b.data("busy")) return;
        $b.data("busy", true);

        $.ajax({ url: P.urls.wishlist, type: "POST", data: { product_id: P.id }, dataType: "json", headers: ajaxHeaders })
          .done(function (r) {
            if (!r.success) return notify("error", "Wishlist", r.message);
            setHeart($b, r.added);
            $('[data-wish-count], .float-link[href*="tab-4"] .f-count').text(r.count);
            notify("success", "Wishlist", r.message);
          })
          .fail(function (xhr) {
            notify("error", "Wishlist", failMessage(xhr));
          })
          .always(function () {
            $b.data("busy", false);
          });
      });

      /* ---------- REVIEWS ---------- */
      $(document).on("click", "[data-review-blocked]", function () {
        notify("error", "Review not available", "Only customers who purchased this product can review it, once per purchase.");
      });

      $(document).on("submit", ".review-form", function (e) {
        e.preventDefault();
        var f = this, $f = $(f), $b = $f.find("button[type=submit]");
        var files = $f.find("input[type=file]")[0].files;

        if (files.length > 5) return notify("error", "Photos", "You can upload up to 5 photos.");
        for (var i = 0; i < files.length; i++) {
          if (files[i].size > 5 * 1024 * 1024) return notify("error", "Photos", files[i].name + " is larger than 5MB.");
        }

        $b.prop("disabled", true).text("Submitting...");

        $.ajax({ url: f.action, type: "POST", data: new FormData(f), processData: false, contentType: false, dataType: "json", headers: ajaxHeaders })
          .done(function (r) {
            if (!r.status) return notify("error", "Review", r.message);
            notify("success", "Thank you!", r.message);
            f.reset();
            $f.find(".upload-preview").empty();
            $(".review-pop .close").first().trigger("click");
          })
          .fail(function (xhr) {
            notify("error", "Review", failMessage(xhr));
          })
          .always(function () {
            $b.prop("disabled", false).text("Submit Review");
          });
      });

      setHeart($(".js-wish"), !!P.inWishlist);
      refresh();

      /* ---------- STICKY BAR ---------- */
      var bar = document.querySelector(".detail-sticky");

      if (bar) {
        var DESKTOP_SCROLL = 1200;
        var MOBILE_SCROLL = 300;
        var mq = window.matchMedia("(max-width: 991px)");
        var ticking = false;

        var checkSticky = function () {
          var scrolled = window.pageYOffset || document.documentElement.scrollTop;
          var limit = mq.matches ? MOBILE_SCROLL : DESKTOP_SCROLL;

          bar.classList.toggle("show", scrolled > limit);
          ticking = false;
        };

        var onScroll = function () {
          if (!ticking) {
            ticking = true;
            window.requestAnimationFrame(checkSticky);
          }
        };

        window.addEventListener("scroll", onScroll, { passive: true });
        window.addEventListener("resize", onScroll);
        window.addEventListener("orientationchange", onScroll);

        checkSticky();
      }


      /* ---------- PINCODE CHECK ---------- */
      $(document).on("input", ".pin-form [name=pincode]", function () {
        this.value = this.value.replace(/\D/g, "").slice(0, 6);
      });

      $(document).on("submit", ".pin-form", function (e) {
        e.preventDefault();

        var $form = $(this);
        var $btn = $form.find("button[type=submit]");
        var $res = $form.siblings(".pin-result");
        var pin = $.trim($form.find("[name=pincode]").val());

        var show = function (ok, msg) {
          $res.removeClass("ok err").addClass(ok ? "ok" : "err");
          $res.find("i").attr("class", ok ? "fa-solid fa-circle-check" : "fa-solid fa-circle-xmark");
          $res.find("span").text(msg);
        };

        if (!/^\d{6}$/.test(pin)) {
          show(false, "Please enter a valid 6-digit pincode.");
          return;
        }

        $btn.prop("disabled", true).text("Checking...");

        $.ajax({ url: $form.attr("action"), type: "GET", data: { pincode: pin }, dataType: "json" })
          .done(function (r) {
            if (!r.status) {
              show(false, r.message || "Delivery is not available for this pincode.");
              return;
            }
            var place = [r.district, r.state].filter(Boolean).join(", ");
            var msg = "Delivery available" + (place ? " to " + place : "") + " (" + r.pincode + ").";
            if (r.eta_date) msg += " Expected by " + r.eta_date + (r.eta ? " (" + r.eta + ")" : "") + ".";
            else if (r.eta) msg += " Delivery in " + r.eta + ".";
            show(true, msg);
          })
          .fail(function (xhr) {
            var err = xhr.responseJSON && xhr.responseJSON.errors && xhr.responseJSON.errors.pincode;
            show(false, err ? err[0] : xhr.status === 429 ? "Too many attempts. Please try again in a minute." : "Could not check the pincode. Please try again.");
          })
          .always(function () {
            $btn.prop("disabled", false).text("Check");
          });
      });

      lightbox = GLightbox({
        selector: ".glightbox",
        touchNavigation: true,
        loop: true,
      });
    });
  </script>
@endpush