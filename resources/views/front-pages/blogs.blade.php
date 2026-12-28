@extends('layouts.app')
@section('title', 'Blog listing | Mobile Accessories & Mobile Covers')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/blogs/blogs.css') }}">
@endpush

@section('content')

  <section class="comman-banner">
    <div class="container">
      <ul class="crumb">
        <li><a href="{{ route('home') }}">Home</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li class="current">Blog</li>
      </ul>

      <div class="banner-grid">
        <div class="banner-content">
          <p class="eyebrow">The Goolie Journal</p>

          <h1>
            Smart Reads for <br />
            <span>Smarter Everyday Tech.</span>
          </h1>

          <p class="banner-text">
            Buying guides, care tips and style ideas for chargers, earbuds,
            cables, power banks and phone covers, written to help you choose
            with confidence.
          </p>

          <div class="banner-btns">
            <a href="#blog-latest" class="btn btn-black">Read Latest Stories</a>
            <a href="{{ route('products') }}" class="btn btn-outline-black">Shop Accessories</a>
          </div>
        </div>

        <div class="banner-visual">
          <span class="banner-panel"></span>
          <img src="{{ asset('assets/images/home/banner-hero.png') }}" alt="Goolie chargers, earbuds and mobile covers" />
          <span class="banner-tag"><i class="fa-solid fa-bolt"></i>Fresh Reads Weekly</span>
        </div>
      </div>
    </div>
  </section>

  <section class="blog-secA">
    <div class="container">
      <div class="heading">
        <span>The Journal</span>
        <h3>Guides Worth <br /><span>Plugging Into</span></h3>
        <p>Browse by topic or start with our featured read of the month.</p>
      </div>

      <ul class="blog-cats">
        <li><a href="{{ route('blogs') }}" @class(['active' => !$active])>All Stories</a></li>
        @foreach ($categories as $cat)
          <li><a href="{{ route('blogs', ['category' => $cat]) }}" @class(['active' => $active === $cat])>{{ $cat }}</a></li>
        @endforeach
      </ul>

      @if ($featured)
        <article class="feat-card">
          <a href="{{ route('blog.detail', $featured->slug) }}" class="feat-pic" aria-label="Read featured story">
            <span class="feat-arch">
              <img src="{{ $featured->image_url }}" alt="{{ $featured->title }}" loading="lazy" />
            </span>
            <span class="feat-chip"><i class="fa-solid fa-bolt"></i>Featured Read</span>
          </a>

          <div class="feat-body">
            <span class="feat-cat">{{ $featured->category }}</span>
            <h4 class="feat-title"><a href="{{ route('blog.detail', $featured->slug) }}">{{ $featured->title }}</a></h4>
            <p class="feat-text">{{ $featured->short_description }}</p>

            <ul class="feat-meta">
              <li><i class="fa-regular fa-calendar" aria-hidden="true"></i>
                <time
                  datetime="{{ $featured->display_date?->format('Y-m-d') }}">{{ $featured->display_date?->format('d M Y') }}</time>
              </li>
              <li><i class="fa-regular fa-clock" aria-hidden="true"></i> {{ $featured->read_time }} min read</li>
              <li><i class="fa-regular fa-user" aria-hidden="true"></i> {{ $featured->author ?: 'Goolie Team' }}</li>
            </ul>

            <a href="{{ route('blog.detail', $featured->slug) }}" class="btn btn-black">
              Read Full Story <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
            </a>
          </div>
        </article>
      @endif
    </div>
  </section>

  <section class="blog-secB" id="blog-latest">
    <div class="container">
      <div class="heading">
        <span>Latest Stories</span>
        <h3>Fresh From <span>the Journal</span></h3>
        <p>Simple guides and everyday tips, one story at a time.</p>
      </div>

      <div class="blog-grid">
        @forelse ($blogs as $blog)
          <article class="blog-card">
            <a href="{{ route('blog.detail', $blog->slug) }}" class="bc-img">
              <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" loading="lazy" />
              <span class="bc-cat">{{ $blog->category }}</span>
              <span class="bc-time"><i class="fa-regular fa-clock" aria-hidden="true"></i>{{ $blog->read_time }} min
                read</span>
            </a>
            <div class="bc-body">
              <h4><a href="{{ route('blog.detail', $blog->slug) }}">{{ $blog->title }}</a></h4>
              <p>{{ $blog->short_description }}</p>
              <div class="bc-foot">
                <span class="bc-date"><i class="fa-regular fa-calendar" aria-hidden="true"></i><time
                    datetime="{{ $blog->display_date?->format('Y-m-d') }}">{{ $blog->display_date?->format('d M Y') }}</time></span>
                <a href="{{ route('blog.detail', $blog->slug) }}" class="bc-go" aria-label="Read story"><i
                    class="fa-solid fa-arrow-right"></i></a>
              </div>
            </div>
          </article>
        @empty
          <p>No stories found.</p>
        @endforelse
      </div>

      @if ($blogs->hasPages())
        <ul class="blog-pager">
          @unless ($blogs->onFirstPage())
            <li><a href="{{ $blogs->previousPageUrl() }}" aria-label="Previous page"><i
                  class="fa-solid fa-arrow-left-long"></i></a></li>
          @endunless
          @foreach ($blogs->getUrlRange(1, $blogs->lastPage()) as $no => $url)
            <li><a href="{{ $url }}" @class(['active' => $no === $blogs->currentPage()])>{{ $no }}</a></li>
          @endforeach
          @if ($blogs->hasMorePages())
            <li><a href="{{ $blogs->nextPageUrl() }}" aria-label="Next page"><i class="fa-solid fa-arrow-right-long"></i></a>
            </li>
          @endif
        </ul>
      @endif
    </div>
  </section>

  <section class="comman-cta">
    <div class="container">
      <div class="cta-box">
        <div class="heading">
          <span>Still Need Help?</span>
          <h3>We Would Love to <br /><span>Hear from You</span></h3>
          <p>Our support team is here to help with your questions.</p>
        </div>

        <div class="cta-btns">
          <a href="{{ route('contact') }}#contact-form" class="btn btn-white">
            <i class="fa-solid fa-headset" aria-hidden="true"></i>
            Contact Our Team
          </a>
          <a href="{{ route('products') }}" class="btn btn-outline-white">
            <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
            Explore Collection
          </a>
        </div>

        <ul class="cta-points">
          <li>Product &amp; compatibility help</li>
          <li>Order &amp; delivery support</li>
          <li>Returns &amp; replacements</li>
        </ul>
      </div>
    </div>
  </section>

@endsection

@push('scripts')

  <script>
    $(window).on("load", function () {
      setInterval(function () {
        $("header").addClass("header-fixed");
      }, 100);
    });
  </script>

@endpush