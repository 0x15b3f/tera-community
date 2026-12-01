<div>
  <x-partials.ihead title="تفاصيل المكان" icon="share" />

  <div class="cover"><div class="ci {{ $place->theme }}"><svg class="ic"><use href="#{{ $place->icon }}"/></svg></div></div>

  <div class="pd-head">
    <h2>{{ $place->name }}</h2>
    <div class="row">
      <span>{{ $place->tagline }}</span>·
      <span class="rate"><svg class="ic f"><use href="#i-star"/></svg>{{ ar_num(number_format((float) $place->rating, 1, '.', '')) }} ({{ ar_num($place->reviews_count) }} تقييم)</span>·
      <span class="status {{ $status['open'] ? 'open' : 'closed' }}">{{ $status['open'] ? 'مفتوح الآن' : 'مغلق الآن' }}</span>
    </div>
    @if ($place->address)
      <div class="row">
        <svg class="ic" style="width:14px;height:14px;color:var(--green)"><use href="#i-pin"/></svg>{{ $place->address }}
        @if ($distance !== null)<span class="dist">{{ distance_label($distance) }}</span>@endif
      </div>
    @endif
  </div>

  @php
    $waPhone = $place->whatsapp ?: $place->phone;
    $waText = 'السلام عليكم، جاي من دليل تيره بخصوص '.$place->name;
    $shareText = $place->name.' — '.($place->tagline ?: ($place->category?->name ?? 'خدمة')).' في دليل تيره';
  @endphp

  <div class="big-actions">
    @if (filled($place->phone))
      <a class="ba call" href="{{ tel_link($place->phone) }}"><svg class="ic"><use href="#i-phone"/></svg>اتصال</a>
    @endif
    @if (filled($waPhone))
      <a class="ba wapp" href="{{ wa_link($waPhone, $waText) }}" target="_blank" rel="noopener"><svg class="ic"><use href="#i-wa"/></svg>واتساب</a>
    @endif
    @if(filled($place->lat) && filled($place->lng))
    <a class="ba dir" href="{{ maps_link($place->lat, $place->lng, $place->name) }}" target="_blank" rel="noopener"><svg class="ic"><use href="#i-nav"/></svg>اتجاهات</a>
    @endif
    <button type="button" class="ba share" data-share
            data-share-title="{{ $place->name }}"
            data-share-text="{{ $shareText }}"
            data-share-url="{{ route('place', $place->slug) }}"
            aria-label="شارك المكان على واتساب أو أي تطبيق تاني">
      <svg class="ic"><use href="#i-share"/></svg>شارك
    </button>
  </div>

  <div class="card">
    <h2><svg class="ic"><use href="#i-clock"/></svg>مواعيد العمل</h2>
    <table class="sched">
      @foreach ($place->hours as $hour)
        <tr class="{{ (int) now()->dayOfWeek === $hour->day_of_week ? 'today' : '' }}">
          <td>{{ day_name($hour->day_of_week) }}</td>
          @if ($hour->is_closed)
            <td class="closed">مغلق</td>
          @else
            <td>{{ ar_num($hour->opens_at) }} — {{ ar_num($hour->closes_at) }}</td>
          @endif
        </tr>
      @endforeach
    </table>
  </div>

  @if ($place->tags->isNotEmpty())
    <div class="card">
      <h2><svg class="ic"><use href="#i-info"/></svg>الخدمات</h2>
      <div class="tags">
        @foreach ($place->tags as $tag)
          <span class="tag">{{ $tag->name }}</span>
        @endforeach
      </div>
    </div>
  @endif

  @if ($place->photos->isNotEmpty())
    <div class="card">
      <h2><svg class="ic"><use href="#i-img"/></svg>صور المكان</h2>
      <div class="phots">
        @foreach ($place->photos as $photo)
          <div class="phot"><img src="{{ $photo->url() }}" alt="{{ $photo->caption ?? $place->name }}"></div>
        @endforeach
      </div>
    </div>
  @endif

  @if ($place->description)
    <div class="card">
      <h2><svg class="ic"><use href="#i-info"/></svg>عن المكان</h2>
      <p class="body">{{ $place->description }}</p>
    </div>
  @endif

  @if ($place->offers->where('is_active', true)->isNotEmpty())
    <div class="sec" style="padding-top:12px">
      <div class="sec-head"><h2><svg class="ic"><use href="#i-tag"/></svg>عروض المكان</h2></div>
      @foreach ($place->offers->where('is_active', true) as $offer)
        <x-partials.offer-card :offer="$offer" :full="true" />
      @endforeach
    </div>
  @endif

  @if ($related->isNotEmpty())
    <div class="sec">
      <div class="sec-head"><h2><svg class="ic"><use href="#i-grid"/></svg>أماكن قريبة من نفس النوع</h2></div>
      @foreach ($related as $item)
        <x-partials.place-card :place="$item" :actions="false" />
      @endforeach
    </div>
  @endif
</div>
