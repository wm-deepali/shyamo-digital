@extends('layouts.app')
@section('title', 'All product listing | Mobile Accessories & Mobile Covers')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/product-listing/product-listing.css') }}">
@endpush

@section('content')

  @php
    $pickedAttr = collect((array) request('attr'))->flatten()->all();
    $icon = fn($slug) => collect(['charger' => 'fa-plug', 'earbud' => 'fa-headphones', 'earphone' => 'fa-headphones-simple', 'cable' => 'fa-link', 'power' => 'fa-battery-full', 'cover' => 'fa-mobile-screen-button', 'tv' => 'fa-tv'])
      ->first(fn($v, $k) => str_contains($slug, $k), 'fa-layer-group');
  @endphp

  <section class="listing-banner">
    <div class="container">
      <ul class="crumb">
        <li><a href="{{ url('/') }}">Home</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li class="current">Shop All</li>
      </ul>
      <div class="banner-grid">
        <div class="banner-content">
          <span class="eyebrow">Shop All Products</span>
          <h1 class="banner-title">Everything Your Phone <span>Needs.</span></h1>
          <p class="banner-desc">Chargers, earbuds, cables, power banks and covers, all in one place. Filter by phone
            model, budget and usage to find your match.</p>
          <div class="banner-btns">
            <a href="#listingMain" class="btn btn-black">Shop All Products</a>
            <a href="#listingCollect" class="btn btn-outline-black">Find Your Device</a>
          </div>
          <ul class="banner-note">
            <li>Free Shipping above ₹499</li>
            <li>Secure Payments</li>
            <li>Easy Returns</li>
          </ul>
        </div>
        <div class="banner-visual">
          <span class="banner-panel"></span>
          <img src="{{ asset('assets/images/home/banner-hero.png') }}" alt="Goolie chargers, earbuds and mobile covers" />
          <div class="img-tag"><span class="tag-gem"></span><span class="tag-text"><b>Goolie</b><small>by Shyamo
                Digital</small></span></div>
        </div>
      </div>
    </div>
  </section>

  <section class="listing-collect" id="listingCollect">
    <div class="container">
      <div class="heading">
        <span>Shop by Collection</span>
        <h3>Find Your <span>Perfect Match</span></h3>
        <p>Browse by category, phone model, budget, deals or the way you use your phone.</p>
      </div>
      <ul class="tab-nav cl-nav">
        <li data-tab="1" class="active"><i class="fa-solid fa-layer-group"></i>Categories</li>
        <li data-tab="2"><i class="fa-solid fa-mobile-screen-button"></i>Phone Model</li>
        <li data-tab="3"><i class="fa-solid fa-indian-rupee-sign"></i>Budget</li>
        <li data-tab="4"><i class="fa-solid fa-tags"></i>Deals &amp; Offers</li>
        <li data-tab="5"><i class="fa-solid fa-bolt"></i>Usage</li>
      </ul>
      <div class="tab-nav-content cl-content">
        <div class="tabs active" data-tab="1">
          <p class="cl-note">Pick a category to start shopping.</p>
          <div class="swiper-wrap">
            <div class="swiper commanSlider" data-mob="1.2" data-sm="2.2" data-lg="3" data-xl="3">
              <div class="swiper-wrapper">
                @foreach ($categoryTree as $cat)
                  <div class="swiper-slide">
                    <article class="cl-cat">
                      <a href="{{ url('category/' . $cat->slug) }}" class="cl-cat-head">
                        <span class="cl-ico"><i class="fa-solid {{ $icon($cat->slug) }}"></i></span>
                        <div class="cl-cat-text">
                          <h4>{{ $cat->name }}</h4>
                          <small>{{ $cat->children->pluck('name')->take(3)->implode(', ') ?: $cat->sub_title }}</small>
                        </div>
                        <i class="cl-go fa-solid fa-arrow-right"></i>
                      </a>
                    </article>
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
        <div class="tabs" data-tab="2">
          <p class="cl-note">Select your model to get the best accessories.</p>
          <div class="swiper-wrap">
            <div class="swiper commanSlider" data-mob="1.2" data-sm="2.2" data-lg="3" data-xl="4">
              <div class="swiper-wrapper">
                @foreach ($deviceBrands as $brand)
                  <div class="swiper-slide">
                    <a href="{{ url('products') }}?device[]={{ $brand->slug }}#listingMain" class="cl-tile"><span
                        class="cl-ico"><img src="{{ $brand->logo_url }}" alt="" /></span><span
                        class="cl-tile-text"><strong>{{ $brand->name }}</strong><small>Covers &amp;
                          accessories</small></span><i class="cl-go fa-solid fa-arrow-right"></i></a>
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
        <div class="tabs" data-tab="3">
          <p class="cl-note">Browse the products based on your budget.</p>
          <div class="swiper-wrap">
            <div class="swiper commanSlider" data-mob="1.2" data-sm="2.2" data-lg="3" data-xl="4">
              <div class="swiper-wrapper">
                <div class="swiper-slide">
                  <a href="{{ url('products') }}?budget[]=2000%2B#listingMain" class="cl-tile"><span class="cl-ico"><i
                        class="fa-solid fa-indian-rupee-sign"></i></span><span class="cl-tile-text"><strong>₹2,000 &amp;
                        Above</strong><small>Premium picks</small></span><i class="cl-go fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="swiper-slide">
                  <a href="{{ url('products') }}?budget[]=1000-1999#listingMain" class="cl-tile"><span class="cl-ico"><i
                        class="fa-solid fa-indian-rupee-sign"></i></span><span class="cl-tile-text"><strong>₹1,000 –
                        ₹1,999</strong><small>Power banks &amp; combos</small></span><i
                      class="cl-go fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="swiper-slide">
                  <a href="{{ url('products') }}?budget[]=500-999#listingMain" class="cl-tile"><span class="cl-ico"><i
                        class="fa-solid fa-indian-rupee-sign"></i></span><span class="cl-tile-text"><strong>₹500 –
                        ₹999</strong><small>Adapters &amp; earbuds</small></span><i
                      class="cl-go fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="swiper-slide">
                  <a href="{{ url('products') }}?budget[]=300-499#listingMain" class="cl-tile"><span class="cl-ico"><i
                        class="fa-solid fa-indian-rupee-sign"></i></span><span class="cl-tile-text"><strong>₹300 –
                        ₹499</strong><small>Chargers &amp; earphones</small></span><i
                      class="cl-go fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="swiper-slide">
                  <a href="{{ url('products') }}?budget[]=0-299#listingMain" class="cl-tile"><span class="cl-ico"><i
                        class="fa-solid fa-indian-rupee-sign"></i></span><span class="cl-tile-text"><strong>Under
                        ₹299</strong><small>Cables, covers &amp; more</small></span><i
                      class="cl-go fa-solid fa-arrow-right"></i></a>
                </div>
              </div>
            </div>
            <div class="swiper-group">
              <button type="button" class="btn-prev" aria-label="Previous"><i
                  class="fa-solid fa-chevron-left"></i></button>
              <button type="button" class="btn-next" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
          </div>
        </div>
        <div class="tabs" data-tab="4">
          <p class="cl-note">Purchase with value deals &amp; ongoing offers.</p>
          <div class="swiper-wrap">
            <div class="swiper commanSlider" data-mob="1.2" data-sm="2.2" data-lg="3" data-xl="4">
              <div class="swiper-wrapper">
                @foreach ($offers as $offer)
                  <div class="swiper-slide">
                    <a href="{{ url('products') }}?offer[]={{ $offer->id }}#listingMain" class="cl-tile"><span
                        class="cl-ico"><i class="fa-solid fa-tags"></i></span><span
                        class="cl-tile-text"><strong>{{ $offer->name }}</strong><small>View products</small></span><i
                        class="cl-go fa-solid fa-arrow-right"></i></a>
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
        <div class="tabs" data-tab="5">
          <p class="cl-note">Shop by usage and fulfil your requirement fast.</p>
          <div class="swiper-wrap">
            <div class="swiper commanSlider" data-mob="1.2" data-sm="2.2" data-lg="3" data-xl="4">
              <div class="swiper-wrapper">
                @foreach ($attributes->get('Usage')?->values ?? [] as $v)
                  <div class="swiper-slide">
                    <a href="{{ url('products') }}?attr[{{ $v->attribute_id }}][]={{ $v->id }}#listingMain"
                      class="cl-tile"><span class="cl-ico"><i class="fa-solid fa-bolt"></i></span><span
                        class="cl-tile-text"><strong>{{ $v->value }}</strong><small>Shop now</small></span><i
                        class="cl-go fa-solid fa-arrow-right"></i></a>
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
      </div>
    </div>
  </section>

  <section class="listing-main" id="listingMain">
    <div class="container">
      <input type="checkbox" id="filterToggle" class="filter-toggle" hidden />

      <div class="listing-toolbar">
        <p class="listing-count">Showing <b>{{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}</b> of
          <b>{{ $products->total() }}</b> products
        </p>
        <div class="listing-tools">
          <label for="filterToggle" class="tool-btn"><i class="fa-solid fa-sliders"></i> Filter</label>
          <div class="view-switch" aria-label="Grid view">
            <button type="button" class="view-btn" data-cols="3" aria-label="3 columns"><i
                class="fa-solid fa-table-cells-large"></i></button>
            <button type="button" class="view-btn active" data-cols="4" aria-label="4 columns"><i
                class="fa-solid fa-table-cells"></i></button>
          </div>
          <div class="listing-sort">
            <label for="listingSort">Sort By</label>
            <div class="sort-box">
              <select id="listingSort" name="sort" form="filterPanel">
                @foreach (['recommended' => 'Recommended', 'newest' => 'New Arrivals', 'sold' => 'Best Selling', 'rating' => 'Customer Rating', 'discount' => 'Biggest Discount', 'low' => 'Price: Low to High', 'high' => 'Price: High to Low'] as $value => $label)
                  <option value="{{ $value }}" {{ $sort === $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
              </select>
              <i class="fa-solid fa-chevron-down"></i>
            </div>
          </div>
        </div>
      </div>

      <div class="listing-layout">
        <label for="filterToggle" class="filter-overlay" aria-hidden="true"></label>

        <form class="listing-filter" id="filterPanel" action="{{ url('products') }}#listingMain" method="get"
          aria-label="Product filters">
          @foreach ((array) request('collection') as $slug)
            <input type="hidden" name="collection[]" value="{{ $slug }}">
          @endforeach
          @if (request('q'))
            <input type="hidden" name="q" value="{{ request('q') }}">
          @endif
          <div class="f-head">
            <div class="f-ttl"><span class="f-icon"><i class="fa-solid fa-sliders"></i></span>
              <h4>Filter By</h4>
            </div>
            <button type="reset" class="f-clear">Clear All</button>
            <label for="filterToggle" class="f-close" aria-label="Close filters"><i class="fa-solid fa-xmark"></i></label>
          </div>
          <div class="f-scroll">
            <details class="f-group" open>
              <summary><span class="f-ico"><i class="fa-solid fa-layer-group"></i></span>Category</summary>
              <div class="f-body ">
                <div class="f-tree">
                  @foreach ($categoryTree as $cat)
                    <div class="f-cat">
                      <label class="f-check f-parent"><input type="checkbox" name="category[]" value="{{ $cat->slug }}" {{ in_array($cat->slug, (array) request('category')) ? 'checked' : '' }} /><span
                          class="f-box"></span><span class="f-text">{{ $cat->name }}</span></label>
                      <div class="f-sub">
                        @foreach ($cat->children as $sub)
                          <label class="f-check"><input type="checkbox" name="sub[]" value="{{ $sub->slug }}" {{ in_array($sub->slug, (array) request('sub')) ? 'checked' : '' }} /><span
                              class="f-box"></span><span class="f-text">{{ $sub->name }}</span></label>
                        @endforeach
                      </div>
                    </div>
                  @endforeach
                </div>
              </div>
            </details>
            <details class="f-group" open>
              <summary><span class="f-ico"><i class="fa-solid fa-mobile-screen-button"></i></span>Phone Model</summary>
              <div class="f-body f-chips">
                @foreach ($deviceBrands as $brand)
                  <label class="f-chip"><input type="checkbox" name="device[]" value="{{ $brand->slug }}" {{ in_array($brand->slug, (array) request('device')) ? 'checked' : '' }} /><span>{{ $brand->name }}</span></label>
                @endforeach
              </div>
            </details>
            <details class="f-group" open>
              <summary><span class="f-ico"><i class="fa-solid fa-indian-rupee-sign"></i></span>Price</summary>
              <div class="f-body f-price">
                <div>
                  <p class="f-label">Quick Budget</p>
                  <div class="f-chips">
                    @foreach (['0-299' => 'Under ₹299', '300-499' => '₹300 – ₹499', '500-999' => '₹500 – ₹999', '1000-1999' => '₹1,000 – ₹1,999', '2000+' => '₹2,000 & Above'] as $value => $label)
                      <label class="f-chip"><input type="checkbox" name="budget[]" value="{{ $value }}" {{ in_array($value, (array) request('budget')) ? 'checked' : '' }} /><span>{{ $label }}</span></label>
                    @endforeach
                  </div>
                </div>
                <div>
                  <p class="f-label">Custom Range</p>
                  <div class="price-range" data-min="0" data-max="5000">
                    <div class="range-track"><span class="range-fill"></span></div>
                    <input type="range" class="range-min" min="0" max="5000" step="100"
                      value="{{ (int) request('price_min', 0) }}" aria-label="Minimum price" />
                    <input type="range" class="range-max" min="0" max="5000" step="100"
                      value="{{ (int) request('price_max', 5000) }}" aria-label="Maximum price" />
                  </div>
                  <div class="price-inputs">
                    <label><span>Min</span><b>₹</b><input type="number" name="price_min" class="in-min"
                        value="{{ (int) request('price_min', 0) }}" min="0" max="5000" step="100" /></label>
                    <i class="price-dash"></i>
                    <label><span>Max</span><b>₹</b><input type="number" name="price_max" class="in-max"
                        value="{{ (int) request('price_max', 5000) }}" min="0" max="5000" step="100" /></label>
                  </div>
                </div>
              </div>
            </details>
            <details class="f-group">
              <summary><span class="f-ico"><i class="fa-solid fa-tags"></i></span>Deals &amp; Offers</summary>
              <div class="f-body f-switches">
                @foreach ($offers as $offer)
                  <label class="f-switch"><input type="checkbox" name="offer[]" value="{{ $offer->id }}" {{ in_array($offer->id, (array) request('offer')) ? 'checked' : '' }} /><span
                      class="f-text">{{ $offer->name }}</span><span class="f-track"></span></label>
                @endforeach
              </div>
            </details>
            @foreach ($attributes as $name => $attribute)
              <details class="f-group" {{ $attribute->values->pluck('id')->intersect($pickedAttr)->isNotEmpty() ? 'open' : '' }}>
                <summary>
                  <span class="f-ico"><i
                      class="fa-solid {{ ['Usage' => 'fa-bolt', 'Wattage' => 'fa-gauge-high', 'Port Type' => 'fa-plug'][$name] ?? 'fa-list' }}"></i></span>{{ $name }}
                </summary>
                <div class="f-body f-chips">
                  @foreach ($attribute->values as $v)
                    <label class="f-chip"><input type="checkbox" name="attr[{{ $v->attribute_id }}][]" value="{{ $v->id }}" {{ in_array($v->id, $pickedAttr) ? 'checked' : '' }} /><span>{{ $v->value }}</span></label>
                  @endforeach
                </div>
              </details>
            @endforeach
            <details class="f-group">
              <summary><span class="f-ico"><i class="fa-solid fa-star"></i></span>Customer Rating</summary>
              <div class="f-body f-list">
                @foreach (['4.5', '4', '3'] as $value)
                  <label class="f-check"><input type="radio" name="rating" value="{{ $value }}" {{ request('rating') === $value ? 'checked' : '' }} /><span class="f-box is-radio"></span><span
                      class="f-text f-stars">@for ($i = 1; $i <= 5; $i++)<i
                      class="{{ $i <= ceil($value) ? 'fa-solid' : 'fa-regular' }} fa-star"></i>@endfor<em>{{ number_format($value, 1) }}
                        &amp; Above</em></span></label>
                @endforeach
              </div>
            </details>
            <details class="f-group">
              <summary><span class="f-ico"><i class="fa-solid fa-box-open"></i></span>Availability</summary>
              <div class="f-body f-switches">
                <label class="f-switch"><input type="checkbox" name="availability[]" value="in-stock" {{ in_array('in-stock', (array) request('availability')) ? 'checked' : '' }} /><span class="f-text">In
                    Stock Only</span><span class="f-track"></span></label>
                <label class="f-switch"><input type="checkbox" name="availability[]" value="new" {{ in_array('new', (array) request('availability')) ? 'checked' : '' }} /><span class="f-text">New Arrivals</span><span
                    class="f-track"></span></label>
              </div>
            </details>
          </div>
          <div class="f-foot">
            <button type="reset" class="btn btn-outline-black">Clear All</button>
            <button type="submit" class="btn btn-black">Apply Filters</button>
          </div>
        </form>

        <div class="listing-content">
          <div class="listing-grid" id="listingGrid">
            @forelse ($products as $product)
              @include('partials.product-card', ['product' => $product])

              @if ($products->onFirstPage() && ($loop->iteration === 4 || ($loop->last && $loop->iteration < 4)))
                <div class="listing-promo">
                  <span class="lp-ico"><i class="fa-solid fa-truck-fast"></i></span>
                  <div class="lp-text">
                    <h3>Free Shipping on Orders Above ₹499</h3>
                    <p>Easy returns and secure payments on every accessory you order.</p>
                  </div>
                  <a href="{{ url('products') }}?sort=discount#listingMain" class="btn btn-black">Shop Best Deals</a>
                </div>
              @endif
            @empty
              <p>No products found.</p>
            @endforelse
          </div>

          @if ($products->hasPages())
            @php
              $current = $products->currentPage();
              $last = $products->lastPage();
              $pages = collect([1, $current - 1, $current, $current + 1, $last])->filter(fn($p) => $p >= 1 && $p <= $last)->unique()->sort()->values();
              $link = fn($p) => $products->url($p) . '#listingMain';
            @endphp
            <nav class="listing-pagination" aria-label="Product pages">
              <a href="{{ $current > 1 ? $link($current - 1) : 'javascript:void(0)' }}"
                class="pg-nav {{ $current > 1 ? '' : 'is-disabled' }}"><i class="fa-solid fa-arrow-left-long"></i>
                Previous</a>
              <ul>
                @foreach ($pages as $i => $page)
                  @if ($i && $page - $pages[$i - 1] > 1)
                  <li class="dots">…</li>@endif
                  <li><a href="{{ $link($page) }}" @if ($page === $current) class="active" aria-current="page"
                  @endif>{{ str_pad($page, 2, '0', STR_PAD_LEFT) }}</a></li>
                @endforeach
              </ul>
              <a href="{{ $current < $last ? $link($current + 1) : 'javascript:void(0)' }}"
                class="pg-nav {{ $current < $last ? '' : 'is-disabled' }}">Next <i
                  class="fa-solid fa-arrow-right-long"></i></a>
            </nav>
          @endif
        </div>
      </div>
    </div>
  </section>

  @if ($recent->isNotEmpty())
    <section class="listing-recent">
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

  <section class="listing-journal">
    <div class="container">
      <div class="pd-grid">
        <div class="pd-pic">
          <img src="{{ asset('assets/images/home/why.png') }}" alt="Shopping smart with Goolie" loading="lazy" />
          <span class="pd-chip"><i class="fa-solid fa-bolt"></i>Shopping Guide</span>
        </div>
        <div class="pd-right">
          <div class="heading">
            <span>Shopping Guide</span>
            <h3>Shop Smart, <span>Find Your Fit</span></h3>
            <p>Four quick steps to pick accessories that suit your phone, your budget and the way you use it every day.
            </p>
          </div>
          <ul class="pd-list">
            <li class="pd-item"><span class="pd-ico"><i class="fa-solid fa-mobile-screen-button"></i></span>
              <h4>Pick Your Phone Model</h4>
              <p>Covers and cables fit best when they match your exact device.</p><em>01</em>
            </li>
            <li class="pd-item"><span class="pd-ico"><i class="fa-solid fa-layer-group"></i></span>
              <h4>Choose a Category</h4>
              <p>Start with chargers, earbuds, cables, power banks or covers.</p><em>02</em>
            </li>
            <li class="pd-item"><span class="pd-ico"><i class="fa-solid fa-indian-rupee-sign"></i></span>
              <h4>Set Your Budget</h4>
              <p>Use the price range to see only what fits your spend.</p><em>03</em>
            </li>
            <li class="pd-item"><span class="pd-ico"><i class="fa-solid fa-tags"></i></span>
              <h4>Look for Deals</h4>
              <p>Combo deals and offers help you get more for less.</p><em>04</em>
            </li>
          </ul>
          <ul class="pd-watts">
            <li><strong>Under ₹299</strong><small>Cables &amp; covers</small></li>
            <li><strong>₹300 – ₹499</strong><small>Chargers &amp; earphones</small></li>
            <li><strong>₹500 – ₹999</strong><small>Adapters &amp; earbuds</small></li>
            <li><strong>₹1,000+</strong><small>Power banks &amp; combos</small></li>
          </ul>
          <div class="pd-btns">
            <a href="#listingMain" class="btn btn-black">Shop All Products</a>
            <a href="#listingCollect" class="btn btn-outline-black">Find Your Device</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  @if ($alsoLike->isNotEmpty())
    <section class="listing-like">
      <div class="container">
        <div class="heading">
          <span>Curated for You</span>
          <h3>You May <span>Also Like</span></h3>
          <p>Discover more accessories and essentials that pair well with your pick.</p>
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

  <section class="home-secQ">
    <div class="container">
      <div class="nl-grid">
        <div class="nl-left">
          <div class="heading">
            <span>Newsletter</span>
            <h3>Stay Connected <br /><span>with Goolie.</span></h3>
            <p>Subscribe to get updates on new arrivals, exclusive deals and the latest collections.</p>
          </div>
          <ul class="nl-points">
            <li><i class="fa-solid fa-bolt"></i>New Arrivals</li>
            <li><i class="fa-solid fa-tags"></i>Exclusive Deals</li>
            <li><i class="fa-solid fa-wand-magic-sparkles"></i>Latest Collections</li>
          </ul>
        </div>
        <div class="nl-card">
          <span class="nl-arch"></span>
          <form class="form nl-form" action="javascript:void(0)">
            <div class="nl-row">
              <div class="form-group">
                <input type="email" id="nlEmail" name="email" placeholder=" " required />
                <label for="nlEmail">Enter your email address</label>
              </div>
              <button type="submit" class="btn btn-black">Subscribe Now</button>
            </div>
            <label class="nl-consent" for="nlConsent">
              <input type="checkbox" id="nlConsent" name="consent" required />
              <span>I agree to receive emails from Goolie about offers and new products. You can unsubscribe anytime. Read
                our <a href="javascript:void(0)">Privacy Policy</a>.</span>
            </label>
          </form>
        </div>
      </div>
    </div>
  </section>

@endsection

@push('scripts')
  <script>
    $(window).on("load", function () {
      setInterval(function () { $("header").addClass("header-fixed"); }, 100);
    });

    $(function () {
      var $form = $('#filterPanel');
      var timer;

      $('#listingSort').on('change', function () { $form.trigger('submit'); });

      $form.find('[type="reset"]').on('click', function (e) {
        e.preventDefault();
        window.location = "{{ url('products') }}#listingMain";
      });

      // Desktop: change hote hi apply. Mobile drawer: Apply button se hi.
      $form.on('change', 'input', function () {
        if ($form.find('.f-close').is(':visible')) return; // drawer mode

        clearTimeout(timer);
        timer = setTimeout(function () { $form.trigger('submit'); }, 600);
      });
    });

    (function () {
      var range = document.querySelector(".price-range");
      if (range) {
        var form = range.closest("form");
        var minR = range.querySelector(".range-min"), maxR = range.querySelector(".range-max"), fill = range.querySelector(".range-fill");
        var minI = form.querySelector(".in-min"), maxI = form.querySelector(".in-max");
        var MIN = +range.dataset.min, MAX = +range.dataset.max, GAP = 500;

        function paint() {
          var a = +minR.value, b = +maxR.value;
          fill.style.left = ((a - MIN) / (MAX - MIN)) * 100 + "%";
          fill.style.right = 100 - ((b - MIN) / (MAX - MIN)) * 100 + "%";
          minR.style.zIndex = a > MAX - (MAX - MIN) * 0.1 ? 3 : 2;
          maxR.style.zIndex = 2;
        }
        function fromRange(e) {
          var a = +minR.value, b = +maxR.value;
          if (b - a < GAP) {
            if (e.target === minR) minR.value = a = b - GAP;
            else maxR.value = b = a + GAP;
          }
          minI.value = a; maxI.value = b; paint();
        }
        function fromInput() {
          var a = parseInt(minI.value, 10), b = parseInt(maxI.value, 10);
          if (isNaN(a)) a = MIN;
          if (isNaN(b)) b = MAX;
          a = Math.max(MIN, Math.min(a, MAX - GAP));
          b = Math.min(MAX, Math.max(b, a + GAP));
          minI.value = minR.value = a; maxI.value = maxR.value = b; paint();
        }
        minR.addEventListener("input", fromRange);
        maxR.addEventListener("input", fromRange);
        minI.addEventListener("change", fromInput);
        maxI.addEventListener("change", fromInput);
        paint();
      }

      var grid = document.getElementById("listingGrid");
      var btns = document.querySelectorAll(".view-switch .view-btn");
      btns.forEach(function (btn) {
        btn.addEventListener("click", function () {
          btns.forEach(function (b) { b.classList.remove("active"); });
          btn.classList.add("active");
          grid.classList.toggle("is-3", btn.dataset.cols === "3");
        });
      });
    })();
  </script>
@endpush