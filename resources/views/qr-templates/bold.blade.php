{{-- qr-template: {"label":"جسور","order":5,"variant":"bold","pattern":"dots","bg":"#0F5138","ink":"#FFFFFF","muted":"#D7E6DC","accent":"#F2A93B","accent-ink":"#3B2A00","soft":"rgba(255,255,255,.14)","line":"rgba(255,255,255,.22)","qr":"#FFFFFF","qr-ink":"#0B3B2C"} --}}
{{-- قالب جسور — عدّل الألوان من السطر اللي فوق، والكلام من تحت. --}}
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
    <span class="for-a4">امسح وشوف {{ $item->noun }}</span>
    <span class="for-sticker">امسح وشوف {{ $item->noun }}</span>
    <small>{{ $item->perks }}</small>
  </div>
  <div class="curl">{{ $short }}</div>
</div>

<div class="cfoot">
  <span class="credit">تصميم وتطوير: Ismail Mohamed و محمد فوزي</span>
  <span>{{ $site }} — دليل خدمات القرية</span>
</div>
