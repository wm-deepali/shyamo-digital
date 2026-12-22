@extends('layouts.app')
@section('title', 'All product listing | Orizaa in Style')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/product-listing/product-listing.css') }}">
@endpush

@section('content')

  <section class="listing-banner">
    <div class="container">
      <ul class="crumb">
        <li><a href="index.html">Home</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li><a href="javascript:void(0)">All Collections</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li class="current">All Products</li>
      </ul>

      <div class="banner-grid">
        <div class="banner-content">
          <span class="eyebrow">All Collections</span>
          <h1 class="banner-title">
            A Curated World<br />of Indian Elegance
          </h1>
          <p class="banner-desc">
            Discover Lucknowi Chikankari suits, statement lehengas and
            celebration-ready ensembles, thoughtfully curated for every
            occasion.
          </p>
          <div class="banner-btns">
            <a href="#listingMain" class="btn btn-primary">Shop the Collection</a>
            <a href="chikankari.html" class="btn btn-outline-black">Explore Chikankari</a>
          </div>
          <p class="banner-note">
            Refined silhouettes · Intricate embroidery · Timeless style
          </p>
        </div>

        <div class="banner-visual">
          <img src="{{ asset('assets/images/new/comman-banner.png') }}" alt="Orizaa Chikankari collection" />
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

  <section class="listing-main" id="listingMain">
    <div class="container">
      <input type="checkbox" id="filterToggle" class="filter-toggle" hidden />

      <div class="listing-toolbar">
        <p class="listing-count">
          Showing <b>{{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}</b> of
          <b>{{ $products->total() }}</b> products
        </p>
        <div class="listing-tools">
          <label for="filterToggle" class="tool-btn"><i class="fa-solid fa-sliders"></i> Filter</label>
          <div class="view-switch" aria-label="Grid view">
            <button type="button" class="view-btn" data-cols="3" aria-label="3 columns">
              <i class="fa-solid fa-table-cells-large"></i>
            </button>
            <button type="button" class="view-btn active" data-cols="4" aria-label="4 columns">
              <i class="fa-solid fa-table-cells"></i>
            </button>
          </div>
          <div class="listing-sort">
            <label for="listingSort">Sort By</label>
            <div class="sort-box">
              <select id="listingSort" name="sort" form="filterPanel" onchange="this.form.submit()">
                @foreach (['recommended' => 'Recommended', 'newest' => 'Newest Arrivals', 'sold' => 'Best Selling', 'rating' => 'Customer Rating', 'discount' => 'Biggest Discount', 'low' => 'Price: Low to High', 'high' => 'Price: High to Low'] as $val => $label)
                  <option value="{{ $val }}" @selected($sort === $val)>{{ $label }}</option>
                @endforeach
              </select>
              <i class="fa-solid fa-chevron-down"></i>
            </div>
          </div>
        </div>
      </div>

      <div class="listing-layout">
        <label for="filterToggle" class="filter-overlay" aria-hidden="true"></label>

        @include('partials.listing-filter')

        <div class="listing-content">

          <div class="listing-grid" id="listingGrid">
            @include('partials.product-grid')
          </div>
          @include('partials.listing-pagination')

        </div>
      </div>
    </div>
  </section>

  @if ($recentlyViewed->isNotEmpty())
    <section class="listing-recent">
      <div class="container">
        <div class="sec-head">
          <div class="heading">
            <span>Picked by You</span>
            <h3>Still on Your <span>Mind?</span></h3>
            <p>
              Revisit the Chikankari sets that caught your eye and find your
              perfect match.
            </p>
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

  <section class="listing-journal texture">
    <div class="container">
      <div class="journal-grid">
        <div class="journal-visual">
          <figure class="journal-photo">
            <img src="{{ asset('assets/images/new/offer.png') }}" alt="The art of dressing for every occasion"
              loading="lazy" />
            <figcaption class="journal-cap">The Orizaa Edit</figcaption>
          </figure>
        </div>

        <div class="journal-content">
          <div class="heading">
            <span>The Orizaa Journal</span>
            <h3>The Art of Dressing for Every Occasion</h3>
          </div>
          <p>
            From heirloom-inspired Chikankari to contemporary festive
            silhouettes, discover styles that celebrate Indian craftsmanship
            with a modern point of view.
          </p>
          <div class="btn-group">
            <a href="javascript:void(0)" class="btn btn-primary">Explore the Collection
              <i class="fa-solid fa-arrow-right-long"></i></a>
            <a href="our-story.html" class="btn btn-outline-black">Our Story</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  @if ($related->isNotEmpty())
    <section class="listing-like">
      <div class="container">
        <div class="sec-head">
          <div class="heading">
            <span>Curated for You</span>
            <h3>You May <span>Also Love</span></h3>
            <p>
              Discover more Chikankari pieces selected to complement your
              style.
            </p>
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

@endsection

@push('scripts')
  <script>
    (function () {
      var range = document.querySelector(".price-range");
      if (range) {
        var form = range.closest("form");
        var minR = range.querySelector(".range-min");
        var maxR = range.querySelector(".range-max");
        var fill = range.querySelector(".range-fill");
        var minI = form.querySelector(".in-min");
        var maxI = form.querySelector(".in-max");
        var MIN = parseInt(range.dataset.min, 10);
        var MAX = parseInt(range.dataset.max, 10);
        var GAP = 500;

        function paint() {
          var a = parseInt(minR.value, 10);
          var b = parseInt(maxR.value, 10);
          fill.style.left = ((a - MIN) / (MAX - MIN)) * 100 + "%";
          fill.style.right = 100 - ((b - MIN) / (MAX - MIN)) * 100 + "%";
          minR.style.zIndex = a > MAX - (MAX - MIN) * 0.1 ? 3 : 2;
          maxR.style.zIndex = 2;
        }

        function fromRange(e) {
          var a = parseInt(minR.value, 10);
          var b = parseInt(maxR.value, 10);
          if (b - a < GAP) {
            if (e.target === minR) {
              a = b - GAP;
              minR.value = a;
            } else {
              b = a + GAP;
              maxR.value = b;
            }
          }
          minI.value = a;
          maxI.value = b;
          paint();
        }

        function fromInput() {
          var a = parseInt(minI.value, 10);
          var b = parseInt(maxI.value, 10);
          if (isNaN(a)) a = MIN;
          if (isNaN(b)) b = MAX;
          a = Math.max(MIN, Math.min(a, MAX - GAP));
          b = Math.min(MAX, Math.max(b, a + GAP));
          minI.value = a;
          maxI.value = b;
          minR.value = a;
          maxR.value = b;
          paint();
        }

        minR.addEventListener("input", fromRange);
        maxR.addEventListener("input", fromRange);
        minI.addEventListener("change", fromInput);
        maxI.addEventListener("change", fromInput);
        form.addEventListener("reset", function () {
          setTimeout(function () {
            minR.value = MIN;
            maxR.value = MAX;
            minI.value = MIN;
            maxI.value = MAX;
            paint();
          }, 0);
        });
        paint();
      }

      var grid = document.getElementById("listingGrid");
      var btns = document.querySelectorAll(".view-switch .view-btn");
      if (grid && btns.length) {
        btns.forEach(function (btn) {
          btn.addEventListener("click", function () {
            btns.forEach(function (b) {
              b.classList.remove("active");
            });
            btn.classList.add("active");
            grid.classList.toggle("is-3", btn.dataset.cols === "3");
          });
        });
      }

      document.querySelectorAll('#filterPanel [type="reset"]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
          e.preventDefault();
          window.location = "{{ route('products') }}";
        });
      });

      var filterForm = document.getElementById("filterPanel");
      var filterFoot = filterForm && filterForm.querySelector(".f-foot");

      if (filterForm) {
        filterForm.addEventListener("change", function () {
          // Apply button visible (mobile): wait for the click
          if (filterFoot && filterFoot.offsetParent !== null) return;

          filterForm.requestSubmit();
        });
      }

    })();
  </script>
@endpush