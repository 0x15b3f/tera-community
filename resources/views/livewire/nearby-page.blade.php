<div x-data="{
        locate() {
            if (! navigator.geolocation) { alert('جهازك مش بيدعم تحديد الموقع.'); return; }
            navigator.geolocation.getCurrentPosition(
                pos => $wire.useLocation(pos.coords.latitude, pos.coords.longitude),
                () => alert('مقدرناش نجيب موقعك. اتأكد إنك سامح للموقع بالوصول.'),
                { enableHighAccuracy: true, timeout: 8000 }
            );
        }
     }">
  <x-partials.ihead title="حواليك في {{ setting('site.name', 'تيره') }}" icon="search" />

  <div class="mapwrap">
    <svg class="roads" viewBox="0 0 362 430" preserveAspectRatio="none">
      <rect width="362" height="430" fill="#E9F0E6"/>
      <path d="M0 110 H362" stroke="#fff" stroke-width="14"/>
      <path d="M0 250 H362" stroke="#fff" stroke-width="18"/>
      <path d="M0 360 H362" stroke="#fff" stroke-width="10"/>
      <path d="M90 0 V430" stroke="#fff" stroke-width="12"/>
      <path d="M220 0 V430" stroke="#fff" stroke-width="16"/>
      <path d="M310 0 V430" stroke="#fff" stroke-width="9"/>
      <path d="M0 110 H362 M0 250 H362 M0 360 H362 M90 0 V430 M220 0 V430 M310 0 V430" stroke="#D8E2D2" stroke-width="1.5" fill="none"/>
      <rect x="104" y="126" width="100" height="106" fill="#DFEAD8" rx="6"/>
      <rect x="236" y="266" width="60" height="80" fill="#DFEAD8" rx="6"/>
      <rect x="12" y="266" width="62" height="76" fill="#E3EDDB" rx="6"/>
    </svg>

    <div class="me" style="top:47%;right:39%"></div>

    @foreach ($top as $i => $place)
      @continue(blank($place->lat) || blank($place->lng))
      @php
        $dx = $place->lng ? ($place->lng - $centerLng) : 0;
        $dy = $place->lat ? ($place->lat - $centerLat) : 0;
        $right = min(88, max(8, 50 + ($dx / 0.024) * 50));
        $topPct = min(86, max(12, 50 - ($dy / 0.028) * 50));
        $colors = ['#2C6BA8', '#D64545', '#17835B', '#8A6238'];
      @endphp
      <div class="pinm" style="top:{{ round($topPct) }}%;right:{{ round($right) }}%">
        <div class="pb" style="background:{{ $colors[$i % 4] }}"><svg class="ic"><use href="#{{ $place->icon }}"/></svg></div>
      </div>
    @endforeach

    <button class="locate-btn" style="border:none" x-on:click="locate()" wire:loading.attr="disabled">
      <svg class="ic"><use href="#i-target"/></svg>{{ $located ? 'حدّث موقعي' : 'استخدم موقعي الحالي' }}
    </button>
  </div>

  <div class="sheet">
    <div class="grab"></div>
    <h2>{{ $located ? 'الأقرب لموقعك دلوقتي' : 'الأقرب لوسط القرية' }}</h2>

    <div class="fbar" style="padding:0 0 8px">
      <button class="fchip {{ $onlyOpen ? 'on' : '' }}" wire:click="$toggle('onlyOpen')">مفتوح دلوقتي بس</button>
      @if ($located)
        <button class="fchip" wire:click="resetLocation">رجّع لوسط القرية</button>
      @endif
    </div>

    @forelse ($top as $place)
      <x-partials.place-card :place="$place" :compact="true" />
    @empty
      <p class="sub">مفيش أماكن مطابقة دلوقتي.</p>
    @endforelse

    <a class="abtn solid" style="display:flex;justify-content:center;margin:12px 0 4px" href="{{ route('more') }}" wire:navigate>شوف كل التصنيفات</a>
  </div>

</div>
