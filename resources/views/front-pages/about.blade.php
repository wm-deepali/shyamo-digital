@extends('layouts.app')
@section('title', 'About Us | Mobile Accessories & Mobile Covers')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/about/about.css') }}">
@endpush

@section('content')

  @include('partials.page-hero', ['page' => 'about', 'crumb' => 'About Us'])

  @if ($s = $about->get('story'))
    <section class="about-secA" id="about-story">
      <div class="container">
        <div class="os-grid">
          <div class="os-pic">
            <div class="os-arch"><img src="{{ $s->image_url }}" alt="{{ $s->title }}" loading="lazy" /></div>
            <span class="os-chip"><i class="fa-solid fa-bolt"></i>Made for Everyday</span>
            @if ($logos = $about->get('company')?->rows)
              <div class="os-card">
                <small>A brand by</small>
                <div class="os-logos">
                  @foreach ($logos as $r)
                    @if (!$loop->first)<span class="os-x">×</span>@endif
                    <img src="{{ $r['image_url'] }}" alt="{{ $r['title'] }}" loading="lazy" />
                  @endforeach
                </div>
              </div>
            @endif
          </div>
          <div class="os-right">
            <div class="heading">
              <span>{{ $s->eyebrow }}</span>
              <h3>{{ $s->title }} <span>{{ $s->highlight }}</span></h3>
            </div>
            <p class="os-lead">{{ $s->paragraphs[0] ?? '' }}</p>
            <div class="os-text">
              @foreach (array_slice($s->paragraphs, 1) as $p)
              <p>{{ $p }}</p>@endforeach
            </div>
            <ul class="os-pillars">
              @foreach ($s->rows as $r)
                <li>
                  <span class="os-ico"><i class="fa-solid {{ $r['icon'] }}"></i></span>
                  <h4>{{ $r['title'] }}</h4>
                  <p>{{ $r['text'] }}</p>
                </li>
              @endforeach
            </ul>
            <div class="os-foot">@if ($s->button_1_text)<a href="{{ $s->button_1_url }}"
            class="btn btn-black">{{ $s->button_1_text }}</a>@endif</div>
          </div>
        </div>
      </div>
    </section>
  @endif

  @if ($s = $about->get('company'))
    <section class="about-secB">
      <div class="container">
        <div class="co-grid">
          <div class="co-left">
            <div class="heading">
              <span>{{ $s->eyebrow }}</span>
              <h3>{{ $s->title }} <span>{{ $s->highlight }}</span></h3>
              @if ($s->description)
              <p>{{ $s->description }}</p>@endif
            </div>
            <ul class="co-list">
              @foreach ($s->rows as $r)
                <li><em>0{{ $loop->iteration }}</em>
                  <div>
                    <h4>{{ $r['title'] }}</h4>
                    <p>{{ $r['label'] }}</p>
                  </div>
                </li>
              @endforeach
            </ul>
            <div class="co-foot">
              <p class="co-note">Two identities, <span>one brand relationship.</span></p>
              @if ($s->button_1_text)<a href="{{ $s->button_1_url }}"
              class="btn btn-black">{{ $s->button_1_text }}</a>@endif
            </div>
          </div>
          <div class="co-visual">
            @foreach ($s->rows as $r)
              @if (!$loop->first)<span class="co-node" aria-hidden="true"><i class="fa-solid fa-link"></i></span>@endif
              <div class="co-arch {{ $loop->first ? 'co-goolie' : 'co-shyamo' }}">
                <span class="co-num">0{{ $loop->iteration }}</span>
                <span class="co-logo"><img src="{{ $r['image_url'] }}" alt="{{ $r['title'] }}" loading="lazy" /></span>
                <span class="co-role">{{ $r['label'] }}</span>
                <h4>{{ $r['title'] }}</h4>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </section>
  @endif

  @if ($s = $about->get('purpose'))
    <section class="about-secC">
      <div class="container">
        <div class="heading">
          <span>{{ $s->eyebrow }}</span>
          <h3>{{ $s->title }} <span>{{ $s->highlight }}</span></h3>
          @if ($s->description)
          <p>{{ $s->description }}</p>@endif
        </div>
        <div class="swiper-wrap">
          <div class="swiper commanSlider" data-mob="1.3" data-sm="2.3" data-lg="3.3" data-xl="4">
            <div class="swiper-wrapper">
              @foreach ($s->rows as $r)
                <div class="swiper-slide">
                  <article class="pp-card">
                    <span class="pp-ico"><i class="fa-solid {{ $r['icon'] }}"></i></span>
                    <h4>{{ $r['title'] }}</h4>
                    <p>{{ $r['text'] }}</p>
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
      </div>
    </section>
  @endif

  @if ($s = $about->get('offer'))
    <section class="about-secD">
      <div class="container">
        <div class="wo-grid">
          <div class="wo-pic"><img src="{{ $s->image_url }}" alt="{{ $s->title }}" loading="lazy" /></div>
          <div class="wo-content">
            <div class="heading">
              <span>{{ $s->eyebrow }}</span>
              <h3>{{ $s->title }} <span>{{ $s->highlight }}</span></h3>
              @if ($s->description)
              <p>{{ $s->description }}</p>@endif
            </div>
            <div class="swiper-wrap">
              <div class="swiper commanSlider" data-mob="2.2" data-sm="3.2" data-lg="3.3" data-xl="4">
                <div class="swiper-wrapper">
                  @foreach ($s->rows as $r)
                    <div class="swiper-slide">
                      <div class="wo-item"><span class="wo-ico"><i class="fa-solid {{ $r['icon'] }}"></i></span>
                        <h5>{{ $r['title'] }}</h5>
                      </div>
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
            <div class="wo-cta">@if ($s->button_1_text)<a href="{{ $s->button_1_url }}"
            class="btn btn-black">{{ $s->button_1_text }}</a>@endif @if ($s->button_2_text)<a
                href="{{ $s->button_2_url }}" class="btn btn-outline-black">{{ $s->button_2_text }}</a>@endif</div>
          </div>
        </div>
      </div>
    </section>
  @endif

  @php $tabs = collect(['vision' => $about->get('vision'), 'mission' => $about->get('mission')])->filter(); @endphp
  @if ($tabs->isNotEmpty())
    <section class="about-secH">
      <div class="vm-wrap">
        <ul class="tab-nav vm-nav">
          @foreach ($tabs as $key => $s)
            <li data-tab="{{ $key }}" class="{{ $loop->first ? 'active' : '' }}">Our {{ ucfirst($key) }}</li>
          @endforeach
        </ul>
        <div class="tab-nav-content">
          @foreach ($tabs as $key => $s)
            <div class="tabs {{ $loop->first ? 'active' : '' }}" data-tab="{{ $key }}">
              <div class="vm-banner">
                <img class="vm-img" src="{{ $s->image_url }}" alt="{{ $s->title }}" loading="lazy" />
                <div class="container">
                  <div class="vm-content">
                    <span class="vm-label">{{ $s->eyebrow }}</span>
                    <h3>{{ $s->title }}</h3>
                    <p>{{ $s->description }}</p>
                    @if ($s->button_1_text)<a href="{{ $s->button_1_url }}"
                    class="btn btn-white">{{ $s->button_1_text }}</a>@endif
                  </div>
                  <ul class="vm-points">
                    @foreach ($s->rows as $r)
                      <li><i class="fa-solid {{ $r['icon'] }}"></i>
                        <h4>{{ $r['title'] }}</h4>
                        <p>{{ $r['text'] }}</p>
                      </li>
                    @endforeach
                  </ul>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  @if ($s = $about->get('approach'))
    <section class="about-secE">
      <div class="container">
        <div class="heading">
          <span>{{ $s->eyebrow }}</span>
          <h3>{{ $s->title }} <span>{{ $s->highlight }}</span></h3>
          @if ($s->description)
          <p>{{ $s->description }}</p>@endif
        </div>
        <div class="swiper-wrap">
          <div class="swiper commanSlider" data-mob="1.2" data-sm="2.2" data-lg="3.2" data-xl="4">
            <div class="swiper-wrapper">
              @foreach ($s->rows as $r)
                <div class="swiper-slide">
                  <article class="ap-card">
                    <div class="ap-top">
                      <span class="ap-ico"><i class="fa-solid {{ $r['icon'] }}"></i></span>
                      <em class="ap-num">0{{ $loop->iteration }}</em>
                    </div>
                    <div class="ap-info">
                      <h4>{{ $r['title'] }}</h4>
                      <p>{{ $r['text'] }}</p>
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
      </div>
    </section>
  @endif

  @if ($s = $about->get('difference'))
    <section class="about-secF">
      <div class="container">
        <div class="wc-grid">
          <div class="wc-pic">
            <img src="{{ $s->image_url }}" alt="{{ $s->title }}" loading="lazy" />
            <span class="wc-logo"><img src="{{ asset('assets/images/logo2.png') }}" alt="Goolie" loading="lazy" /></span>
            <span class="wc-chip"><i class="fa-solid fa-bolt"></i>The Goolie Difference</span>
          </div>
          <div class="wc-right">
            <div class="heading">
              <span>{{ $s->eyebrow }}</span>
              <h3>{{ $s->title }} <span>{{ $s->highlight }}</span></h3>
              @if ($s->description)
              <p>{{ $s->description }}</p>@endif
            </div>
            <ul class="wc-list">
              @foreach ($s->rows as $r)
                <li class="wc-item">
                  <span class="wc-ico"><i class="fa-solid {{ $r['icon'] }}"></i></span>
                  <div class="wc-text">
                    <h4>{{ $r['title'] }}</h4>
                    <p>{{ $r['text'] }}</p>
                  </div>
                  <em>0{{ $loop->iteration }}</em>
                </li>
              @endforeach
            </ul>
          </div>
        </div>
      </div>
    </section>
  @endif

  @if ($s = $about->get('steps'))
    <section class="about-secG">
      <div class="container">
        <div class="heading">
          <span>{{ $s->eyebrow }}</span>
          <h3>{{ $s->title }} <span>{{ $s->highlight }}</span></h3>
          @if ($s->description)
          <p>{{ $s->description }}</p>@endif
        </div>
        <ul class="hw-list">
          @foreach ($s->rows as $r)
            <li class="hw-step">
              <span class="hw-ico"><i class="fa-solid {{ $r['icon'] }}"></i></span>
              <small>{{ $r['label'] }}</small>
              <h4>{{ $r['title'] }}</h4>
              <p>{{ $r['text'] }}</p>
            </li>
          @endforeach
        </ul>
      </div>
    </section>
  @endif

  @if ($s = $about->get('founder'))
    <section class="about-secI">
      <div class="container">
        <div class="fd-grid">
          <div class="fd-content">
            <div class="heading">
              <span>{{ $s->eyebrow }}</span>
              <h3>{{ $s->title }} <span>{{ $s->highlight }}</span></h3>
              @if ($s->description)
              <p>{{ $s->description }}</p>@endif
            </div>
            <blockquote class="fd-quote"><i class="fa-solid fa-quote-left"></i>
              <p>{{ $s->body }}</p>
            </blockquote>
            <ul class="fd-values">
              @foreach ($s->rows as $r)
              <li><i class="fa-solid {{ $r['icon'] }}"></i>{{ $r['title'] }}</li>@endforeach
            </ul>
            <div class="fd-foot">
              <div class="fd-sign"><strong>{{ $s->button_1_text }}</strong><small>Founder, {{ $s->button_2_text }}</small>
              </div>
              <a href="{{ route('products') }}" class="btn btn-black">Explore Goolie</a>
            </div>
          </div>
          <div class="fd-pic">
            <div class="fd-arch"><img src="{{ $s->image_url }}" alt="{{ $s->button_1_text }}" loading="lazy" /></div>
            <div class="fd-card">
              <small>Founder</small><strong>{{ $s->button_1_text }}</strong><span>{{ $s->button_2_text }}</span></div>
          </div>
        </div>
      </div>
    </section>
  @endif

  @if ($s = $about->get('cta'))
    <section class="comman-cta">
      <div class="container">
        <div class="cta-box">
          <div class="heading">
            <span>{{ $s->eyebrow }}</span>
            <h3>{{ $s->title }} <br /><span>{{ $s->highlight }}</span></h3>
            <p>{{ $s->description }}</p>
          </div>
          <div class="cta-btns">@if ($s->button_1_text)<a href="{{ $s->button_1_url }}"
          class="btn btn-white">{{ $s->button_1_text }}</a>@endif @if ($s->button_2_text)<a
              href="{{ $s->button_2_url }}" class="btn btn-outline-white">{{ $s->button_2_text }}</a>@endif</div>
          <ul class="cta-points">
            <li>Product &amp; compatibility help</li>
            <li>Order &amp; delivery support</li>
            <li>Returns &amp; replacements</li>
          </ul>
        </div>
      </div>
    </section>
  @endif

@endsection

@push('scripts')
  <script>
    $(window).on("load", function () {
      setInterval(function () { $("header").addClass("header-fixed"); }, 100);
    });
  </script>
@endpush