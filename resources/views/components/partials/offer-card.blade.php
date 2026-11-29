@props(['offer', 'full' => false])
@php
    $theme = $offer->theme === 'alt' ? 'alt' : ($offer->theme === 'alt2' ? 'alt2' : '');
    $link = $offer->place ? route('place', $offer->place->slug) : route('offers');
    $cta = $offer->place && $offer->place->phone ? tel_link($offer->place->phone) : $link;
@endphp
<div class="offer {{ $theme }}" @if($full) style="min-width:0;width:100%;margin-bottom:11px" @endif>
  @if($offer->badge)
    <span class="badge"><svg class="ic" style="width:11px;height:11px"><use href="#i-tag"/></svg>{{ $offer->badge }}</span>
  @endif
  <h3>{{ $offer->title }}</h3>
  <p>{{ $offer->description }}</p>
  <div class="meta">
    <span><svg class="ic"><use href="#i-clock"/></svg>{{ $offer->endsLabel() }}</span>
    <a class="cta" href="{{ $cta }}" style="color:inherit;text-decoration:none">{{ $offer->cta_label }}</a>
  </div>
</div>
