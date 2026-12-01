@props(['place', 'actions' => true, 'compact' => false])
@php
    $status = $place->statusLabel();
@endphp
<div class="place" @if($compact) style="border:none;padding:8px 2px;margin:0" @endif>
  <div class="thumb {{ $place->theme }}" @if($compact) style="width:48px;height:48px;border-radius:13px" @endif>
    <svg class="ic" @if($compact) style="width:22px;height:22px" @endif><use href="#{{ $place->icon }}"/></svg>
  </div>
  <div class="info">
    <h3 @if($compact) style="font-size:13.5px" @endif>
      <a href="{{ route('place', $place->slug) }}" wire:navigate style="color:inherit;text-decoration:none">{{ $place->name }}</a>
      @unless($compact)
        <span class="status {{ $status['open'] ? 'open' : 'closed' }}">{{ $status['label'] }}</span>
      @endunless
    </h3>
    <div class="sub">
      {{ $place->tagline }}
      @if($place->rating > 0) · <span class="rate"><svg class="ic f"><use href="#i-star"/></svg>{{ ar_num(number_format((float) $place->rating, 1, '.', '')) }}</span>@endif
      @if(! $compact && isset($place->distance) && $place->distance !== null) · <span class="dist"><svg class="ic"><use href="#i-pin"/></svg>{{ distance_label($place->distance) }}</span>@endif
    </div>
    @if($compact)
      <div class="sub">
        @if(isset($place->distance) && $place->distance !== null)<span class="dist"><svg class="ic"><use href="#i-pin"/></svg>{{ distance_label($place->distance) }}</span>@endif
        <span class="status {{ $status['open'] ? 'open' : 'closed' }}">{{ $status['open'] ? 'مفتوح' : 'مغلق' }}</span>
      </div>
    @endif
    @if($actions && ! $compact)
      <div class="pactions">
        @if (filled($place->phone))
          <a class="abtn solid" href="{{ tel_link($place->phone) }}"><svg class="ic"><use href="#i-phone"/></svg>اتصال</a>
        @endif
        @if (filled($place->whatsapp ?: $place->phone))
          <a class="abtn wa" href="{{ wa_link($place->whatsapp ?: $place->phone) }}" target="_blank" rel="noopener"><svg class="ic"><use href="#i-wa"/></svg>واتساب</a>
        @endif
        @if(filled($place->lat) && filled($place->lng))
        <a class="abtn" href="{{ maps_link($place->lat, $place->lng, $place->name) }}" target="_blank" rel="noopener"><svg class="ic"><use href="#i-nav"/></svg>اتجاهات</a>
        @endif
      </div>
    @endif
  </div>
  @if($compact && filled($place->phone))
    <a class="abtn solid" style="align-self:center" href="{{ tel_link($place->phone) }}"><svg class="ic"><use href="#i-phone"/></svg></a>
  @endif
</div>
