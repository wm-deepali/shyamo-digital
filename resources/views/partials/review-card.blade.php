{{-- Expects $review (ProductReview with customer + images loaded) and $gallery (unique lightbox group name) --}}
@php
  $name = trim($review->customer->name ?? '') ?: 'Customer';
  $initials = Str::upper(collect(preg_split('/\s+/', $name))->map(fn($w) => Str::substr($w, 0, 1))->take(2)->join(''));
@endphp
<div class="rev-card">
  <div class="rev-top"><span class="rev-avatar">{{ $initials }}</span>
    <div>
      <h5>{{ $name }}</h5>
      @if ($review->verified_purchase)
        <span class="rev-verified"><i class="fa-solid fa-circle-check"></i> Verified Purchase</span>
      @endif
    </div>
  </div>
  <div class="rev-stars">
    @for ($i = 1; $i <= 5; $i++)
      <i class="fa-{{ $i <= $review->rating ? 'solid' : 'regular' }} fa-star"></i>
    @endfor
  </div>
  @if ($review->title)
    <h6>{{ $review->title }}</h6>
  @endif
  <p>{{ $review->review }}</p>
  @if ($review->images->isNotEmpty())
    <div class="rev-photos">
      @foreach ($review->images as $img)
        @php $url = asset('storage/' . ($img->image ?? $img->path)); @endphp
        <a href="{{ $url }}" class="glightbox" data-gallery="{{ $gallery }}"><img src="{{ $url }}" alt="Review photo"
            loading="lazy" /></a>
      @endforeach
    </div>
  @endif
  <div class="rev-foot"><span class="rev-date">{{ $review->created_at?->format('F Y') }}</span></div>
</div>