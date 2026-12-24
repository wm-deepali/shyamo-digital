@extends('layouts.app')
@section('title', $category->meta_title ?: $category->name . ' | Goolie')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/listing/listing.css') }}">
@endpush

@section('content')

  @php
    $sorts = ['recommended' => 'Recommended', 'newest' => 'New Arrivals', 'sold' => 'Best Selling', 'low' => 'Price: Low to High', 'high' => 'Price: High to Low', 'rating' => 'Customer Rating'];
    $pickedPrice = (array) request('price');
    $pickedAttr = collect((array) request('attr'))->flatten()->all();
    $dual = request('port') === 'dual';
  @endphp

  <section class="product-banner">
    <div class="container">
      <ul class="crumb">
        <li><a href="{{ url('/') }}">Home</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li><a href="{{ url('categories') }}">Shop All</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li class="current">{{ $category->name }}</li>
      </ul>

      <div class="banner-grid">
        <div class="banner-content">
          <p class="eyebrow">{{ $category->name }}</p>
          <h1>Charge Faster. <span>Stay Powered.</span></h1>
          <p class="banner-text">{{ $category->sub_title ?: $category->meta_description }}</p>
          <div class="banner-btns">
            <a href="#products" class="btn btn-black">Shop {{ $category->name }}</a>
            <a href="javascript:void(0)" data-model=".filter-pop" class="btn btn-outline-black">Find Your Device</a>
          </div>
          <ul class="banner-points">
            <li>Free Shipping above ₹499</li>
            <li>Secure Payments</li>
            <li>Easy Returns</li>
          </ul>
        </div>
        <div class="banner-visual">
          <span class="banner-panel"></span>
          <img src="{{ asset('assets/images/home/banner-hero.png') }}" alt="Goolie {{ $category->name }}" />
        </div>
      </div>
    </div>
  </section>

  <section class="product-secB" id="products">
    <div class="container">
      <ul class="tab-nav pb-nav">
        <li data-tab="1" data-sub="" class="{{ $activeSub ? '' : 'active' }}">All {{ $category->name }}</li>
        @foreach ($subCategories as $sub)
          <li data-tab="1" data-sub="{{ $sub->slug }}" class="{{ $activeSub?->id === $sub->id ? 'active' : '' }}">
            {{ $sub->name }}</li>
        @endforeach
      </ul>

      <div class="tab-nav-content">
        <div class="tabs active" data-tab="1">
          <div class="heading">
            <span>The {{ $category->name }} Range</span>
            <h3>Find the Right <span>{{ $activeSub->name ?? $category->name }}</span></h3>
            <p>Quality products for every phone and every budget.</p>
          </div>

          <div class="pb-toolbar">
            <p class="pb-count"><b>{{ $products->total() }}</b> Products</p>

            <div class="pb-tools">
              <button type="button" class="tool-btn filter-btn" data-model=".filter-pop"><i
                  class="fa-solid fa-sliders"></i> Filter</button>
              <button type="button" class="tool-btn sort-btn" aria-expanded="false"><i
                  class="fa-solid fa-arrow-down-wide-short"></i> Sort</button>
            </div>

            <div class="pb-sort">
              <label for="pbSort1">Sort By</label>
              <div class="sort-box">
                <select id="pbSort1" class="custom-select">
                  @foreach ($sorts as $value => $label)
                    <option value="{{ $value }}" {{ $sort === $value ? 'selected' : '' }}>{{ $label }}</option>
                  @endforeach
                </select>
                <i class="fa-solid fa-chevron-down"></i>
              </div>
              <span class="sort-overlay"></span>
              <div class="sort-modal" role="dialog" aria-label="Sort products">
                <div class="sm-head">
                  <h4>Sort By</h4>
                  <button type="button" class="sm-close" aria-label="Close sort"><i
                      class="fa-solid fa-xmark"></i></button>
                </div>
                <ul class="sm-list">
                  @foreach ($sorts as $value => $label)
                    <li><label>
                        <input type="radio" name="pbSortM" value="{{ $value }}" {{ $sort === $value ? 'checked' : '' }} />
                        <span class="sm-text">{{ $label }}</span>
                        <i class="sm-tick fa-solid fa-check"></i>
                      </label></li>
                  @endforeach
                </ul>
              </div>
            </div>

            <div class="pb-chips">
              <span class="pb-chip"><input type="radio" name="pbPrice" id="pbc1" data-price="" {{ !$pickedPrice && !$dual ? 'checked' : '' }} /><label for="pbc1">All</label></span>
              <span class="pb-chip"><input type="radio" name="pbPrice" id="pbc2" data-price="0-499" {{ $pickedPrice === ['0-499'] ? 'checked' : '' }} /><label for="pbc2">Under ₹499</label></span>
              <span class="pb-chip"><input type="radio" name="pbPrice" id="pbc3" data-price="500-999" {{ $pickedPrice === ['500-999'] ? 'checked' : '' }} /><label for="pbc3">₹500 – ₹999</label></span>
              <span class="pb-chip"><input type="radio" name="pbPrice" id="pbc4" data-price="1000+" {{ $pickedPrice === ['1000+'] ? 'checked' : '' }} /><label for="pbc4">Above ₹999</label></span>
              @if ($filterAttributes->flatMap(fn($ca) => $ca->attribute->values)->contains('value', 'Dual Port'))
                <span class="pb-chip"><input type="radio" name="pbPrice" id="pbc5" data-port="dual" {{ $dual ? 'checked' : '' }} /><label for="pbc5">Dual Port</label></span>
              @endif
            </div>
          </div>

          <div class="pb-grid">
            @forelse ($products as $product)
              @include('partials.product-card', ['product' => $product])

              @if ($products->onFirstPage() && ($loop->iteration === 4 || ($loop->last && $loop->iteration < 4)))
                <div class="pb-promo">
                  <span class="pb-promo-ico"><i class="fa-solid fa-truck-fast"></i></span>
                  <div class="pb-promo-text">
                    <h3>Free Shipping on Orders Above ₹499</h3>
                    <p>Easy returns and secure payments on every order.</p>
                  </div>
                  <a href="{{ url('products') }}" class="btn btn-black">Shop All Products</a>
                </div>
              @endif
            @empty
              <p>No products found.</p>
            @endforelse
          </div>

          @if ($products->total())
            <div class="pb-more">
              @if ($products->hasMorePages())
                <button type="button" class="btn btn-outline-black" id="loadMore"
                  data-next="{{ $products->nextPageUrl() }}">Load More Products</button>
              @endif
              <span class="pb-bar"><i
                  style="width: {{ round($products->lastItem() / $products->total() * 100) }}%"></i></span>
              <p>Showing <span id="shown">{{ $products->lastItem() ?? 0 }}</span> of {{ $products->total() }} products</p>
            </div>
          @endif
        </div>
      </div>
    </div>
  </section>

  @if ($recent->isNotEmpty())
    <section class="product-secC">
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
                <div class="swiper-slide">
                  @include('partials.product-card', ['product' => $item])
                </div>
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

  @if (Str::contains($category->slug, 'charger'))
    <section class="product-secD">
      <div class="container">
        <div class="pd-grid">
          <div class="pd-pic">
            <img src="{{ asset('assets/images/home/why.png') }}" alt="Choosing the right Goolie charger" loading="lazy" />
            <span class="pd-chip"><i class="fa-solid fa-bolt"></i>Buying Guide</span>
          </div>
          <div class="pd-right">
            <div class="heading">
              <span>Buying Guide</span>
              <h3>Pick the Right <span>Charger</span></h3>
              <p>Four quick checks to make sure your charger fits your phone and charges it the way it should.</p>
            </div>
            <ul class="pd-list">
              <li class="pd-item"><span class="pd-ico"><i class="fa-solid fa-plug"></i></span>
                <h4>Check the Port</h4>
                <p>Match the connector on your phone, like Type-C or Lightning.</p><em>01</em>
              </li>
              <li class="pd-item"><span class="pd-ico"><i class="fa-solid fa-gauge-high"></i></span>
                <h4>Match the Wattage</h4>
                <p>Choose the same or higher wattage than your phone supports.</p><em>02</em>
              </li>
              <li class="pd-item"><span class="pd-ico"><i class="fa-solid fa-shield-halved"></i></span>
                <h4>Look for Safety</h4>
                <p>Pick chargers with overheat and short-circuit protection.</p><em>03</em>
              </li>
              <li class="pd-item"><span class="pd-ico"><i class="fa-solid fa-link"></i></span>
                <h4>Pair a Good Cable</h4>
                <p>A sturdy braided cable helps you get the full charging speed.</p><em>04</em>
              </li>
            </ul>
            <ul class="pd-watts">
              <li><strong>5 – 10W</strong><small>Earbuds &amp; gadgets</small></li>
              <li><strong>18 – 25W</strong><small>Everyday phones</small></li>
              <li><strong>30 – 45W</strong><small>Fast charging phones</small></li>
              <li><strong>45W+</strong><small>Tablets &amp; laptops</small></li>
            </ul>
            <div class="pd-btns">
              <a href="#products" class="btn btn-black">Shop Fast Chargers</a>
              <a href="javascript:void(0)" data-model=".filter-pop" class="btn btn-outline-black">Find Your Device</a>
            </div>
          </div>
        </div>
      </div>
    </section>
  @endif

  @if ($alsoLike->isNotEmpty())
    <section class="product-secE">
      <div class="container">
        <div class="heading">
          <span>Curated for You</span>
          <h3>You May <span>Also Like</span></h3>
          <p>Discover more essentials that pair well with your pick.</p>
        </div>
        <div class="swiper-wrap">
          <div class="swiper commanSlider" data-mob="2" data-sm="2.5" data-lg="3.5" data-xl="4">
            <div class="swiper-wrapper">
              @foreach ($alsoLike as $item)
                <div class="swiper-slide">
                  @include('partials.product-card', ['product' => $item])
                </div>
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

  <div class="model filter-pop">
    <button type="button" class="close" aria-label="Close filter">
      <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0.5 0.5L25.5 25.5M0.5 25.5L25.5 0.5" stroke="currentColor" stroke-linecap="round"
          stroke-linejoin="round" />
      </svg>
    </button>
    <div class="model-body">
      <div class="title">
        <h4>Filter By</h4>
      </div>
      <div class="f-groups">
        <details class="f-group" open>
          <summary>Category <i class="fa-solid fa-chevron-down"></i></summary>
          <ul class="f-list">
            @foreach ($filterCategories as $item)
              <li><label><input type="checkbox" name="category" value="{{ $item->slug }}" {{ $item->id === $category->id ? 'checked' : '' }} /> {{ $item->name }}</label></li>
            @endforeach
          </ul>
        </details>

        <details class="f-group" open>
          <summary>Compatible Device <i class="fa-solid fa-chevron-down"></i></summary>
          <ul class="f-list">
            @foreach ($deviceBrands as $brand)
              <li><label><input type="checkbox" name="device" value="{{ $brand->slug }}" {{ in_array($brand->slug, (array) request('device')) ? 'checked' : '' }} /> {{ $brand->name }}</label></li>
            @endforeach
          </ul>
        </details>

        @foreach ($filterAttributes as $ca)
          <details class="f-group">
            <summary>{{ $ca->attribute->name }} <i class="fa-solid fa-chevron-down"></i></summary>
            <ul class="f-list">
              @foreach ($ca->attribute->values as $v)
                <li><label><input type="checkbox" name="attr[{{ $ca->attribute_id }}]" value="{{ $v->id }}" {{ in_array($v->id, $pickedAttr) ? 'checked' : '' }} /> {{ $v->value }}</label></li>
              @endforeach
            </ul>
          </details>
        @endforeach

        <details class="f-group">
          <summary>Price <i class="fa-solid fa-chevron-down"></i></summary>
          <ul class="f-list">
            @foreach (['0-299' => 'Under ₹299', '300-499' => '₹300 – ₹499', '500-999' => '₹500 – ₹999', '1000-1499' => '₹1,000 – ₹1,499', '1500+' => 'Above ₹1,499'] as $value => $label)
              <li><label><input type="checkbox" name="price" value="{{ $value }}" {{ in_array($value, $pickedPrice) ? 'checked' : '' }} /> {{ $label }}</label></li>
            @endforeach
          </ul>
        </details>

        <details class="f-group">
          <summary>Customer Rating <i class="fa-solid fa-chevron-down"></i></summary>
          <ul class="f-list">
            @foreach (['4.5', '4', '3.5'] as $value)
              <li><label><input type="checkbox" name="rating" value="{{ $value }}" {{ in_array($value, (array) request('rating')) ? 'checked' : '' }} /> {{ number_format($value, 1) }} <i
                    class="fa-solid fa-star"></i> &amp; above</label></li>
            @endforeach
          </ul>
        </details>

        @if ($offers->isNotEmpty())
          <details class="f-group">
            <summary>Offers <i class="fa-solid fa-chevron-down"></i></summary>
            <ul class="f-list">
              @foreach ($offers as $offer)
                <li><label><input type="checkbox" name="offer" value="{{ $offer->id }}" {{ in_array($offer->id, (array) request('offer')) ? 'checked' : '' }} /> {{ $offer->name }}</label></li>
              @endforeach
            </ul>
          </details>
        @endif
      </div>
      <div class="f-foot">
        <button type="button" class="btn btn-outline-black" id="clearFilter">Clear All</button>
        <button type="button" class="btn btn-black" id="applyFilter">Apply Filters</button>
      </div>
    </div>
  </div>

