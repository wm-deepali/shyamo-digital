@extends('layouts.app')
@section('title', ($category->meta_title ?: $category->name) . ' | Orizaa in Style')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/listing/listing.css') }}">
@endpush

@php
  $sortOptions = [
    'recommended' => 'Recommended',
    'newest' => 'New Arrivals',
    'sold' => 'Best Selling',
    'low' => 'Price: Low to High',
    'high' => 'Price: High to Low',
    'rating' => 'Customer Rating',
    'discount' => 'Biggest Discount'
  ];
@endphp

@section('content')

  <section class="product-banner">
    <div class="container">
      <ul class="crumb">
        <li><a href="{{ url('/') }}">Home</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li class="current">{{ $category->name }}</li>
      </ul>

      <div class="banner-grid">
        <div class="banner-content">
          <span class="eyebrow">{{ $activeSub->name ?? $category->name }}</span>
          <h1 class="banner-title">{{ $category->sub_title ?: $category->name }}</h1>
          <p class="banner-desc">
            Discover timeless Lucknowi Chikankari suits, where delicate hand
            embroidery meets contemporary elegance.
          </p>
          <div class="banner-btns">
            <a href="javascript:void(0)" class="btn btn-primary">Shop the Collection</a>
            <a href="{{ url('about') }}" class="btn btn-outline-black">Discover Our Craft</a>
          </div>
          <p class="banner-note">
            Refined silhouettes · Intricate embroidery · Timeless style
          </p>
        </div>

        <div class="banner-visual">
          <img src="{{ $category->image ? $category->image_url : asset('assets/images/new/comman-banner.png') }}"
            alt="{{ $category->name }}">
          <div class="img-tag">
            <span class="tag-gem"></span>
            <span class="tag-text">
              <b>Lucknowi Chikankari</b>
              <small>Delicate hand embroidery</small>
            </span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="product-secB">
    <div class="container">
      @if ($tabs->isNotEmpty())
        <ul class="tab-nav cat-tabs">
          <li class="{{ !$activeSub ? 'active' : '' }}">
            <a href="{{ route('category.show', $category->slug) }}">All {{ $category->name }}</a>
          </li>
          @foreach ($tabs as $tab)
            <li class="{{ $activeSub && $activeSub->id === $tab->id ? 'active' : '' }}">
              <a href="{{ route('category.show', [$category->slug, 'sub' => $tab->slug]) }}">{{ $tab->name }}</a>
            </li>
          @endforeach
        </ul>
      @endif

      <div class="tab-nav-content">
        <div class="tabs active">
          <div class="prod-head">
            <div class="heading">
              <span>The Orizaa Collection</span>
              <h3>Discover Your Kind of <span>Elegance</span></h3>
              <p>
                From delicate Chikankari to statement occasion wear, find
                the style that feels like you.
              </p>
            </div>
          </div>

          <form method="get" id="sortForm" class="prod-toolbar">
            @if (request('price'))
              <input type="hidden" name="price" value="{{ request('price') }}">
            @endif
            @if ($activeSub)
              <input type="hidden" name="sub" value="{{ $activeSub->slug }}">
            @endif
            @foreach ((array) request('occasion') as $id)
              <input type="hidden" name="occasion[]" value="{{ $id }}">
            @endforeach
            @foreach ((array) request('attr') as $aid => $values)
              @foreach ((array) $values as $v)
                <input type="hidden" name="attr[{{ $aid }}][]" value="{{ $v }}">
              @endforeach
            @endforeach

            <p class="prod-count"><b>{{ $products->total() }}</b> {{ Str::plural('Style', $products->total()) }}</p>

            <div class="prod-tools">
              <button type="button" class="tool-btn filter-btn" data-model=".filter-pop">
                <i class="fa-solid fa-sliders"></i> Filter
              </button>
              <button type="button" class="tool-btn sort-btn" data-model=".sort-pop">
                <i class="fa-solid fa-arrow-down-wide-short"></i> Sort
              </button>
              <div class="prod-sort">
                <label for="prodSort1">Sort By</label>
                <div class="sort-box">
                  <select id="prodSort1" name="sort" onchange="this.form.submit()">
                    @foreach (['recommended' => 'Recommended', 'newest' => 'New Arrivals', 'sold' => 'Best Selling', 'low' => 'Price: Low to High', 'high' => 'Price: High to Low', 'rating' => 'Customer Rating', 'discount' => 'Biggest Discount'] as $val => $label)
                      <option value="{{ $val }}" @selected($sort === $val)>{{ $label }}</option>
                    @endforeach
                  </select>
                  <i class="fa-solid fa-chevron-down"></i>
                </div>
              </div>
            </div>
          </form>

          @if ($products->isEmpty())
            <p class="prod-empty">No styles found here yet. Please check back soon.</p>
          @else
            <div class="prod-grid" id="prodGrid">
              @include('partials.product-grid', ['products' => $products])
            </div>

            @if ($products->hasMorePages())
              <div class="load-more">
                <button type="button" class="btn btn-outline-black" id="loadMore"
                  data-next="{{ $products->nextPageUrl() }}">Load More Styles</button>
                <p>Showing <span id="shownCount">{{ $products->count() }}</span> of {{ $products->total() }} styles</p>
              </div>
            @endif
          @endif
        </div>
      </div>
    </div>
  </section>

  @if ($recentlyViewed->isNotEmpty())
    <section class="product-secD">
      <div class="container">
        <div class="sec-head">
          <div class="heading">
            <span>Picked by You</span>
            <h3>Still on Your <span>Mind?</span></h3>
            <p>Revisit the styles that caught your eye and find your perfect match.</p>
          </div>
        </div>

        <div class="swiper-wrap">
          <div class="swiper fourSlider" data-mob="2" data-sm="2" data-lg="3" data-xl="4">
            <div class="swiper-wrapper">
              @foreach ($recentlyViewed as $p)
                <div class="swiper-slide">
                  @include('partials.product-card', ['c' => $p->toCard()])
                </div>
              @endforeach
            </div>
          </div>

          <div class="swiper-group">
            <button type="button" class="btn-prev" aria-label="Previous">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M15 5l-7 7 7 7" />
              </svg>
            </button>
            <button type="button" class="btn-next" aria-label="Next">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M9 5l7 7-7 7" />
              </svg>
            </button>
          </div>
        </div>
      </div>
    </section>
  @endif

  <section class="product-secC texture">
    <div class="container">
      <div class="art-grid">
        <div class="art-visual">
          <figure class="art-photo">
            <img src="{{ asset('assets/images/new/offer.png') }}" alt="The Art of Chikankari" loading="lazy" />
            <figcaption class="art-cap">The Orizaa Edit</figcaption>
          </figure>
        </div>

        <div class="art-content">
          <div class="heading">
            <span>A Signature of Lucknow</span>
            <h3>The Art of Chikankari</h3>
          </div>
          <p>
            A Chikankari suit is more than a silhouette. It is
            craftsmanship, softness and tradition, stitched by hand and
            carried from one celebration to another.
          </p>
          <p>
            Explore timeless Lucknowi pieces thoughtfully selected for
            modern wardrobes and unforgettable occasions.
          </p>
          <div class="btn-group">
            <a href="javascript:void(0)" class="btn btn-primary">Explore the Collection</a>
            <a href="{{ url('about') }}" class="btn btn-outline-black">Our Story</a>
          </div>
          <ul>
            <li>Delicate Embroidery</li>
            <li>Premium Fabrics</li>
            <li>Made to Be Cherished</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  @if ($related->isNotEmpty())
    <section class="product-secE">
      <div class="container">
        <div class="sec-head">
          <div class="heading">
            <span>Curated for You</span>
            <h3>You May <span>Also Like</span></h3>
            <p>Discover more pieces selected to complement your style.</p>
          </div>
        </div>

        <div class="swiper-wrap">
          <div class="swiper fourSlider" data-mob="2" data-sm="2" data-lg="3" data-xl="4">
            <div class="swiper-wrapper">
              @foreach ($related as $p)
                <div class="swiper-slide">
                  @include('partials.product-card', ['c' => $p->toCard()])
                </div>
              @endforeach
            </div>
          </div>

          <div class="swiper-group">
            <button type="button" class="btn-prev" aria-label="Previous">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M15 5l-7 7 7 7" />
              </svg>
            </button>
            <button type="button" class="btn-next" aria-label="Next">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M9 5l7 7-7 7" />
              </svg>
            </button>
          </div>
        </div>
      </div>
    </section>
  @endif

  <section class="home-secM texture">
    <div class="container">
      <div class="news-box">
        <div class="news-img">
          <img src="{{ asset('assets/images/new/newslater.png') }}" alt="" loading="lazy" onerror="this.remove()" />
        </div>

        <div class="news-content">
          <div class="heading">
            <span class="news-eyebrow">Newsletter</span>
            <h3>A Little Elegance in Your Inbox</h3>
            <p>
              Be the first to discover new collections, exclusive offers and
              the latest from Orizaa.
            </p>
          </div>

          <form class="form" action="#" method="post">
            @csrf
            <div class="news-row">
              <div class="form-group">
                <input type="email" id="newsEmail" name="email" placeholder=" " required />
                <label for="newsEmail">Enter your email address</label>
              </div>
              <button type="submit" class="news-btn">
                Join the Orizaa List
              </button>
            </div>
          </form>

          <ul class="news-perks">
            <li>New arrivals first</li>
            <li>Members-only offers</li>
            <li>Styling inspiration</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- ===================== FILTER POP ===================== -->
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

      <form method="get" action="{{ route('category.show', $category->slug) }}">
        @if ($activeSub) <input type="hidden" name="sub" value="{{ $activeSub->slug }}"> @endif
        <input type="hidden" name="sort" value="{{ $sort }}">

        <div class="f-groups">

          @if ($occasions->isNotEmpty())
            <details class="f-group" open>
              <summary>Occasion <i class="fa-solid fa-chevron-down"></i></summary>
              <ul class="f-list">
                @foreach ($occasions as $o)
                  <li><label><input type="checkbox" name="occasion[]" value="{{ $o->id }}" @checked(in_array($o->id, (array) request('occasion')))> {{ $o->title }}</label></li>
                @endforeach
              </ul>
            </details>
          @endif

          @foreach ($attributes as $attribute)
            <details class="f-group">
              <summary>{{ $attribute->name }} <i class="fa-solid fa-chevron-down"></i></summary>
              <ul class="f-list">
                @foreach ($attribute->values as $value)
                  <li><label><input type="checkbox" name="attr[{{ $attribute->id }}][]" value="{{ $value->id }}"
                        @checked(in_array($value->id, (array) request("attr.$attribute->id")))>
                      {{ $value->value ?? $value->name }}</label></li>
                @endforeach
              </ul>
            </details>
          @endforeach

          <details class="f-group">
            <summary>Price <i class="fa-solid fa-chevron-down"></i></summary>
            <ul class="f-list">
              @foreach (['0-5000' => 'Under ₹5,000', '5000-10000' => '₹5,000 – ₹10,000', '10000-15000' => '₹10,000 – ₹15,000', '15000-25000' => '₹15,000 – ₹25,000', '25000-' => 'Above ₹25,000'] as $val => $label)
                <li><label><input type="radio" name="price" value="{{ $val }}" @checked(request('price') === $val)>
                    {{ $label }}</label></li>
              @endforeach
            </ul>
          </details>
        </div>

        <div class="f-foot">
          <a href="{{ route('category.show', array_filter(['slug' => $category->slug, 'sub' => $activeSub?->slug])) }}"
            class="btn btn-outline-primary">Clear All</a>
          <button type="submit" class="btn btn-primary">Apply Filters</button>
        </div>

      </form>

    </div>
  </div>

  <!-- ===================== SORT POP ===================== -->
  <div class="model sort-pop">
    <button type="button" class="close" aria-label="Close sort">
      <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0.5 0.5L25.5 25.5M0.5 25.5L25.5 0.5" stroke="currentColor" stroke-linecap="round"
          stroke-linejoin="round" />
      </svg>
    </button>
    <div class="model-body">
      <div class="title">
        <h4>Sort By</h4>
      </div>
      <ul class="sort-list">
        @foreach ($sortOptions as $val => $label)
          <li><label><input type="radio" name="SortBy" value="{{ $val }}" @checked($sort === $val)> {{ $label }}</label></li>
        @endforeach
      </ul>
    </div>
  </div>

@endsection

@push('scripts')
  <script>
    $(function () {
      $('#loadMore').on('click', function () {
        var $btn = $(this), url = $btn.data('next');
        if (!url) return;
        $btn.prop('disabled', true);
        $.ajax({ url: url, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
          .done(function (res) {
            $('#prodGrid').append(res.html);
            $('#shownCount').text($('#prodGrid .prod_cart').length);
            if (res.next) { $btn.data('next', res.next).prop('disabled', false); }
            else { $btn.closest('.load-more').find('button').remove(); }
          })
          .fail(function () { $btn.prop('disabled', false); });
      });

      $(document).on('change', 'input[name="SortBy"]', function () {
        $('#prodSort1').val(this.value);
        $('#sortForm').trigger('submit');
      });

    });
  </script>
@endpush