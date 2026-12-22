@if ($products->hasPages())
  @php
    $current = $products->currentPage();
    $last = $products->lastPage();
    $pages = collect([1, $current - 1, $current, $current + 1, $last])
      ->filter(fn ($p) => $p >= 1 && $p <= $last)->unique()->sort()->values();
    $prev = 0;
  @endphp
  <nav class="listing-pagination" aria-label="Product pages">
    <a href="{{ $products->previousPageUrl() ?? 'javascript:void(0)' }}" class="pg-nav {{ $products->onFirstPage() ? 'is-disabled' : '' }}"><i class="fa-solid fa-arrow-left-long"></i> Previous</a>
    <ul>
      @foreach ($pages as $page)
        @if ($page - $prev > 1) <li class="dots">…</li> @endif
        <li><a href="{{ $products->url($page) }}" @if ($page === $current) class="active" aria-current="page" @endif>{{ str_pad($page, 2, '0', STR_PAD_LEFT) }}</a></li>
        @php $prev = $page; @endphp
      @endforeach
    </ul>
    <a href="{{ $products->nextPageUrl() ?? 'javascript:void(0)' }}" class="pg-nav {{ $products->hasMorePages() ? '' : 'is-disabled' }}">Next <i class="fa-solid fa-arrow-right-long"></i></a>
  </nav>
@endif