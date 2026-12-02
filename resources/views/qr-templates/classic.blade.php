{{-- qr-template: {"label":"كلاسيك","order":1,"variant":"standard","pattern":"none","bg":"#FFFFFF","ink":"#0B3B2C","muted":"#71827A","accent":"#146B49","accent-ink":"#FFFFFF","soft":"#E9F3EE","line":"#EAE4D6","qr":"#0F5138","qr-ink":"#0B3B2C"} --}}
{{-- قالب كلاسيك — عدّل الألوان من السطر اللي فوق، والكلام من تحت. --}}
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
    <span class="for-a4">امسح الكود بكاميرا الموبايل<br>وشوف كل حاجة عن {{ $item->noun }} على {{ $site }}</span>
    <span class="for-sticker">امسح وشوف {{ $item->noun }} على {{ $site }}</span>
    <small>{{ $item->perks }}</small>
  </div>
  <div class="curl">{{ $short }}</div>
</div>

<div class="cfoot">
  <span class="credit">تصميم وتطوير: Ismail Mohamed و محمد فوزي</span>
  <span>{{ $site }} — دليل خدمات القرية</span>
</div>
