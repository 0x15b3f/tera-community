<div>
  <x-partials.ihead title="صفحة المدرس" icon="share" />

  <div class="cover"><div class="ci {{ $teacher->theme }}"><svg class="ic"><use href="#{{ $teacher->icon }}"/></svg></div></div>

  <div class="pd-head">
    <h2>{{ $teacher->name }} <span class="ttype {{ $teacher->typeClass() }}">{{ $teacher->typeLabel() }}</span></h2>
    <div class="row">
      <span>{{ $teacher->subject }} · {{ $teacher->stages }}</span>·
      <span class="rate"><svg class="ic f"><use href="#i-star"/></svg>{{ ar_num(number_format((float) $teacher->rating, 1, '.', '')) }} ({{ ar_num($teacher->reviews_count) }} تقييم)</span>·
      <span class="status {{ $teacher->accepting ? 'open' : 'closed' }}">{{ $teacher->accepting ? 'يستقبل طلاب جدد' : 'مفيش أماكن دلوقتي' }}</span>
    </div>
    @if ($teacher->address)
      <div class="row">
        <svg class="ic" style="width:14px;height:14px;color:var(--green)"><use href="#i-pin"/></svg>{{ $teacher->address }}
        @if ($distance !== null)<span class="dist">{{ distance_label($distance) }}</span>@endif
      </div>
    @endif
  </div>

  <div class="big-actions">
    <a class="ba call" href="{{ tel_link($teacher->phone) }}"><svg class="ic"><use href="#i-phone"/></svg>اتصال</a>
    <a class="ba wapp" href="{{ wa_link($teacher->whatsapp ?? $teacher->phone) }}" target="_blank" rel="noopener"><svg class="ic"><use href="#i-wa"/></svg>واتساب</a>
    @if(filled($teacher->lat) && filled($teacher->lng))
    <a class="ba dir" href="{{ maps_link($teacher->lat, $teacher->lng, $teacher->name) }}" target="_blank" rel="noopener"><svg class="ic"><use href="#i-nav"/></svg>اتجاهات</a>
    @endif
  </div>

  @if ($teacher->tags->isNotEmpty())
    <div class="card">
      <h2><svg class="ic"><use href="#i-book"/></svg>المواد والمراحل</h2>
      <div class="tags">
        @foreach ($teacher->tags as $tag)
          <span class="tag">{{ $tag->name }}</span>
        @endforeach
      </div>
    </div>
  @endif

  @if ($teacher->slots->isNotEmpty())
    <div class="card">
      <h2><svg class="ic"><use href="#i-clock"/></svg>جدول المجموعات</h2>
      <table class="sched">
        @foreach ($teacher->slots as $slot)
          <tr class="{{ (int) now()->dayOfWeek === $slot->day_of_week ? 'today' : '' }}">
            <td>{{ day_name($slot->day_of_week) }}</td>
            <td>{{ $slot->time_label }}</td>
          </tr>
        @endforeach
      </table>
    </div>
  @endif

  @if ($teacher->price_note)
    <div class="card">
      <h2><svg class="ic"><use href="#i-tag"/></svg>الأسعار</h2>
      <div class="tags"><span class="tag">{{ $teacher->price_note }}</span></div>
    </div>
  @endif

  @if ($teacher->bio)
    <div class="card">
      <h2><svg class="ic"><use href="#i-info"/></svg>عن المدرس</h2>
      <p class="body">{{ $teacher->bio }}</p>
    </div>
  @endif
</div>
