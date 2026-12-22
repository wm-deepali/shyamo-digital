{{-- Admin CKEditor HTML -> safe subset (no attributes, no links/scripts). Usage: @include('partials.rich-text', ['html' => $product->description]) --}}
@php
  $clean = strip_tags((string) ($html ?? ''), '<p><br><ul><ol><li><strong><b><em><i><h3><h4>');
  $clean = preg_replace('/<(\w+)(\s[^>]*)?>/', '<$1>', $clean);
@endphp
{!! $clean !!}