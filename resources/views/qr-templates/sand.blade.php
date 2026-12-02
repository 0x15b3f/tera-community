{{-- qr-template: {"label":"رملي","order":3,"variant":"standard","pattern":"stripes","bg":"#F7EFE2","ink":"#4A3A28","muted":"#8B7A63","accent":"#B4633A","accent-ink":"#FFFFFF","soft":"#EFE2CE","line":"#E2D4BE","qr":"#B4633A","qr-ink":"#3E2A18"} --}}
{{-- قالب رملي — عدّل الألوان من السطر اللي فوق، والكلام من تحت. --}}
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
    <span class="for-a4">امسح الكود وشوف {{ $item->noun }}<br>على {{ $site }}</span>
    <span class="for-sticker">امسح وشوف {{ $item->noun }}</span>
    <small>{{ $item->perks }}</small>
  </div>
  <div class="curl">{{ $short }}</div>
</div>

<div class="cfoot">
  <span class="credit">تصميم وتطوير: Ismail Mohamed و محمد فوزي</span>
  <span>{{ $site }} — دليل خدمات القرية</span>
</div>
