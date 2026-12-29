@php
  $hero = \App\Models\PageHero::forPage('products');
  [$first, $rest] = $hero->title_lines;
@endphp
<section class="listing-banner">
  <div class="container">
    <ul class="crumb">
      <li><a href="{{ route('home') }}">Home</a></li>
      <li><i class="fa-solid fa-chevron-right"></i></li>
      <li class="current">Shop All</li>
    </ul>
    <div class="banner-grid">
      <div class="banner-content">
        <span class="eyebrow">{{ $hero->eyebrow }}</span>
        <h1 class="banner-title">{{ $first }} <span>{{ $rest }}</span></h1>
        <p class="banner-desc">{{ $hero->description }}</p>
        <div class="banner-btns">
          @if ($hero->primary_btn_text)<a href="{{ $hero->primary_btn_link }}" class="btn btn-black">{{ $hero->primary_btn_text }}</a>@endif
          @if ($hero->secondary_btn_text)<a href="{{ $hero->secondary_btn_link }}" class="btn btn-outline-black">{{ $hero->secondary_btn_text }}</a>@endif
        </div>
        <ul class="banner-note">
          <li>Free Shipping above ₹499</li>
          <li>Secure Payments</li>
          <li>Easy Returns</li>
        </ul>
      </div>
      <div class="banner-visual">
        <span class="banner-panel"></span>
        <img src="{{ $hero->image_url }}" alt="{{ $first }}" />
        @if ($hero->tag)<div class="img-tag"><span class="tag-gem"></span><span class="tag-text"><b>Goolie</b><small>{{ $hero->tag }}</small></span></div>@endif
      </div>
    </div>
  </div>
</section>