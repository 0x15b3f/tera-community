<div>
  <x-partials.ihead title="بحث في {{ setting('site.name', 'تيره') }}" icon="search" />

  <form class="fbar" action="{{ route('search') }}" method="GET" style="padding-bottom:10px">
    <input class="fchip" style="flex:1;min-width:0;text-align:right" type="search" name="q" value="{{ $q }}" placeholder="اكتب اسم مكان أو خدمة…" aria-label="بحث">
    <button class="fchip on" type="submit">ابحث</button>
  </form>

  @if (trim($q) !== '' && count($topics))
    <div class="fbar" style="padding-top:0;align-items:center">
      <span class="sub" style="font-size:11.5px;white-space:nowrap">بحثنا كمان عن</span>
      @foreach ($topics as $topic)
        <span class="fchip">{{ $topic }}</span>
      @endforeach
    </div>
  @endif

  @if (trim($q) === '')
    <x-partials.empty-state text="اكتب اسم مطعم أو دكتور أو مدرس وهتلاقيه هنا." />
  @else
    <div class="sec" style="padding-top:6px">
      <div class="sec-head"><h2><svg class="ic"><use href="#i-pin"/></svg>أماكن وخدمات ({{ ar_num($places->count()) }})</h2></div>
      @forelse ($places as $place)
        <x-partials.place-card :place="$place" />
      @empty
        <p class="sub" style="padding:4px 0 10px">مفيش أماكن بالاسم ده. لو المكان بتاعك مش موجود، <a href="{{ route('add-place') }}" wire:navigate style="color:var(--gt);font-weight:800">ضيفه من هنا</a>.</p>
      @endforelse
    </div>

    @if ($teachers->isNotEmpty())
      <div class="sec">
        <div class="sec-head"><h2><svg class="ic"><use href="#i-cap"/></svg>مدرسين وسناتر ({{ ar_num($teachers->count()) }})</h2></div>
        @foreach ($teachers as $teacher)
          <div class="place">
            <div class="thumb {{ $teacher->theme }}"><svg class="ic"><use href="#{{ $teacher->icon }}"/></svg></div>
            <div class="info">
              <h3><a href="{{ route('teacher', $teacher->slug) }}" wire:navigate style="color:inherit">{{ $teacher->name }}</a> <span class="ttype {{ $teacher->typeClass() }}">{{ $teacher->typeLabel() }}</span></h3>
              <div class="sub">{{ $teacher->subject }} · {{ $teacher->stages }}</div>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  @endif
</div>
