{{-- Textarea / CKEditor content -> one bullet per line (single line = plain paragraph). Usage: @include('partials.info-lines', ['text' => $product->care_instructions]) --}}
@php
  $raw = preg_replace('#<\s*(br\s*/?|/p|/li|/div|/h[1-6])\s*>#i', "\n", (string) ($text ?? ''));
  $plain = str_replace("\xC2\xA0", ' ', html_entity_decode(strip_tags($raw), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
  $items = collect(preg_split('/\r\n|\r|\n/', $plain))
    ->map(fn($l) => trim(preg_replace('/^\s*([-*•–]|\d+[.)])\s+/u', '', $l)))
    ->filter()
    ->values();
@endphp
@if ($items->count() > 1)
  <ul class="info-points">
    @foreach ($items as $item)
      <li>{{ $item }}</li>
    @endforeach
  </ul>
@elseif ($items->count() === 1)
  <p>{{ $items->first() }}</p>
@endif