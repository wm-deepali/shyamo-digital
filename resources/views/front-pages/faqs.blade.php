@extends('layouts.app')
@section('title', 'Faqs | Mobile Accessories & Mobile Covers')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/faqs/faqs.css') }}">
@endpush

@section('content')
  @php
    $icons = ['fa-mobile-screen-button', 'fa-credit-card', 'fa-truck-fast', 'fa-rotate-left', 'fa-headset'];
  @endphp

  <section class="comman-banner">
    <div class="container">
      <ul class="crumb">
        <li><a href="{{ route('home') }}">Home</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li class="current">FAQs</li>
      </ul>

      <div class="banner-grid">
        <div class="banner-content">
          <p class="eyebrow">Help &amp; Information</p>
          <h1>Frequently Asked <br /><span>Questions</span></h1>
          <p class="banner-text">
            Quick answers about mobile accessories, compatibility, orders,
            delivery and returns, all in one place.
          </p>
          <div class="banner-btns">
            <a href="{{ route('contact') }}#contact-form" class="btn btn-black">Contact Our Team</a>
            <a href="{{ route('products') }}" class="btn btn-outline-black">Explore Collection</a>
          </div>
        </div>

        <div class="banner-visual">
          <span class="banner-panel"></span>
          <img src="{{ asset('assets/images/home/banner-hero.png') }}" alt="Goolie mobile accessories and covers" />
          <span class="banner-tag"><i class="fa-solid fa-headset"></i>Here to Help</span>
        </div>
      </div>
    </div>
  </section>

  <section class="faq-secA">
    <div class="container">
      <div class="heading">
        <span>Need Some Help?</span>
        <h3>Everything You Need <br /><span>to Know</span></h3>
        <p>Choose a topic and find a quick answer before you shop, order or write to us.</p>
      </div>

      @if ($categories->isEmpty())
        <p style="text-align:center">No FAQs available right now.</p>
      @else
        <div class="faq-grid">
          <ul class="tab-nav">
            @foreach ($categories as $category)
              <li @class(['active' => $loop->first]) data-tab="{{ $loop->iteration }}">
                <span class="tab-ico"><i class="fa-solid {{ $icons[$loop->index % count($icons)] }}"></i></span>
                <span class="tab-txt">{{ $category->name }}</span>
              </li>
            @endforeach
          </ul>

          <div class="tab-nav-content">
            @foreach ($categories as $category)
              <div @class(['tabs', 'active' => $loop->first]) data-tab="{{ $loop->iteration }}">
                <div class="accordion-wrapper fq-list">
                  @foreach ($faqs[$category->id] as $faq)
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
            @endforeach
          </div>
        </div>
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