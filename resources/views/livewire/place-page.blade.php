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
    $shareTagline = $place->tagline ?: ($place->category?->name ?? 'خدمة');
    // What goes into WhatsApp: name, what it does, then where it is on its own
    // line, then the link last so the preview card renders under it.
    $shareText = $place->name.' — '.$shareTagline.' في دليل تيره';
    $shareWhere = trim((string) $place->address);
    if ($shareWhere !== '' && ! str_contains($shareWhere, 'تير')) {
        $shareWhere .= '، تيره';
    }
    if ($shareWhere !== '') {
        $shareText .= "\n📍 ".$shareWhere;
    }
    // A short code per page load: every share is a fresh URL for WhatsApp, so
    // the preview card is rebuilt instead of the cached one being reused.
    $shareUrl = route('place', $place->slug).'?s='.\Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(5));
    $waShare = 'https://wa.me/?text='.rawurlencode($shareText."\n".$shareUrl);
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
    {{-- A real link to a WhatsApp share URL, so sharing works even when the
         share script is missing, blocked or the browser has no share sheet.
         share.js upgrades it to the phone's native share sheet when there is one. --}}
    <a class="ba share" href="{{ $waShare }}" target="_blank" rel="noopener" data-share
       data-share-title="{{ $place->name }}"
       data-share-text="{{ $shareText }}"
       data-share-url="{{ $shareUrl }}"
       aria-label="شارك المكان على واتساب أو أي تطبيق تاني">
      <svg class="ic"><use href="#i-share"/></svg>شارك
    </a>
  </div>

  <div class="repbar">
    @if ($reportSent)
      <span class="repdone"><svg class="ic"><use href="#i-like"/></svg>شكرًا، وصلنا التبليغ وهنراجعه.</span>
    @else
      <button type="button" class="replink" wire:click="$set('showReport', true)">
        <svg class="ic"><use href="#i-bell"/></svg>الرقم غلط أو المكان اتقفل؟ قولنا
      </button>
    @endif
  </div>

  @if ($showReport && ! $reportSent)
    <div class="card">
      {{-- Hidden from people, filled by bots. --}}
      <div style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden" aria-hidden="true">
        <label for="hp-report">Website</label>
        <input id="hp-report" type="text" wire:model="website" tabindex="-1" autocomplete="off">
      </div>
      <h2><svg class="ic"><use href="#i-bell"/></svg>تبليغ عن المكان</h2>
      <div class="fbar" style="padding:6px 0 2px;flex-wrap:wrap">
        @foreach (\App\Models\PlaceReport::REASONS as $key => $label)
          <button type="button" class="fchip {{ $reportReason === $key ? 'on' : '' }}" wire:click="setReason('{{ $key }}')">{{ $label }}</button>
        @endforeach
      </div>
      @error('reportReason') <div class="err">{{ $message }}</div> @enderror

      <div class="field" style="margin-top:8px">
        <label for="repnote">تفاصيل (اختياري)</label>
        <textarea id="repnote" wire:model="reportNote" placeholder="مثال: الرقم بيسجل مقفول، أو المحل اتقفل خلاص"></textarea>
        @error('reportNote') <div class="err">{{ $message }}</div> @enderror
      </div>

      <div style="display:flex;gap:8px;flex-wrap:wrap">
        <button type="button" class="btn btn-primary" wire:click="submitReport"><svg class="ic" style="width:15px;height:15px"><use href="#i-bell"/></svg>ابعت التبليغ</button>
        <button type="button" class="btn" wire:click="$set('showReport', false)">إلغاء</button>
      </div>
    </div>
  @endif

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
