@php $tag = $tag ?? 'h3'; $highlight = $highlight ?? $h['highlight']; @endphp
<div class="heading">
  @if ($h['label'])<span>{{ $h['label'] }}</span>@endif
  <{{ $tag }}>{{ $h['title'] }} @if (!empty($break))<br />@endif @if ($highlight)<span>{{ $highlight }}</span>@endif</{{ $tag }}>
  @if ($h['text'])<p>{{ $h['text'] }}</p>@endif
</div>