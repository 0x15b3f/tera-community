<div>
  <x-partials.ihead title="عن {{ setting('site.name', 'تيره') }}" />

  <div class="about-hero">
    <h1>قرية {{ setting('site.name', 'تيره') }}</h1>
    <p>{{ setting('about.intro') }}</p>
  </div>

  @if ($stats->isNotEmpty())
    <div class="sec">
      <div class="stats">
        @foreach ($stats as $stat)
          <div class="stat"><b>{{ $stat->value }}</b><span>{{ $stat->label }}</span></div>
        @endforeach
      </div>
    </div>
  @endif

  @if ($timeline->isNotEmpty())
    <div class="card">
      <h2><svg class="ic"><use href="#i-landmark"/></svg>تاريخ القرية</h2>
      <div class="timeline">
        @foreach ($timeline as $item)
          <div class="tl-item"><b>{{ $item->title }}</b><p>{{ $item->body }}</p></div>
        @endforeach
      </div>
    </div>
  @endif

  @if ($achievements->isNotEmpty())
    <div class="sec">
      <div class="sec-head"><h2><svg class="ic"><use href="#i-star"/></svg>إنجازات القرية</h2></div>
      @foreach ($achievements as $item)
        <div class="achv">
          <div class="ai {{ $item->theme }}"><svg class="ic"><use href="#{{ $item->icon }}"/></svg></div>
          <div><h3>{{ $item->title }}</h3><p>{{ $item->body }}</p></div>
        </div>
      @endforeach
    </div>
  @endif

  <a class="vbanner" href="{{ route('martyrs') }}" wire:navigate style="display:flex">
    <div class="vi"><svg class="ic" style="color:var(--amber)"><use href="#i-heart"/></svg></div>
    <div><h3>صفحة شهداء {{ setting('site.name', 'تيره') }}</h3><p>وفاءً لمن ضحّوا بأرواحهم — افتخر بأسمائهم وتاريخهم</p></div>
  </a>

  <div class="card" style="text-align:center;padding:18px">
    <p class="body" style="margin-bottom:12px">عندك معلومة أو صورة قديمة عن تاريخ القرية؟ ابعتهالنا وهنضيفها باسمك.</p>
    <a class="abtn solid" style="padding:10px 22px;font-size:12.5px" href="{{ route('contact', ['type' => 'info']) }}" wire:navigate><svg class="ic"><use href="#i-plus"/></svg>شارك بمعلومة</a>
  </div>
</div>
