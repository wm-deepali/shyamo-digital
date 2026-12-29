@php
  $hero = \App\Models\PageHero::forPage($page);
  [$first, $rest] = $hero->title_lines;
  $badge = $hero->tag ?: ($badge ?? null);
@endphp
<section class="{{ $class ?? 'comman-banner' }}">
  <div class="container">
    <ul class="crumb">
      <li><a href="{{ route('home') }}">Home</a></li>
      <li><i class="fa-solid fa-chevron-right"></i></li>
      <li class="current">{{ $crumb }}</li>
    </ul>
    <div class="banner-grid">
      <div class="banner-content">
        <p class="eyebrow">{{ $hero->eyebrow }}</p>
        <h1>{{ $first }} @if ($rest)<br /><span>{{ $rest }}</span>@endif</h1>
        <p class="banner-text">{{ $hero->description }}</p>
        <div class="banner-btns">
          @if ($hero->primary_btn_text)<a href="{{ $hero->primary_btn_link }}" class="btn btn-black">{{ $hero->primary_btn_text }}</a>@endif
          @if ($hero->secondary_btn_text)<a href="{{ $hero->secondary_btn_link }}" class="btn btn-outline-black">{{ $hero->secondary_btn_text }}</a>@endif
        </div>
        @if (!empty($points))
          <ul class="banner-points">
            @foreach ($points as $point)<li>{{ $point }}</li>@endforeach
          </ul>
        @endif
      </div>
      <div class="banner-visual">
        <span class="banner-panel"></span>
        <img src="{{ $hero->image_url }}" alt="{{ $first }}" />
        @if ($badge)<span class="banner-tag"><i class="fa-solid {{ $icon ?? 'fa-bolt' }}"></i>{{ $badge }}</span>@endif
      </div>
    </div>
  </div>
</section>