@endsection

@push('scripts')
  <script>
    $(window).on("load", function () {
      setInterval(function () {
        $("header").addClass("header-fixed");
      }, 100);
    });

    $(function () {
      const baseUrl = "{{ url('category/' . $category->slug) }}";

      // change some query values, go back to page 1
      function go(changes) {
        const params = new URLSearchParams(window.location.search);
        params.delete('page');
        Object.entries(changes).forEach(([key, value]) => {
          [...params.keys()].filter(k => k === key || k.startsWith(key + '[')).forEach(k => params.delete(k));
          if (value) params.append(key === 'price' ? 'price[]' : key, value);
        });
        window.location = baseUrl + '?' + params.toString() + '#products';
      }

      $('.pb-nav li').on('click', function () { go({ sub: $(this).data('sub') }); });
      $(document).on('change', '#pbSort1, input[name="pbSortM"]', function () { go({ sort: this.value }); });
      $('.pb-chips input').on('change', function () { go({ price: $(this).attr('data-price'), port: $(this).attr('data-port') }); });

      $('#clearFilter').on('click', function () { window.location = baseUrl; });

      $('#applyFilter').on('click', function () {
        const params = new URLSearchParams();
        const current = new URLSearchParams(window.location.search);
        const currentSlug = "{{ $category->slug }}";
        let slug = currentSlug;

        $('.filter-pop input:checked').each(function () {
          if (this.name === 'category') slug = this.value;
          else params.append(this.name + '[]', this.value);
        });

        if (current.get('sort')) params.set('sort', current.get('sort'));

        // keep sub category and Dual Port only within the same category
        if (slug === currentSlug) {
          if (current.get('sub')) params.set('sub', current.get('sub'));
          if (current.get('port') && !params.has('price[]')) params.set('port', current.get('port'));
        }

        window.location = "{{ url('category') }}/" + slug + '?' + params.toString() + '#products';
      });

      // only one category can be ticked
      $('.filter-pop input[name="category"]').on('change', function () {
        $('.filter-pop input[name="category"]').not(this).prop('checked', false);
      });

      $('#loadMore').on('click', function () {
        const btn = $(this).prop('disabled', true);
        $.get(btn.attr('data-next'), function (html) {
          const page = $('<div>').html($.parseHTML(html));
          $('.pb-grid').append(page.find('.pb-grid .prod_card'));
          $('#shown').text($('.pb-grid .prod_card').length);
          const total = {{ $products->total() }};
          $('.pb-bar i').css('width', ($('.pb-grid .prod_card').length / total * 100) + '%');
          const next = page.find('#loadMore').attr('data-next');
          next ? btn.attr('data-next', next).prop('disabled', false) : btn.remove();
        });
      });
    });
  </script>
@endpush