@extends('layouts.app')
@section('title', 'Home | Shyamo Digital')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/home/home.css') }}">
@endpush

@section('content')

  @if ($banners->isNotEmpty())
    <section class="home-banner">
      <div class="container">
        <div class="{{ $banners->count() > 1 ? 'swiper singleSlider' : '' }}">
          <div class="{{ $banners->count() > 1 ? 'swiper-wrapper' : '' }}">
            @foreach ($banners as $banner)
              @php $lines = preg_split('/\r\n|\r|\n/', trim($banner->title), 2); @endphp
              <div class="{{ $banners->count() > 1 ? 'swiper-slide' : '' }}">
                <div class="hb-grid">
                  <div class="hb-content">
                    @if ($banner->eyebrow)
                    <p class="hb-eyebrow">{{ $banner->eyebrow }}</p>@endif

                    <h1>{{ $lines[0] }} @isset($lines[1])<span>{{ $lines[1] }}</span>@endisset</h1>

                    @if ($banner->description)
                    <p class="hb-text">{{ $banner->description }}</p>@endif

                    <div class="hb-cta">
                      @if ($banner->button_1_text && $banner->button_1_url)
                        <a href="{{ url($banner->button_1_url) }}" class="btn btn-black">{{ $banner->button_1_text }}</a>
                      @endif
                      @if ($banner->button_2_text && $banner->button_2_url)
                        <a href="{{ url($banner->button_2_url) }}"
                          class="btn btn-outline-black">{{ $banner->button_2_text }}</a>
                      @endif
                    </div>

                    @if ($points->isNotEmpty())
                      <ul class="hb-points">
                        @foreach ($points as $point)
                          <li>{{ str_replace('{amount}', number_format((float) $shipping->free_delivery_threshold), $point->title) }}</li>
                        @endforeach
                      </ul>
                    @endif
                  </div>

                  <div class="hb-image">
                    <span class="hb-panel"></span>
                    <picture>
                      @if ($banner->mobile_image_url)
                        <source media="(max-width: 767px)" srcset="{{ $banner->mobile_image_url }}">
                      @endif
                      <img src="{{ $banner->image_url }}" alt="{{ $lines[0] }}" />
                    </picture>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
          @if ($banners->count() > 1)
          <div class="swiper-pagination"></div>@endif
        </div>
      </div>
    </section>
  @endif

  @if ($categories->isNotEmpty())
    <section class="home-secB">
      <div class="container">
        @include('partials.home-heading', ['h' => $headings['category'], 'tag' => 'h2'])

        <div class="swiper-wrap">
          <div class="swiper commanSlider" data-mob="1.3" data-sm="2.3" data-lg="3.3" data-xl="4">
            <div class="swiper-wrapper">
              @foreach ($categories as $category)
                <div class="swiper-slide">
                  <a href="{{ route('category.show', $category->slug) }}" class="cat-card">
                    <span class="cat-img"><img src="{{ $category->image_url }}" alt="{{ $category->name }}"
                        loading="lazy" /></span>
                    <span class="cat-foot">
                      <span class="cat-info">
                        <h4>{{ $category->name }}</h4>
                        @if ($category->sub_title)<small>{{ $category->sub_title }}</small>@endif
                      </span>
                      <i class="cat-go fa-solid fa-arrow-right"></i>
                    </span>
                  </a>
                </div>
              @endforeach
            </div>
          </div>
          <div class="swiper-group">
            <button type="button" class="btn-prev" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
            <button type="button" class="btn-next" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
          </div>
        </div>

        <div class="sb-foot">
          <a href="{{ route('categories') }}" class="btn btn-black">View All Categories</a>
        </div>
      </div>
    </section>
  @endif

  @if ($phoneBrands->isNotEmpty())
    <section class="home-secC">
      <div class="container">
        @include('partials.home-heading', ['h' => $headings['device']])

        <ul class="tab-nav dv-nav">
          @foreach ($phoneBrands as $brand)
            <li data-tab="{{ $loop->iteration }}" class="{{ $loop->first ? 'active' : '' }}">
              <img src="{{ $brand->logo_url }}" alt="" />{{ $brand->name }}
            </li>
          @endforeach
        </ul>

        <div class="tab-nav-content dv-content">
          @foreach ($phoneBrands as $brand)
            <div class="tabs {{ $loop->first ? 'active' : '' }}" data-tab="{{ $loop->iteration }}">
              <div class="swiper-wrap">
                <div class="swiper commanSlider" data-mob="2" data-sm="2.4" data-lg="3.4" data-xl="4">
                  <div class="swiper-wrapper">
                    @foreach ($brand->models->take(8) as $model)
                      <div class="swiper-slide">
                        <a href="{{ route('products', ['model' => [$model->slug]]) }}#listingMain" class="dv-card">
                          @if ($model->series)<span class="dv-tag">{{ $model->series }}</span>@endif
                          <i class="dv-go fa-solid fa-arrow-up-right"></i>
                          @if ($model->image_url)
                            <span class="dv-pic"><img src="{{ $model->image_url }}" alt="{{ $model->name }}"
                                loading="lazy" /></span>
                          @endif
                          <span class="dv-info"><strong>{{ $model->name }}</strong><small>View compatible
                              products</small></span>
                        </a>
                      </div>
                    @endforeach
                  </div>
                </div>
                <div class="swiper-group">
                  <button type="button" class="btn-prev" aria-label="Previous"><i
                      class="fa-solid fa-chevron-left"></i></button>
                  <button type="button" class="btn-next" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
                </div>
              </div>
            </div>
          @endforeach
        </div>

        <div class="dv-foot">
          <a href="{{ route('categories') }}" class="btn btn-black">View All Devices</a>
        </div>
      </div>
    </section>
  @endif

  @if ($bestSellers->isNotEmpty())
    <section class="home-secE">
      <div class="container">
        @include('partials.home-heading', ['h' => $headings['best']])

        <div class="swiper-wrap">
          <div class="swiper commanSlider" data-mob="2" data-sm="2.5" data-lg="3.5" data-xl="4">
            <div class="swiper-wrapper">
              @foreach ($bestSellers as $product)
                <div class="swiper-slide">
                  @include('partials.product-card', ['product' => $product])
                </div>
              @endforeach
            </div>
          </div>
          <div class="swiper-group">
            <button type="button" class="btn-prev" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
            <button type="button" class="btn-next" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
          </div>
        </div>

        <div class="se-foot">
          <a href="{{ route('products', ['sort' => 'sold']) }}#listingMain" class="btn btn-outline-black">View All Best
            Sellers</a>
        </div>
      </div>
    </section>
  @endif

  @if ($brands->isNotEmpty())
    <section class="home-secD">
      <div class="container">
        @include('partials.home-heading', ['h' => $headings['brands']])
      </div>

      <div class="swiper-wrap">
        <div class="swiper commanSlider" data-mob="1.2" data-sm="1.2" data-lg="2" data-xl="2">
          <div class="swiper-wrapper">
            @foreach ($brands as $brand)
              <div class="swiper-slide">
                <article class="br-panel">
                  <img class="br-img" src="{{ $brand->fileUrl('image') }}" alt="{{ $brand->title }}" loading="lazy" />
                  @if ($brand->logo)
                    <span class="br-logo"><img src="{{ $brand->fileUrl('logo') }}" alt="{{ $brand->title }}"
                        loading="lazy" /></span>
                  @endif
                  <div class="br-content">
                    @if ($brand->label)<span class="br-label">{{ $brand->label }}</span>@endif
                    <h4 class="br-title">{{ $brand->title }}</h4>
                    @if ($brand->description)<p class="br-desc">{{ $brand->description }}</p>@endif
                    @if ($brand->button_text && $brand->button_url)
                      <a href="{{ url($brand->button_url) }}" class="btn btn-white">
                        {{ $brand->button_text }}
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                          stroke-linejoin="round">
                          <path d="M4 12h16M14 6l6 6-6 6"></path>
                        </svg>
                      </a>
                    @endif
                  </div>
                </article>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </section>
  @endif

  @if ($newArrivals->isNotEmpty())
    <section class="home-secF">
      <div class="container">
        @include('partials.home-heading', ['h' => $headings['new']])

        <div class="swiper-wrap">
          <div class="swiper commanSlider" data-mob="2" data-sm="2.5" data-lg="3.5" data-xl="4">
            <div class="swiper-wrapper">
              @foreach ($newArrivals as $product)
                <div class="swiper-slide">
                  @include('partials.product-card', ['product' => $product])
                </div>
              @endforeach
            </div>
          </div>
          <div class="swiper-group">
            <button type="button" class="btn-prev" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
            <button type="button" class="btn-next" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
          </div>
        </div>

        <div class="sf-foot">
          <a href="{{ route('products', ['sort' => 'newest']) }}#listingMain" class="btn btn-outline-black">Explore New
            Arrivals</a>
        </div>
      </div>
    </section>
  @endif

  @if ($budgets->isNotEmpty())
    <section class="home-secG">
      <div class="container">
        @include('partials.home-heading', ['h' => $headings['budget']])

        <div class="swiper-wrap">
          <div class="swiper commanSlider" data-mob="2" data-sm="2.4" data-lg="3.4" data-xl="5">
            <div class="swiper-wrapper">
              @foreach ($budgets as $budget)
                <div class="swiper-slide">
                  <a href="{{ $budget['url'] }}" class="bt-tag">
                    <span class="bt-body">
                      <span class="bt-hole"></span>
                      <span class="bt-price">
                        <small>{{ $budget['label'] }}</small>
                        <strong>{{ $budget['amount'] }}</strong>
                      </span>
                      <span class="bt-pic">
                        <img src="{{ $budget['image'] }}" alt="{{ $budget['label'] }} {{ $budget['amount'] }}"
                          loading="lazy" />
                        <span class="bt-go"><i class="fa-solid fa-arrow-right"></i></span>
                      </span>
                    </span>
                  </a>
                </div>
              @endforeach
            </div>
          </div>
          <div class="swiper-group">
            <button type="button" class="btn-prev" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
            <button type="button" class="btn-next" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
          </div>
        </div>

        <div class="bt-foot">
          <a href="{{ route('products') }}" class="btn btn-black">Shop All Products</a>
        </div>
      </div>
    </section>
  @endif

  @if ($homeGroups->isNotEmpty())
    <section class="home-secH">
      <div class="container">
        @if ($homeGroups->count() > 1)
          <ul class="tab-nav mc-nav">
            @foreach ($homeGroups as $group)
              <li data-tab="group-{{ $group['id'] }}" class="{{ $loop->first ? 'active' : '' }}">{{ $group['name'] }}</li>
            @endforeach
          </ul>
        @endif

        <div class="tab-nav-content">
          @foreach ($homeGroups as $group)
            <div class="tabs {{ $loop->first ? 'active' : '' }}" data-tab="group-{{ $group['id'] }}">
              <div class="mc-grid {{ $loop->even ? 'mc-flip' : '' }}">
                <div class="mc-banner">
                  <img src="{{ $group['image'] }}" alt="{{ $group['name'] }}" loading="lazy" />
                  <div class="mc-content">
                    <h4>{{ $group['name'] }}</h4>
                    @if ($group['text'])
                    <p>{{ $group['text'] }}</p>@endif
                    <a href="{{ $group['url'] }}" class="btn btn-white">Explore All</a>
                  </div>
                </div>

                <div class="mc-right">
                  @include('partials.home-heading', ['h' => $headings['group'], 'highlight' => $group['name']])

                  <div class="swiper-wrap">
                    <div class="swiper commanSlider" data-mob="2" data-sm="2.4" data-lg="3" data-xl="3">
                      <div class="swiper-wrapper">
                        @foreach ($group['cards'] as $card)
                          <div class="swiper-slide">
                            <div class="mc-card">
                              <a href="{{ $card['url'] }}" class="mc-pic"><img src="{{ $card['image'] }}"
                                  alt="{{ $card['name'] }}" loading="lazy" /></a>
                              <div class="mc-info">
                                <div class="mc-text">
                                  <h4>{{ $card['name'] }}</h4>
                                  @if ($card['text'])
                                  <p>{{ $card['text'] }}</p>@endif
                                </div>
                                <a href="{{ $card['url'] }}" class="mc-link">Explore All</a>
                              </div>
                            </div>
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
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  <section class="home-secI">
    <div class="container">
      @include('partials.home-heading', ['h' => $headings['deals']])

      @if ($deal)
        {{-- title: text after "|" is highlighted, e.g. Up to | 50% OFF --}}
        @php $parts = array_map('trim', explode('|', $deal->title, 2)); @endphp
        <div class="ds-banner">
          <div class="ds-content">
            @if ($deal->label)
              <span class="ds-label"><i class="fa-solid fa-bolt"></i>{{ $deal->label }}</span>
            @endif

            <h4 class="ds-title">{{ $parts[0] }} @isset($parts[1])<span>{{ $parts[1] }}</span>@endisset</h4>

            @if ($deal->description)<p class="ds-text">{{ $deal->description }}</p>@endif

            @if ($deal->ends_at)
              <div class="ds-count">
                <p class="ds-count-label">Offer ends in</p>
                <ul class="ds-timer" data-end="{{ $deal->ends_at->format('Y-m-d\TH:i:s') }}">
                  <li><strong data-d>00</strong><small>Days</small></li>
                  <li><strong data-h>00</strong><small>Hours</small></li>
                  <li><strong data-m>00</strong><small>Mins</small></li>
                  <li><strong data-s>00</strong><small>Secs</small></li>
                </ul>
              </div>
            @endif

            <div class="ds-actions">
              @if ($deal->coupon_code)
                <div class="ds-coupon">
                  <span class="ds-code"><small>Use code</small><strong>{{ $deal->coupon_code }}</strong></span>
                  <button type="button" class="ds-copy" data-copy="{{ $deal->coupon_code }}">
                    Copy
                  </button>
                </div>
              @endif
              @if ($deal->button_text && $deal->button_url)
                <a href="{{ url($deal->button_url) }}" class="btn btn-white">{{ $deal->button_text }}</a>
              @endif
            </div>
          </div>

          <div class="ds-pic">
            <span class="ds-panel"></span>
            @if ($deal->badge)
              <span class="ds-off"><small>Save up to</small><strong>{{ $deal->badge }}</strong></span>
            @endif
            <img src="{{ $deal->fileUrl('image') }}" alt="{{ implode(' ', $parts) }}" loading="lazy" />
          </div>
        </div>
      @endif

      @if ($dealProducts->isNotEmpty())
        <div class="swiper-wrap">
          <div class="swiper commanSlider" data-mob="2" data-sm="2.5" data-lg="3.5" data-xl="4">
            <div class="swiper-wrapper">
              @foreach ($dealProducts as $product)
                <div class="swiper-slide">
                  @include('partials.product-card', ['product' => $product])
                </div>
              @endforeach
            </div>
          </div>

          <div class="swiper-group">
            <button type="button" class="btn-prev" aria-label="Previous">
              <i class="fa-solid fa-chevron-left"></i>
            </button>
            <button type="button" class="btn-next" aria-label="Next">
              <i class="fa-solid fa-chevron-right"></i>
            </button>
          </div>
        </div>
      @endif

      <ul class="ds-offers">
        @foreach ($coupons as $coupon)
          <li class="ds-ticket">
            <span class="ds-ico"><i class="fa-solid {{ $coupon->is_percent ? 'fa-tags' : 'fa-credit-card' }}"></i></span>
            <div class="ds-tinfo">
              <h4>{{ $coupon->headline }}</h4>
              <p>{{ $coupon->terms }}</p>
            </div>
            <button type="button" class="ds-tcopy" data-copy="{{ $coupon->code }}">
              {{ $coupon->code }}
            </button>
          </li>
        @endforeach

        @if ($shipping->free_delivery_threshold > 0)
          <li class="ds-ticket">
            <span class="ds-ico"><i class="fa-solid fa-truck-fast"></i></span>
            <div class="ds-tinfo">
              <h4>Free Shipping</h4>
              <p>On orders above ₹{{ number_format((float) $shipping->free_delivery_threshold) }}</p>
            </div>
            <span class="ds-auto">Auto Applied</span>
          </li>
        @endif
      </ul>
    </div>
  </section>

  <section class="home-secJ">
    <div class="container">
      <div class="heading">
        <span>Combo Deals</span>
        <h3>More Essentials. <span>Better Together.</span></h3>
        <p>
          Pair your favourite accessories and discover convenient combo
          deals.
        </p>
      </div>

      <div class="swiper-wrap">
        <div class="swiper commanSlider" data-mob="1.2" data-sm="2.2" data-lg="3" data-xl="4">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <article class="bd-card">
                <div class="bd-media">
                  <span class="bd-tag">Combo</span>
                  <span class="bd-save">Save ₹149</span>
                  <a href="product-detail.html" class="bd-link"><img src="{{ asset('assets/images/home/cat1.jpg')}}"
                      alt="Charger and cable combo" loading="lazy" /></a>
                </div>

                <div class="bd-body">
                  <h4 class="bd-name">
                    <a href="product-detail.html">Charger + Cable Combo</a>
                  </h4>

                  <ul class="bd-list">
                    <li>
                      <span>Goolie 20W Fast Charger</span><strong>₹499</strong>
                    </li>
                    <li>
                      <span>USB-C Braided Cable, 1 m</span><strong>₹249</strong>
                    </li>
                  </ul>

                  <div class="bd-price">
                    <strong class="bd-now">₹599</strong>
                    <del class="bd-old">₹748</del>
                    <span class="bd-off">20% OFF</span>
                  </div>

                  <button type="button" class="btn btn-black bd-cart" data-id="SKU-CMB-CHG-CAB"
                    data-name="Charger + Cable Combo" data-toast-title="Added to Cart"
                    data-toast-text="Charger + Cable Combo has been added to your cart." data-toast-type="success">
                    Add Bundle to Cart
                  </button>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="bd-card">
                <div class="bd-media">
                  <span class="bd-tag">Best Value</span>
                  <span class="bd-save">Save ₹448</span>
                  <a href="product-detail.html" class="bd-link"><img src="{{ asset('assets/images/home/cat2.jpg')}}"
                      alt="Earbuds with charger and cable combo" loading="lazy" /></a>
                </div>

                <div class="bd-body">
                  <h4 class="bd-name">
                    <a href="product-detail.html">Earbuds + Charging Essentials</a>
                  </h4>

                  <ul class="bd-list">
                    <li>
                      <span>Bluetooth Wireless Earbuds</span><strong>₹1,499</strong>
                    </li>
                    <li>
                      <span>Goolie 20W Fast Charger</span><strong>₹499</strong>
                    </li>
                    <li>
                      <span>USB-C Braided Cable, 1 m</span><strong>₹249</strong>
                    </li>
                  </ul>

                  <div class="bd-price">
                    <strong class="bd-now">₹1,799</strong>
                    <del class="bd-old">₹2,247</del>
                    <span class="bd-off">20% OFF</span>
                  </div>

                  <button type="button" class="btn btn-black bd-cart" data-id="SKU-CMB-EAR-ESS"
                    data-name="Earbuds + Charging Essentials" data-toast-title="Added to Cart"
                    data-toast-text="Earbuds + Charging Essentials has been added to your cart."
                    data-toast-type="success">
                    Add Bundle to Cart
                  </button>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="bd-card">
                <div class="bd-media">
                  <span class="bd-tag">Combo</span>
                  <span class="bd-save">Save ₹349</span>
                  <a href="product-detail.html" class="bd-link"><img src="{{ asset('assets/images/home/cat3.jpg')}}"
                      alt="Power bank and cable combo" loading="lazy" /></a>
                </div>

                <div class="bd-body">
                  <h4 class="bd-name">
                    <a href="product-detail.html">Power Bank + Cable Combo</a>
                  </h4>

                  <ul class="bd-list">
                    <li>
                      <span>10000mAh Slim Power Bank</span><strong>₹1,299</strong>
                    </li>
                    <li>
                      <span>USB-C Braided Cable, 1 m</span><strong>₹249</strong>
                    </li>
                  </ul>

                  <div class="bd-price">
                    <strong class="bd-now">₹1,199</strong>
                    <del class="bd-old">₹1,548</del>
                    <span class="bd-off">23% OFF</span>
                  </div>

                  <button type="button" class="btn btn-black bd-cart" data-id="SKU-CMB-PB-CAB"
                    data-name="Power Bank + Cable Combo" data-toast-title="Added to Cart"
                    data-toast-text="Power Bank + Cable Combo has been added to your cart." data-toast-type="success">
                    Add Bundle to Cart
                  </button>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="bd-card">
                <div class="bd-media">
                  <span class="bd-tag">Combo</span>
                  <span class="bd-save">Save ₹149</span>
                  <a href="product-detail.html" class="bd-link"><img src="{{ asset('assets/images/home/cat6.jpg')}}"
                      alt="Mobile cover and charger combo" loading="lazy" /></a>
                </div>

                <div class="bd-body">
                  <h4 class="bd-name">
                    <a href="product-detail.html">Cover + Charger Combo</a>
                  </h4>

                  <ul class="bd-list">
                    <li>
                      <span>Shockproof Back Cover</span><strong>₹299</strong>
                    </li>
                    <li>
                      <span>Goolie 20W Fast Charger</span><strong>₹499</strong>
                    </li>
                  </ul>

                  <div class="bd-price">
                    <strong class="bd-now">₹649</strong>
                    <del class="bd-old">₹798</del>
                    <span class="bd-off">19% OFF</span>
                  </div>

                  <button type="button" class="btn btn-black bd-cart" data-id="SKU-CMB-COV-CHG"
                    data-name="Cover + Charger Combo" data-toast-title="Added to Cart"
                    data-toast-text="Cover + Charger Combo has been added to your cart." data-toast-type="success">
                    Add Bundle to Cart
                  </button>
                </div>
              </article>
            </div>
          </div>
        </div>

        <div class="swiper-group">
          <button type="button" class="btn-prev" aria-label="Previous">
            <i class="fa-solid fa-chevron-left"></i>
          </button>
          <button type="button" class="btn-next" aria-label="Next">
            <i class="fa-solid fa-chevron-right"></i>
          </button>
        </div>
      </div>

      <div class="bd-foot">
        <a href="all-product-listing.html" class="btn btn-outline-black">Explore Combo Deals</a>
      </div>
    </div>
  </section>

  @if ($whys->isNotEmpty())
    <section class="home-secK">
      <div class="container">
        <div class="kw-grid">
          <div class="kw-pic">
            <img src="{{ $whys->first(fn($w) => $w->image)?->fileUrl('image') ?? asset('assets/images/home/why.png') }}"
              alt="Goolie accessories in everyday life" loading="lazy" />
            @if ($headings['why_chip']['title'])
              <span class="kw-chip"><i class="fa-solid fa-bolt"></i>{{ $headings['why_chip']['title'] }}</span>
            @endif
          </div>

          <div class="kw-right">
            @include('partials.home-heading', ['h' => $headings['why']])

            <ul class="kw-list">
              @foreach ($whys as $why)
                <li class="kw-item">
                  <span class="kw-ico"><i class="{{ $why->badge ?: 'fa-solid fa-star' }}"></i></span>
                  <h4>{{ $why->title }}</h4>
                  @if ($why->description)<p>{{ $why->description }}</p>@endif
                  <em>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</em>
                </li>
              @endforeach
            </ul>
          </div>
        </div>
      </div>
    </section>
  @endif

  @if ($recent->isNotEmpty())
    <section class="home-secN">
      <div class="container">
        <div class="rvw-grid">
          <div class="rvw-side">
            <span class="rvw-arch"></span>
            @include('partials.home-heading', ['h' => $headings['recent']])
            <div class="rvw-count">
              <strong>{{ str_pad($recent->count(), 2, '0', STR_PAD_LEFT) }}</strong>
              <small>Products Viewed</small>
            </div>
            <div class="rvw-actions">
              <a href="{{ route('products') }}" class="btn btn-black">Continue Shopping</a>
              <form action="{{ route('recently.clear') }}" method="POST">
                @csrf
                <button type="submit" class="rvw-clear">Clear History</button>
              </form>
            </div>
          </div>

          <div class="swiper-wrap">
            <div class="swiper commanSlider" data-mob="2" data-sm="2.5" data-lg="2.5" data-xl="3">
              <div class="swiper-wrapper">
                @foreach ($recent as $product)
                  <div class="swiper-slide">@include('partials.product-card', ['product' => $product])</div>
                @endforeach
              </div>
            </div>
            <div class="swiper-group">
              <button type="button" class="btn-prev" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
              <button type="button" class="btn-next" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
          </div>
        </div>
      </div>
    </section>
  @endif

  @if ($lifestyles->isNotEmpty())
    <section class="home-secL">
      <div class="container">
        @include('partials.home-heading', ['h' => $headings['lifestyle']])

        <div class="swiper-wrap">
          <div class="swiper commanSlider" data-mob="2" data-sm="2.1" data-lg="3" data-xl="3">
            <div class="swiper-wrapper">
              @foreach ($lifestyles as $item)
                <div class="swiper-slide">
                  <a href="{{ $item->button_url ? url($item->button_url) : route('products') }}" class="ls-card">
                    <span class="ls-pic">
                      <img src="{{ $item->fileUrl('image') }}" alt="{{ $item->title }}" loading="lazy" />
                      <span class="ls-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                      <i class="ls-go fa-solid fa-arrow-right"></i>
                    </span>
                    <span class="ls-info">
                      @if ($item->label)<small>{{ $item->label }}</small>@endif
                      <h4>{{ $item->title }}</h4>
                      @if ($item->description)<p>{{ $item->description }}</p>@endif
                    </span>
                  </a>
                </div>
              @endforeach
            </div>
          </div>

          <div class="swiper-group">
            <button type="button" class="btn-prev" aria-label="Previous">
              <i class="fa-solid fa-chevron-left"></i>
            </button>
            <button type="button" class="btn-next" aria-label="Next">
              <i class="fa-solid fa-chevron-right"></i>
            </button>
          </div>
        </div>

        <div class="ls-foot">
          <a href="{{ route('products') }}" class="btn btn-black">Shop All Products</a>
        </div>
      </div>
    </section>
  @endif

  @if ($reviews->isNotEmpty())
    <section class="home-secM">
      <div class="container">
        @include('partials.home-heading', ['h' => $headings['reviews']])
        <div class="swiper-wrap">
          <div class="swiper singleSlider">
            <div class="swiper-wrapper">
              @foreach ($reviews as $review)
                <div class="swiper-slide">
                  <div class="rv-slide">
                    <p class="rv-text">{{ $review->review }}</p>
                    <span class="rv-name">{{ $review->customer?->name ?? 'Customer' }}</span>
                    @if ($review->verified_purchase)
                      <span class="rv-verified"><i class="fa-solid fa-circle-check"></i>Verified Purchase</span>
                    @endif
                  </div>
                </div>
              @endforeach
            </div>
            <div class="swiper-pagination"></div>
          </div>
        </div>
      </div>
    </section>
  @endif

  @if ($reels->isNotEmpty())
    <section class="home-secR">
      <div class="container">
        @include('partials.home-heading', ['h' => $headings['reels']])

        <div class="swiper-wrap">
          <div class="swiper commanSlider" data-mob="2" data-sm="3.2" data-lg="4" data-xl="4">
            <div class="swiper-wrapper">
              @foreach ($reels as $reel)
                <div class="swiper-slide">
                  <article class="rl-card" tabindex="0" role="button" aria-label="Play reel" data-index="{{ $loop->index }}"
                    data-video="{{ $reel->fileUrl('video') }}">
                    <img class="rl-img" src="{{ $reel->fileUrl('image') }}" alt="{{ $reel->title }}" loading="lazy" />
                    <span class="rl-tag"><i class="fa-brands fa-instagram"></i>Reel</span>
                    <div class="rl-over">
                      <div class="rl-text">
                        <h4>{{ $reel->title }}</h4>
                        @if ($reel->description)<small>{{ $reel->description }}</small>@endif
                      </div>
                      <button type="button" class="play-btn" aria-label="Play"></button>
                    </div>
                  </article>
                </div>
              @endforeach
            </div>
          </div>

          <div class="swiper-group">
            <button type="button" class="btn-prev" aria-label="Previous">
              <i class="fa-solid fa-chevron-left"></i>
            </button>
            <button type="button" class="btn-next" aria-label="Next">
              <i class="fa-solid fa-chevron-right"></i>
            </button>
          </div>
        </div>

        @if ($general->instagram)
          <div class="rl-foot">
            <a href="{{ $general->instagram }}" target="_blank" rel="noopener" class="btn btn-black">
              Follow Us on Instagram
              <i class="fa-brands fa-instagram"></i>
            </a>
          </div>
        @endif
      </div>
    </section>
  @endif

  @if ($faqs->isNotEmpty())
    <section class="home-secO">
      <div class="container">
        @include('partials.home-heading', ['h' => $headings['faq'], 'break' => true])
        <div class="accordion-wrapper fq-list">
          @foreach ($faqs as $faq)
            <div class="accordion-item fq-item">
              <div class="accordion-header fq-head">
                <h4>{{ $faq->question }}</h4>
                <span class="accordion-icon">+</span>
              </div>
              <div class="accordion-content fq-body">
                @if ($faq->answer !== strip_tags($faq->answer))
                  {!! $faq->answer !!}
                @else
                  <p>{!! nl2br(e($faq->answer)) !!}</p>
                @endif
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  @include('partials.newsletter')

@endsection