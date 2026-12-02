{{-- qr-template: {"label":"إطار","order":7,"variant":"frame","pattern":"none","bg":"#FAF7F0","ink":"#0B3B2C","muted":"#71827A","accent":"#146B49","accent-ink":"#FFFFFF","soft":"#E9F3EE","line":"#DCD5C6","qr":"#146B49","qr-ink":"#0B3B2C"} --}}
{{-- قالب إطار — عدّل الألوان من السطر اللي فوق، والكلام من تحت. --}}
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
    <span class="for-a4">امسح الكود وشوف {{ $item->noun }}</span>
    <span class="for-sticker">امسح وشوف {{ $item->noun }}</span>
    <small>{{ $item->perks }}</small>
  </div>
  <div class="curl">{{ $short }}</div>
</div>

<div class="cfoot">
  <span class="credit">تصميم وتطوير: Ismail Mohamed و محمد فوزي</span>
  <span>{{ $site }} — دليل خدمات القرية</span>
</div>
