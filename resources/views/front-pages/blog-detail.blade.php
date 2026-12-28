@extends('layouts.app')
@section('title', $blog->meta_title ?: $blog->title)

@push('styles')
    @if ($blog->meta_description)
        <meta name="description" content="{{ $blog->meta_description }}">
    @endif
    <link rel="stylesheet" href="{{ asset('assets/sass/blog-detail/blog-detail.css') }}">
@endpush

@section('content')
  @php
    // heading ko do lines mein baantne ke liye
    $words = explode(' ', $blog->title);
    $half = (int) ceil(count($words) / 2);
    $author = $blog->author ?: 'Goolie Team';
    $shareUrl = urlencode(url()->current());
    $shareText = urlencode($blog->title);
  @endphp

  <section class="comman-banner">
    <div class="container">
      <ul class="crumb">
        <li><a href="{{ route('home') }}">Home</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li><a href="{{ route('blogs') }}">Blog</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li class="current">{{ \Illuminate\Support\Str::limit($blog->title, 40) }}</li>
      </ul>

      <div class="banner-grid">
        <div class="banner-content">
          <p class="eyebrow">{{ $blog->category }}</p>
          <h1>
            {{ implode(' ', array_slice($words, 0, $half)) }} <br />
            <span>{{ implode(' ', array_slice($words, $half)) }}</span>
          </h1>
          <p class="banner-text">{{ $blog->short_description }}</p>
          <div class="banner-btns">
            <a href="{{ route('blogs') }}" class="btn btn-outline-black">
              <i class="fa-solid fa-arrow-left-long" aria-hidden="true"></i> Back to Blog
            </a>
          </div>
        </div>

        <div class="banner-visual">
          <span class="banner-panel"></span>
          <img src="{{ asset('assets/images/home/banner-hero.png') }}" alt="{{ $blog->title }}" />
          <span class="banner-tag"><i class="fa-regular fa-clock"></i>{{ $blog->read_time }} min read</span>
        </div>
      </div>
    </div>
  </section>

  <section class="detail-secA">
    <div class="container">
      <div class="detail-layout">
        <article class="detail-article">
          <ul class="detail-meta">
            @if ($blog->category)
              <li class="dm-cat">{{ $blog->category }}</li>
            @endif
            <li>
              <i class="fa-regular fa-calendar" aria-hidden="true"></i>
              <time datetime="{{ $blog->display_date?->format('Y-m-d') }}">{{ $blog->display_date?->format('d M Y') }}</time>
            </li>
            <li><i class="fa-regular fa-clock" aria-hidden="true"></i> {{ $blog->read_time }} min read</li>
            <li><i class="fa-regular fa-user" aria-hidden="true"></i> {{ $author }}</li>
          </ul>

          <figure class="detail-cover">
            <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" />
            <span class="dc-chip"><i class="fa-solid fa-bolt"></i>Goolie Guide</span>
          </figure>

          <div class="blog-content">
            {!! $blog->body_html !!}
          </div>

          <div class="detail-foot">
            <ul class="detail-tags" aria-label="Tags">
              @foreach ($blog->tags_list as $tag)
                <li><a href="{{ route('blogs', ['tag' => $tag]) }}#blog-latest">{{ $tag }}</a></li>
              @endforeach
            </ul>

            <div class="detail-share">
              <span>Share:</span>
              <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener"
                aria-label="Share on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
              <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareText }}" target="_blank"
                rel="noopener" aria-label="Share on X"><i class="fa-brands fa-x-twitter"></i></a>
              <a href="https://wa.me/?text={{ $shareText }}%20{{ $shareUrl }}" target="_blank" rel="noopener"
                aria-label="Share on WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
              <button type="button" class="copyLink" aria-label="Copy link"><i class="fa-solid fa-link"></i></button>
            </div>
          </div>
        </article>

        <aside class="detail-side">
          <div class="side-card side-author">
            <span class="sa-avatar"><i class="fa-regular fa-user" aria-hidden="true"></i></span>
            <small>Written by</small>
            <h4>{{ $author }}</h4>
            <p>Simple buying guides and everyday tips to help you choose the right mobile accessories.</p>
          </div>

          @if ($recent->isNotEmpty())
            <div class="side-card">
              <h4>Recent Stories</h4>
              <ul class="side-recent">
                @foreach ($recent as $item)
                  <li>
                    <a href="{{ route('blog.detail', $item->slug) }}" class="sr-img"><img src="{{ $item->image_url }}"
                        alt="{{ $item->title }}" loading="lazy" /></a>
                    <div>
                      <a href="{{ route('blog.detail', $item->slug) }}">{{ $item->title }}</a>
                      <small>{{ $item->display_date?->format('d M Y') }}</small>
                    </div>
                  </li>
                @endforeach
              </ul>
            </div>
          @endif

          <div class="side-card side-shop">
            <small>Ready to Shop?</small>
            <h4>Power Up Your Day</h4>
            <p>Explore fast chargers, cables and power banks picked for everyday use.</p>
            <a href="{{ route('products') }}" class="btn btn-white">Shop Chargers</a>
          </div>
        </aside>
      </div>
    </div>
  </section>

  @if ($related->isNotEmpty())
    <section class="detail-secB">
      <div class="container">
        <div class="heading">
          <span>Keep Reading</span>
          <h3>Related <span>Stories</span></h3>
          <p>More from the journal, picked for you.</p>
        </div>

        <div class="swiper-wrap">
          <div class="swiper commanSlider" data-mob="1.2" data-sm="2.2" data-lg="3" data-xl="3">
            <div class="swiper-wrapper">
              @foreach ($related as $item)
                <div class="swiper-slide">
                  <article class="blog-card">
                    <a href="{{ route('blog.detail', $item->slug) }}" class="bc-img">
                      <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy" />
                      <span class="bc-cat">{{ $item->category }}</span>
                      <span class="bc-time"><i class="fa-regular fa-clock" aria-hidden="true"></i>{{ $item->read_time }} min read</span>
                    </a>
                    <div class="bc-body">
                      <h4><a href="{{ route('blog.detail', $item->slug) }}">{{ $item->title }}</a></h4>
                      <p>{{ $item->short_description }}</p>
                      <div class="bc-foot">
                        <span class="bc-date"><i class="fa-regular fa-calendar" aria-hidden="true"></i><time
                            datetime="{{ $item->display_date?->format('Y-m-d') }}">{{ $item->display_date?->format('d M Y') }}</time></span>
                        <a href="{{ route('blog.detail', $item->slug) }}" class="bc-go" aria-label="Read story"><i class="fa-solid fa-arrow-right"></i></a>
                      </div>
                    </div>
                  </article>
                </div>
              @endforeach
            </div>
          </div>

          <div class="swiper-group">
            <button type="button" class="btn-prev" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
            <button type="button" class="btn-next" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
          </div>
        </div>

        <div class="rs-foot">
          <a href="{{ route('blogs') }}" class="btn btn-outline-black">View All Stories</a>
        </div>
      </div>
    </section>
  @endif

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
            <i class="fa-solid fa-headset" aria-hidden="true"></i> Contact Our Team
          </a>
          <a href="{{ route('products') }}" class="btn btn-outline-white">
            <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i> Explore Collection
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