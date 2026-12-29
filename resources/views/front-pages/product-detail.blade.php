@extends('layouts.app')
@section('title', $product->meta_title ?: $product->name)

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/detail/detail.css') }}">
@endpush

@section('content')

  @php
    $images = $gallery->isNotEmpty() ? $gallery->map(fn($i) => asset('storage/' . $i)) : collect([asset('assets/images/home/cat1.jpg')]);
    $badge = $product->collectionBadge();
    $factList = $facts->map(fn($rows) => ['name' => $rows->first()->attribute->name, 'value' => $rows->map(fn($r) => $r->value->value)->implode(', ')])->values();
    $brand = ($general->brand_name ?? null) ?: 'Goolie';
  @endphp

  <section class="detail-secA">
    <div class="container">
      <ul class="crumb">
        <li><a href="{{ url('/') }}">Home</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li><a href="{{ url('products') }}">Shop All</a></li>
        @if ($product->category)
          <li><i class="fa-solid fa-chevron-right"></i></li>
          <li><a href="{{ url('category/' . $product->category->slug) }}">{{ $product->category->name }}</a></li>
        @endif
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li class="current">{{ $product->name }}</li>
      </ul>

      <div class="detail-layout">
        <div class="detail-left">
          <div class="detail-gallery">
            <div class="thumb-list">
              @foreach ($images as $src)
                <button type="button" class="{{ $loop->first ? 'active' : '' }}"
                  aria-label="View image {{ $loop->iteration }}"><img src="{{ $src }}" alt="" loading="lazy" /></button>
              @endforeach
            </div>
            <div class="gallery-main">
              @if ($badge)<span class="gallery-tag">{{ $badge[2] }}</span>@endif
              @if ($moq > 1)<span class="gallery-moq"><i class="fa-solid fa-boxes-stacked"></i> MOQ {{ $moq }}
              Units</span>@endif
              <div class="swiper detailMain">
                <div class="swiper-wrapper">
                  @foreach ($images as $src)
                    <div class="swiper-slide">
                      <a href="{{ $src }}" class="gallery-img glightbox" data-gallery="product"><img src="{{ $src }}"
                          alt="{{ $product->name }} image {{ $loop->iteration }}" {{ $loop->first ? 'fetchpriority=high' : 'loading=lazy' }} /></a>
                    </div>
                  @endforeach
                </div>
              </div>
              <button type="button" class="g-prev" aria-label="Previous image"><i
                  class="fa-solid fa-chevron-left"></i></button>
              <button type="button" class="g-next" aria-label="Next image"><i
                  class="fa-solid fa-chevron-right"></i></button>
              <span class="gallery-counter">01 / {{ str_pad($images->count(), 2, '0', STR_PAD_LEFT) }}</span>
            </div>
          </div>

          <ul class="gallery-trust">
            <li><i class="fa-solid fa-box-open"></i>
              <div><b>Retail-Ready</b><small>Boxed, shelf friendly</small></div>
            </li>
            <li><i class="fa-solid fa-file-invoice"></i>
              <div><b>GST Invoice</b><small>On every order</small></div>
            </li>
            <li><i class="fa-solid fa-truck-fast"></i>
              <div><b>Pan-India</b><small>Tracked delivery</small></div>
            </li>
          </ul>
        </div>

        <div class="detail-info">
          <span class="eyebrow">{{ $product->subcategory->name ?? $product->category->name ?? '' }}</span>
          <h1>{{ $product->name }}</h1>

          <div class="info-rate">
            @if ($product->approved_reviews_count)
              <span class="rate-pill"><i class="fa-solid fa-star"></i> {{ number_format($product->avg_rating, 1) }}</span>
              <span class="rate-count">{{ number_format($product->approved_reviews_count) }} Reviews</span>
            @endif
            <span class="info-sku" id="skuText">{{ $product->sku ? 'SKU: ' . $product->sku : '' }}</span>
          </div>

          <div class="info-price">
            <span class="price-now" id="unitPrice">₹{{ number_format($product->price) }}</span>
            <span class="price-old" id="mrpOld">₹{{ number_format($product->mrp) }}</span>
            <span class="price-off" id="unitOff"></span>
            <p class="price-tax">Price per unit · MRP <span id="mrpText">₹{{ number_format($product->mrp) }}</span></p>
          </div>

          <div class="info-moq">
            <div class="moq-num"><small>MOQ</small><b>{{ $moq }}</b></div>
            <div class="moq-text">
              <small>Minimum Order Quantity</small>
              <strong>{{ $moq }} {{ Str::plural('Unit', $moq) }} per order</strong>
            </div>
            <span class="moq-tag"><i class="fa-solid fa-store"></i> Retailers Only</span>
          </div>

          @if ($slabs->isNotEmpty())
            <div class="info-tiers">
              <div class="tiers-head">
                <h3>Bulk Pricing</h3>
                <small>Price per unit · Buy more, pay less</small>
              </div>
              <div class="swiper-wrap">
                <div class="swiper commanSlider" data-mob="2.2" data-sm="3.2" data-lg="4" data-xl="4">
                  <div class="swiper-wrapper">
                    @foreach ($slabs as $slab)
                      <div class="swiper-slide">
                        <button type="button" class="tier-card {{ $loop->first ? 'active' : '' }}"
                          data-min="{{ $slab->min_qty }}">
                          <i class="tier-check fa-solid fa-check"></i>
                          <em
                            class="tier-tag">{{ $loop->first ? 'Base' : 'Save ₹' . number_format(max(0, $slabs->first()->price - $slab->price)) }}</em>
                          <span
                            class="tier-range">{{ $slab->max_qty ? $slab->min_qty . ' – ' . $slab->max_qty : $slab->min_qty . '+' }}
                            units</span>
                          <strong class="tier-price">₹{{ number_format($slab->price) }}</strong>
                          @if ($product->mrp > $slab->price)<span class="tier-meta">Margin
                          ₹{{ number_format($product->mrp - $slab->price) }}</span>@endif
                        </button>
                      </div>
                    @endforeach
                  </div>
                </div>
                <div class="swiper-group">
                  <button type="button" class="btn-prev" aria-label="Previous"><i
                      class="fa-solid fa-chevron-left"></i></button>
                  <button type="button" class="btn-next" aria-label="Next"><i
                      class="fa-solid fa-chevron-right"></i></button>
                </div>
              </div>
              <p class="tier-hint"><i class="fa-solid fa-arrow-trend-down"></i><span id="tierHint"></span></p>
            </div>
          @endif

          @if ($product->short_description)
          <p class="info-desc">{{ $product->short_description }}</p>@endif

          <ul class="info-facts">
            <li><small>Brand</small><b>{{ $brand }}</b></li>
            @foreach ($factList->take(2) as $fact)
              <li><small>{{ $fact['name'] }}</small><b>{{ $fact['value'] }}</b></li>
            @endforeach
            <li><small>Min. Order</small><b>{{ $moq }} {{ Str::plural('Unit', $moq) }}</b></li>
          </ul>

          @foreach ($options as $o)
            <div class="opt-group js-group" data-attr="{{ $o['id'] }}" @if ($o['parent']) data-parent="{{ $o['parent'] }}"
            data-when="{{ json_encode($o['when']) }}" @endif>
              <div class="opt-head">
                <span>{{ $o['name'] }}</span><b class="opt-value">{{ $o['values']->first()->value }}</b>
              </div>
              <div class="{{ $o['type'] === 'color_swatch' ? 'opt-swatches' : 'opt-sizes' }}">
                @foreach ($o['values'] as $value)
                  <label class="{{ $o['type'] === 'color_swatch' ? 'opt-swatch' : 'opt-size' }}" title="{{ $value->value }}">
                    <input type="radio" class="js-option" name="option[{{ $o['id'] }}]" value="{{ $value->id }}"
                      data-name="{{ $value->value }}" {{ $loop->first ? 'checked' : '' }} />
                    @if ($o['type'] !== 'color_swatch')
                      <span>{{ $value->value }}</span>
                    @elseif ($value->image)
                      <span
                        style="background-image: url('{{ asset('storage/' . $value->image) }}'); background-size: cover"></span>
                    @else
                      <span style="--c: {{ $value->hex_code ?: '#cccccc' }}"></span>
                    @endif
                  </label>
                @endforeach
              </div>
            </div>
          @endforeach

          @if ($product->compatibility_guide)
            <button type="button" class="size-guide" data-model=".size-pop">
              <i class="fa-solid fa-circle-question"></i> Compatibility Guide
            </button>
          @endif

          @if ($moq > 1)
            <p class="opt-note"><i class="fa-solid fa-circle-info"></i> Total order quantity must meet the {{ $moq }}-unit
              minimum.</p>
          @endif



          <div class="info-actions">
            <p class="info-stock"><i class="fa-solid fa-circle"></i><b id="stockText">In Stock</b><em id="stockNote"></em>
            </p>
            <div class="act-top">
              <div class="qty-box">
                <button type="button" class="qty-minus" aria-label="Decrease quantity"><i
                    class="fa-solid fa-minus"></i></button>
                <input type="text" class="qty-input" value="{{ $moq }}" data-moq="{{ $moq }}" inputmode="numeric"
                  aria-label="Quantity" />
                <button type="button" class="qty-plus" aria-label="Increase quantity"><i
                    class="fa-solid fa-plus"></i></button>
              </div>
              <div class="order-total">
                <small>Order Value</small>
                <strong id="orderTotal"></strong>
                <em id="orderUnits"></em>
              </div>
            </div>
            @if ($moq > 1)
              <p class="moq-note"><i class="fa-solid fa-triangle-exclamation"></i> Minimum order is {{ $moq }} units.</p>
            @endif
            <div class="act-btns">
              <button type="button" class="btn btn-outline-black js-cart">Add to Cart</button>
              <button type="button" class="btn btn-black js-buy">Buy Now</button>
            </div>
            @php $wished = \App\Models\Wishlist::current()->where('product_id', $product->id)->exists(); @endphp
            <button type="button" class="wish-link js-wish {{ $wished ? 'active' : '' }}" data-id="{{ $product->id }}"
              aria-pressed="{{ $wished ? 'true' : 'false' }}">
              <i class="{{ $wished ? 'fa-solid' : 'fa-regular' }} fa-heart"></i> Save for Later
            </button>
          </div>

          <div class="info-delivery">
            <div class="del-head"><i class="fa-solid fa-location-dot"></i><b>Check Delivery</b></div>
            <form class="pin-form" action="{{ url('pincode/check') }}" method="post">
              @csrf
              <input type="text" name="pincode" inputmode="numeric" maxlength="6" placeholder="Enter your pincode"
                aria-label="Pincode" />
              <button type="submit">Check</button>
            </form>
            <p class="pin-result"><i class="fa-solid fa-circle-info"></i><span>Enter your pincode to see delivery time for
                bulk orders.</span></p>
            <ul class="del-points">
              @if ($product->delivery_time)
              <li><i class="fa-solid fa-clock"></i> Dispatch time: {{ $product->delivery_time }}</li>@endif
              <li><i class="fa-solid fa-truck-fast"></i> Bulk orders shipped across India</li>
              <li><i class="fa-solid fa-file-invoice"></i> GST invoice with every order</li>
              <li><i class="fa-solid fa-box-open"></i> Packed in retail-ready cartons</li>
            </ul>
          </div>

          <div class="info-offers">
            <div class="offers-head">
              <h3>Retailer Benefits</h3>
            </div>
            <div class="offer-row"><span class="offer-ico"><i class="fa-solid fa-percent"></i></span>
              <div class="offer-text"><b>Bulk Pricing</b>
                <p>Better rate per unit as your quantity grows.</p>
              </div>
            </div>
            <div class="offer-row"><span class="offer-ico"><i class="fa-solid fa-rotate"></i></span>
              <div class="offer-text"><b>Easy Reorders</b>
                <p>Repeat your last order in a few taps.</p>
              </div>
            </div>
            <div class="offer-row"><span class="offer-ico"><i class="fa-solid fa-headset"></i></span>
              <div class="offer-text"><b>Retailer Support</b>
                <p>Talk to our team about bulk requirements.</p>
              </div>
            </div>
          </div>

          <div class="info-help">
            <div class="help-text"><b>Need a bigger quantity?</b>
              <p>Talk to our team for custom bulk quotes and repeat orders.</p>
            </div>
            @if ($general->whatsapp_url || $general->phone)
              <div class="help-links">
                @if ($general->whatsapp_url)
                  <a href="{{ $general->whatsapp_url }}" target="_blank" rel="noopener" class="help-link"><i
                      class="fa-brands fa-whatsapp"></i> WhatsApp</a>
                @endif
                @if ($general->phone)
                  <a href="tel:{{ preg_replace('/[^0-9+]/', '', $general->phone) }}" class="help-link"><i
                      class="fa-solid fa-phone"></i> Call Us</a>
                @endif
              </div>
            @endif
          </div>

          <div class="accordion-wrapper">
            <div class="accordion-item active">
              <button type="button" class="accordion-header">
                <h3>Product Details</h3><span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <ul class="spec-list">
                  <li><span>Brand</span><b>{{ $brand }}</b></li>
                  @foreach ($factList as $fact)
                    <li><span>{{ $fact['name'] }}</span><b>{{ $fact['value'] }}</b></li>
                  @endforeach
                  @foreach ($options as $o)
                    <li><span>{{ $o['name'] }}</span><b>{{ $o['values']->pluck('value')->implode(', ') }}</b></li>
                  @endforeach
                  @if ($product->deviceModels->isNotEmpty() || $product->deviceBrands->isNotEmpty())
                    <li>
                      <span>Compatibility</span><b>{{ ($product->deviceModels->isNotEmpty() ? $product->deviceModels : $product->deviceBrands)->pluck('name')->implode(', ') }}</b>
                    </li>
                  @endif
                  <li><span>Minimum Order Quantity</span><b>{{ $moq }} {{ Str::plural('Unit', $moq) }}</b></li>
                </ul>
                @if ($product->compatibility_guide)
                  <button type="button" class="policy-link" data-model=".size-pop">
                    Open Compatibility Guide <i class="fa-solid fa-arrow-right-long"></i>
                  </button>
                @endif
              </div>
            </div>
            @if ($slabs->count() > 1)
              <div class="accordion-item">
                <button type="button" class="accordion-header">
                  <h3>Bulk Order Details</h3><span class="accordion-icon">+</span>
                </button>
                <div class="accordion-content">
                  <ul class="info-points">
                    <li>Minimum Order Quantity is {{ $moq }} units per order.</li>
                    @foreach ($slabs->skip(1) as $slab)
                      <li>₹{{ number_format($slab->price) }} per unit from {{ $slab->min_qty }} units.</li>
                    @endforeach
                  </ul>
                </div>
              </div>
            @endif
            @if ($product->size_fit)
              <div class="accordion-item">
                <button type="button" class="accordion-header">
                  <h3>Charging Wire &amp; Warranty</h3><span class="accordion-icon">+</span>
                </button>
                <div class="accordion-content">
                  {!! $product->size_fit !!}
                </div>
              </div>
            @endif
            @if ($product->shipping_delivery)
              <div class="accordion-item">
                <button type="button" class="accordion-header">
                  <h3>Shipping &amp; Delivery</h3><span class="accordion-icon">+</span>
                </button>
                <div class="accordion-content">
                  {!! $product->shipping_delivery !!}
                </div>
              </div>
            @endif
            @if ($product->returns_exchange)
              <div class="accordion-item">
                <button type="button" class="accordion-header">
                  <h3>Returns</h3><span class="accordion-icon">+</span>
                </button>
                <div class="accordion-content">
                  {!! $product->returns_exchange !!}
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
            <span>Built for Retail</span>
            <h3>Easy to Stock,<br /><span>Easy to Sell</span></h3>
          </div>
          <ol class="rt-steps">
            <li><span class="rt-ico"><i class="fa-solid fa-boxes-stacked"></i></span>
              <div><small>Step 01</small><b>Order from {{ $moq }} {{ Str::plural('Unit', $moq) }}</b>
                <p>
                  {{ $slabs->count() > 1 ? 'Buy more to get a better rate per unit.' : 'Order the quantity that suits your counter.' }}
                </p>
              </div>
            </li>
            <li><span class="rt-ico"><i class="fa-solid fa-box-open"></i></span>
              <div><small>Step 02</small><b>Packed Retail Ready</b>
                <p>
                  {{ $product->delivery_time ? 'Dispatch time: ' . $product->delivery_time : 'Packed securely for your shelf.' }}
                </p>
              </div>
            </li>
            <li><span class="rt-ico"><i class="fa-solid fa-truck-fast"></i></span>
              <div><small>Step 03</small><b>Delivered Across India</b>
                <p>Tracked shipping with a GST invoice on every order.</p>
              </div>
            </li>
          </ol>
          <ul class="craft-stats">
            <li><b>{{ $moq }}</b><small>Minimum units</small></li>
            @if ($slabs->count() > 1)
              <li><b>{{ $slabs->count() }}</b><small>Bulk price slabs</small></li>
            @endif
            @if ($fact = $factList->first())
              <li><b>{{ $fact['value'] }}</b><small>{{ $fact['name'] }}</small></li>
            @endif
          </ul>
        </div>
        <div class="craft-visual">
          <figure class="craft-photo">
            <img src="{{ $images->get(1) ?? $images->first() }}" alt="{{ $product->name }}" loading="lazy" />
            <figcaption class="craft-cap"><i class="fa-solid fa-bolt"></i> {{ $brand }} by {{ $general->site_name }}
            </figcaption>
          </figure>
        </div>
      </div>
    </div>
  </section>

  @php
    $total = $reviewTabs[1][1];
    $avg = (float) $product->avg_rating;
    $pct = fn($n) => $total ? round($n / $total * 100) : 0;
    $good = $pct(($ratingCounts[5] ?? 0) + ($ratingCounts[4] ?? 0));
    $mid = $pct($ratingCounts[3] ?? 0);
    $bad = $pct(($ratingCounts[2] ?? 0) + ($ratingCounts[1] ?? 0));
  @endphp

  <section class="detail-secC" id="reviews">
    <div class="container">
      <div class="heading">
        <span>Customer Reviews</span>
        <h3>What Buyers <span>Say About It</span></h3>
        <p>Honest words from people who use and sell {{ $brand }}.</p>
      </div>

      <div class="review-summary">
        <div class="rs-score">
          <b>{{ number_format($avg, 1) }}</b><span>/ 5</span>
          <div class="rs-stars">
            @for ($i = 1; $i <= 5; $i++)<i class="{{ $i <= round($avg) ? 'fa-solid' : 'fa-regular' }} fa-star"></i>@endfor
          </div>
          <p>Based on {{ number_format($total) }} {{ Str::plural('review', $total) }}</p>
        </div>
        <ul class="rs-bars">
          @foreach ([5, 4, 3, 2, 1] as $star)
            <li>
              <span>{{ $star }} <i class="fa-solid fa-star"></i></span>
              <div class="bar"><i style="width: {{ $pct($ratingCounts[$star] ?? 0) }}%"></i></div>
              <em>{{ number_format($ratingCounts[$star] ?? 0) }}</em>
            </li>
          @endforeach
        </ul>
        <div class="rs-fit">
          <h3>How does it perform?</h3>
          <div class="fit-meter"><i style="width: {{ $good }}%"></i><i style="width: {{ $mid }}%"></i><i
              style="width: {{ $bad }}%"></i></div>
          <ul class="fit-legend">
            <li><span></span>As described <em>{{ $good }}%</em></li>
            <li><span></span>Average <em>{{ $mid }}%</em></li>
            <li><span></span>Needs work <em>{{ $bad }}%</em></li>
          </ul>
          <div class="rs-btns"><button type="button" class="btn btn-black"
              data-model="{{ $customer ? '.review-pop' : '.login-pop' }}">Write a Review</button></div>
        </div>
      </div>

      @if ($reviewPhotos->isNotEmpty())
        <div class="review-photos">
          <h3>Customer Photos <span>({{ $reviewPhotos->count() }})</span></h3>
          <div class="rp-grid">
            @foreach ($reviewPhotos->take(6) as $photo)
              @php $more = $loop->iteration === 6 && $reviewPhotos->count() > 6; @endphp
              <a href="{{ asset('storage/' . $photo->image) }}" class="rp-item {{ $more ? 'more' : '' }} glightbox"
                data-gallery="customer-photos"><img src="{{ asset('storage/' . $photo->image) }}"
                  alt="Customer photo {{ $loop->iteration }}"
                  loading="lazy" />@if ($more)<span>+{{ $reviewPhotos->count() - 6 }}</span>@endif</a>
            @endforeach
          </div>
        </div>
      @endif

      @if ($total)
        <div class="review-bar">
          <ul class="tab-nav">
            @foreach ($reviewTabs as $key => [$label, $count, $list])
              <li class="{{ $loop->first ? 'active' : '' }}" data-tab="{{ $key }}">{{ $label }} ({{ number_format($count) }})
              </li>
            @endforeach
          </ul>
          <div class="review-sort">
            <select aria-label="Sort reviews" id="reviewSort">
              @foreach (['recent' => 'Most Recent', 'featured' => 'Most Helpful', 'high' => 'Highest Rating', 'low' => 'Lowest Rating'] as $value => $label)
                <option value="{{ $value }}" {{ $reviewSort === $value ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="tab-nav-content">
          @foreach ($reviewTabs as $key => [$label, $count, $list])
            <div class="tabs {{ $loop->first ? 'active' : '' }}" data-tab="{{ $key }}">
              <div class="swiper-wrap">
                <div class="swiper commanSlider" data-mob="1.1" data-sm="2.2" data-lg="3" data-xl="3">
                  <div class="swiper-wrapper">
                    @foreach ($list as $review)
                      @php
                        $name = $review->customer->name ?? 'Customer';
                        $initials = collect(explode(' ', $name))->filter()->take(2)->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                      @endphp
                      <div class="swiper-slide">
                        <div class="rev-card">
                          <div class="rev-top">
                            <span class="rev-avatar">{{ $initials }}</span>
                            <div>
                              <h5>{{ $name }}</h5>
                              @if ($review->verified_purchase)<span class="rev-verified"><i
                              class="fa-solid fa-circle-check"></i> Verified Purchase</span>@endif
                            </div>
                          </div>
                          <div class="rev-stars">
                            @for ($i = 1; $i <= 5; $i++)<i
                            class="{{ $i <= $review->rating ? 'fa-solid' : 'fa-regular' }} fa-star"></i>@endfor
                          </div>
                          <h6>{{ $review->title }}</h6>
                          <p>{{ $review->review }}</p>
                          @if ($review->orderItem?->quantity)
                            <ul class="rev-meta">
                              <li>Qty: {{ $review->orderItem->quantity }}</li>
                          </ul>@endif
                          @if ($review->images->isNotEmpty())
                            <div class="rev-photos">
                              @foreach ($review->images as $photo)
                                <a href="{{ asset('storage/' . $photo->image) }}" class="glightbox"
                                  data-gallery="rv-{{ $key }}-{{ $review->id }}"><img src="{{ asset('storage/' . $photo->image) }}"
                                    alt="Review photo" loading="lazy" /></a>
                              @endforeach
                            </div>
                          @endif
                          <div class="rev-foot"><span class="rev-date">{{ $review->created_at?->format('F Y') }}</span></div>
                        </div>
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
          @endforeach
        </div>
      @else
        <p>No reviews yet. Be the first to review this product.</p>
      @endif
    </div>
  </section>

  @if ($alsoLike->isNotEmpty())
    <section class="detail-secD">
      <div class="container">
        <div class="heading">
          <span>Curated for You</span>
          <h3>You May <span>Also Like</span></h3>
          <p>Add these to the same order and save on shipping.</p>
        </div>
        <div class="swiper-wrap">
          <div class="swiper commanSlider" data-mob="2" data-sm="2.5" data-lg="3.5" data-xl="4">
            <div class="swiper-wrapper">
              @foreach ($alsoLike as $item)
                <div class="swiper-slide">@include('partials.product-card', ['product' => $item])</div>
              @endforeach
            </div>
          </div>
          <div class="swiper-group">
            <button type="button" class="btn-prev" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
            <button type="button" class="btn-next" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
          </div>
        </div>
        <div class="sec-foot">
          <a href="{{ url('products') }}" class="btn btn-outline-black">Explore All Products</a>
        </div>
      </div>
    </section>
  @endif

  @if ($recent->isNotEmpty())
    <section class="detail-secE">
      <div class="container">
        <div class="heading">
          <span>Picked by You</span>
          <h3>Still on Your <span>Mind?</span></h3>
          <p>Revisit the products that caught your eye and pick up where you left off.</p>
        </div>
        <div class="swiper-wrap">
          <div class="swiper commanSlider" data-mob="2" data-sm="2.5" data-lg="3.5" data-xl="4">
            <div class="swiper-wrapper">
              @foreach ($recent as $item)
                <div class="swiper-slide">@include('partials.product-card', ['product' => $item])</div>
              @endforeach
            </div>
          </div>
          <div class="swiper-group">
            <button type="button" class="btn-prev" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
            <button type="button" class="btn-next" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
          </div>
        </div>
        <div class="sec-foot">
          <a href="{{ url('products') }}" class="btn btn-outline-black">View All</a>
        </div>
      </div>
    </section>
  @endif

  <div class="detail-sticky" aria-hidden="true">
    <div class="ds-product">
      <img src="{{ $images->first() }}" alt="{{ $product->name }}" loading="lazy" />
      <div class="ds-text">
        <b>{{ $product->name }}</b>
        <span><strong id="stickyPrice">₹{{ number_format($product->price) }}</strong><em>MOQ {{ $moq }}
            {{ Str::plural('Unit', $moq) }}</em></span>
      </div>
    </div>
    <div class="ds-actions">
      <div class="qty-box">
        <button type="button" class="qty-minus" aria-label="Decrease quantity"><i class="fa-solid fa-minus"></i></button>
        <input type="text" class="qty-input" value="{{ $moq }}" data-moq="{{ $moq }}" inputmode="numeric"
          aria-label="Quantity" />
        <button type="button" class="qty-plus" aria-label="Increase quantity"><i class="fa-solid fa-plus"></i></button>
      </div>
      <button type="button" class="btn btn-outline-black js-cart">Add to Cart</button>
      <button type="button" class="btn btn-black js-buy">Buy Now</button>
    </div>
  </div>

  <div class="model review-pop">
    <button type="button" class="close" aria-label="Close"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
        stroke-width="2" stroke-linecap="round">
        <path d="M5 5l14 14M19 5L5 19" />
      </svg></button>
    <div class="model-body">
      <div class="title">
        <h4>Write a Review</h4>
        <p>{{ $product->name }}</p>
      </div>
      <form class="form review-form" action="{{ url('product/' . $product->id . '/review') }}" method="post"
        enctype="multipart/form-data">
        @csrf
        <div class="rf-rate">
          <span>Your Rating</span>
          <div class="rate-input">
            <input type="radio" name="rating" id="rate5" value="5" /><label for="rate5" aria-label="5 stars"><i
                class="fa-solid fa-star"></i></label>
            <input type="radio" name="rating" id="rate4" value="4" /><label for="rate4" aria-label="4 stars"><i
                class="fa-solid fa-star"></i></label>
            <input type="radio" name="rating" id="rate3" value="3" /><label for="rate3" aria-label="3 stars"><i
                class="fa-solid fa-star"></i></label>
            <input type="radio" name="rating" id="rate2" value="2" /><label for="rate2" aria-label="2 stars"><i
                class="fa-solid fa-star"></i></label>
            <input type="radio" name="rating" id="rate1" value="1" /><label for="rate1" aria-label="1 stars"><i
                class="fa-solid fa-star"></i></label>
          </div>
        </div>
        <div class="form-group"><input type="text" id="rvTitle" name="title" placeholder=" " required /><label
            for="rvTitle">Review Title</label></div>
        <div class="form-group"><textarea id="rvText" name="review" placeholder=" " required></textarea><label
            for="rvText">Tell us about quality and value</label></div>
        <div class="rf-row">
          <div class="form-group"><input type="text" id="rvName" name="name" placeholder=" "
              value="{{ $customer->name ?? '' }}" {{ $customer ? 'readonly' : '' }} /><label for="rvName">Your
              Name</label></div>
          <div class="form-group"><input type="email" id="rvEmail" name="email" placeholder=" "
              value="{{ $customer->email ?? '' }}" {{ $customer ? 'readonly' : '' }} /><label for="rvEmail">Email
              Address</label></div>
        </div>
        <div class="rf-upload">
          <label class="upload-box" for="rvPhotos">
            <i class="fa-regular fa-image"></i>
            <b>Add Photos <em>(optional)</em></b>
            <span>Up to 5 photos · JPG or PNG · max 5MB each</span>
            <input type="file" id="rvPhotos" name="photos[]" accept="image/*" multiple />
          </label>
          <div class="upload-preview"></div>
        </div>
        <div class="rf-submit">
          <button type="submit" class="btn btn-black">Submit Review</button>
          <p class="rf-message">
            {{ $customer ? 'Your email will not be published. Reviews appear after approval.' : 'Please log in to write a review.' }}
          </p>
        </div>
      </form>
    </div>
  </div>

  <!-- ===================== COMPATIBILITY GUIDE (size-pop) ===================== -->
  @if ($product->compatibility_guide)
    <div class="model size-pop">
      <button type="button" class="close" aria-label="Close guide">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <path d="M5 5l14 14M19 5L5 19" />
        </svg>
      </button>
      <div class="model-body">
        <div class="title">
          <h4>Compatibility Guide</h4>
          <p>{{ $product->name }}</p>
        </div>
        <div class="size-table-wrap">{!! $product->compatibility_guide !!}</div>
      </div>
    </div>
  @endif

@endsection

@push('scripts')
  <script>
    $(window).on("load", function () {
      setInterval(function () { $("header").addClass("header-fixed"); }, 100);
    });

    $(function () {
      var data = @json($jsData);
      var pad = function (n) { return ("0" + n).slice(-2); };
      var inr = function (n) { return "₹" + Math.round(n).toLocaleString("en-IN"); };

      var main = new Swiper(".detailMain", {
        speed: 600,
        navigation: { nextEl: ".g-next", prevEl: ".g-prev" },
        pagination: { el: ".gallery-counter", type: "fraction", formatFractionCurrent: pad, formatFractionTotal: pad },
      });
      main.on("slideChange", function () {
        $(".thumb-list button").removeClass("active").eq(main.activeIndex).addClass("active");
      });
      $(".thumb-list button").on("click", function () { main.slideTo($(this).index()); });

      function applyConditions() {
        $(".js-group[data-parent]").each(function () {
          var when = $(this).data("when") || [];
          var picked = +$('.js-group[data-attr="' + $(this).data("parent") + '"] .js-option:checked:not(:disabled)').val();
          var show = when.length ? when.indexOf(picked) > -1 : picked > 0;
          $(this).toggle(show).find(".js-option").prop("disabled", !show);
        });
      }

      function selection() {
        applyConditions();
        var ids = $(".js-option:checked:not(:disabled)").map(function () { return +this.value; }).get();
        var found = {};
        data.variants.forEach(function (v) {
          if (v.values.length && v.values.every(function (id) { return ids.indexOf(id) > -1; })) found[v.type] = v;
        });
        return found;
      }

      var qty = data.moq;

      function render(value) {
        var v = selection();
        var stock = v.stock ? v.stock.stock : data.stock;
        var offered = Object.keys(v).every(function (k) { return v[k].available; });
        var canBuy = offered && stock >= data.moq;

        qty = parseInt(value, 10) || data.moq;
        qty = Math.max(data.moq, canBuy ? Math.min(qty, stock) : data.moq);

        var mrp = v.price && v.price.mrp ? v.price.mrp : data.mrp;
        var price = v.price && v.price.price ? v.price.price : data.price;
        var active = 0;
        data.slabs.forEach(function (s, i) { if (qty >= s.min) active = i; });
        if (data.slabs.length) price = data.slabs[active].price; // ranges apply to the whole product

        $(".qty-input").val(qty);
        $(".qty-minus").prop("disabled", qty <= data.moq);
        $("#unitPrice, #stickyPrice").text(inr(price));
        $("#mrpOld, #mrpText").text(inr(mrp));
        $("#mrpOld, .price-tax").toggle(mrp > price);
        $("#unitOff").text(mrp > price ? Math.round((mrp - price) / mrp * 100) + "% OFF MRP" : "");
        $("#orderTotal").text(inr(qty * price));
        $("#orderUnits").text(qty + " units × " + inr(price));

        $(".tier-card").removeClass("active").eq(active).addClass("active");
        var next = data.slabs[active + 1];
        $("#tierHint").text(next
          ? "Add " + (next.min - qty) + " more units to get " + inr(next.price) + " per unit."
          : "Best rate unlocked: " + inr(price) + " per unit.");

        var sku = v.sku && v.sku.sku ? v.sku.sku : data.sku;
        $("#skuText").text(sku ? "SKU: " + sku : "");
        $("#stockText").text(!offered ? "Not Available" : canBuy ? "In Stock" : "Out of Stock");
        $("#stockNote").text(canBuy ? "" : "Please choose another option or contact us");

        $(".js-cart, .js-buy").prop("disabled", !canBuy);
      }

      $(".js-option").on("change", function () {
        $(this).closest(".opt-group").find(".opt-value").text($(this).data("name"));
        var image = selection().image;
        if (image && image.slide !== null) main.slideTo(image.slide);
        render(qty);
      });

      // replace the theme's quantity handlers
      $(document).off("click", ".qty-plus, .qty-minus");
      $(document).on("click", ".info-actions .qty-plus, .info-actions .qty-minus, .detail-sticky .qty-plus, .detail-sticky .qty-minus", function () {
        render(qty + ($(this).hasClass("qty-plus") ? 1 : -1));
      });
      $(document).on("input", ".qty-input", function () { this.value = this.value.replace(/\D/g, ""); });
      $(document).on("change", ".qty-input", function () { render(this.value); });
      $(document).on("click", ".tier-card", function () { render($(this).data("min")); });

      $(document).off("click", ".js-cart, .js-buy").on("click", ".js-cart, .js-buy", function () {
        var buyNow = $(this).hasClass("js-buy");
        var v = selection();
        var payload = {
          _token: "{{ csrf_token() }}",
          product_id: {{ $product->id }},
          quantity: qty,
          selected_values: $(".js-option:checked:not(:disabled)").map(function () { return +this.value; }).get()
        };

        $.each(["price", "image", "stock", "sku"], function (i, type) {
          if (v[type]) payload[type + "_variant_id"] = v[type].id;
        });

        $(".js-cart, .js-buy").prop("disabled", true);

        $.ajax({ url: "{{ url('cart/add') }}", method: "POST", data: payload, headers: { Accept: "application/json" } })
          .done(function (r) {
            if (!r.status) return showToast("Not Added", r.message, "error");
            if (buyNow) return window.location = "{{ route('checkout') }}";

            updateMiniCart(r);
            showToast("Added to Cart", data.name + " (" + qty + " units)", "success");
          })
          .fail(function (x) {
            showToast("Not Added", (x.responseJSON && x.responseJSON.message) || "Please try again.", "error");
          })
          .always(function () { render(qty); });
      });

      render(data.moq);

      var bar = document.querySelector(".detail-sticky");
      var target = document.querySelector(".info-actions");
      if (bar && target) {
        new IntersectionObserver(function (e) {
          bar.classList.toggle("show", !e[0].isIntersecting && e[0].boundingClientRect.top < 0);
        }).observe(target);
      }

      // pincode check
      $(".pin-form").off("submit").on("submit", function (e) {
        e.preventDefault();
        var out = $(".pin-result span").text("Checking...");
        $.get(this.action, { pincode: $(this).find('[name="pincode"]').val() })
          .done(function (r) {
            if (!r.status) return out.text(r.message);
            var place = [r.district, r.state].filter(Boolean).join(", ");
            out.text("Delivery available to " + (place || r.pincode) + (r.eta_date ? " by " + r.eta_date + " (" + r.eta + ")" : "") + ".");
          })
          .fail(function (x) {
            out.text(x.status === 422 ? "Please enter a valid 6 digit pincode." : "Could not check right now. Please try again.");
          });
      });

      $("#reviewSort").on("change", function () {
        window.location = "{{ url('product/' . $product->slug) }}?review_sort=" + this.value + "#reviews";
      });

      $(".review-form").off("submit").on("submit", function (e) {
        e.preventDefault();
        var form = this, msg = $(form).find(".rf-message"), btn = $(form).find("[type=submit]").prop("disabled", true);
        $.ajax({ url: form.action, method: "POST", data: new FormData(form), processData: false, contentType: false, headers: { Accept: "application/json" } })
          .done(function (r) { msg.text(r.message); form.reset(); $(form).find(".upload-preview").empty(); })
          .fail(function (x) { msg.text((x.responseJSON && x.responseJSON.message) || "Could not submit. Please try again."); })
          .always(function () { btn.prop("disabled", false); });
      });

      GLightbox({ selector: ".glightbox", touchNavigation: true, loop: true });
    });
  </script>
  
    @if(!empty($viewItemScript))
        <script>
            {!! $viewItemScript !!}
        </script>
    @endif
    
@endpush