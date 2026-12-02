{{-- qr-template: {"label":"احتفالي","order":6,"variant":"bold","pattern":"dots","bg":"#FFF6E4","ink":"#5A3E12","muted":"#9A7C46","accent":"#D98324","accent-ink":"#FFFFFF","soft":"#FBE7C2","line":"#F0DDB6","qr":"#D98324","qr-ink":"#5A3E12"} --}}
{{-- قالب احتفالي — عدّل الألوان من السطر اللي فوق، والكلام من تحت. --}}
<div class="chead">
  <div class="cbrand">
    <img src="{{ asset('images/logo-icon.svg') }}" alt="">
    <div class="nm">{{ $site }}<small>دليل القرية</small></div>
  </div>
  <div class="ckick">{{ $item->kicker }}</div>
</div>

<div class="cmain">
  @if (filled($item->label))
    <div class="cchip"><svg class="ic"><use href="#i-{{ $item->icon }}"/></svg>{{ $item->label }}</div>
  @endif
  <h1 class="cname">{{ $item->name }}</h1>
  @if (filled($item->tagline))
    <p class="ctag">{{ $item->tagline }}</p>
  @endif
</div>

<div class="cscan">
  <div class="cqr">{!! $qr !!}</div>
  <div class="ccta">
    <span class="for-a4">كل سنة وأنت طيب!<br>امسح الكود وشوف عروض {{ $item->noun }}</span>
    <span class="for-sticker">امسح وشوف العروض</span>
    <small>{{ $item->perks }}</small>
  </div>
  <div class="curl">{{ $short }}</div>
</div>

<div class="cfoot">
  <span class="credit">تصميم وتطوير: Ismail Mohamed و محمد فوزي</span>
  <span>{{ $site }} — دليل خدمات القرية</span>
</div>
