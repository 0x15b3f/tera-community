{{-- qr-template: {"label":"غامق","order":2,"variant":"standard","pattern":"glow","bg":"#0B3B2C","ink":"#FFFFFF","muted":"#C3D5C9","accent":"#F2A93B","accent-ink":"#3B2A00","soft":"rgba(255,255,255,.12)","line":"rgba(255,255,255,.18)","qr":"#F2A93B","qr-ink":"#0B3B2C"} --}}
{{-- قالب غامق — عدّل الألوان من السطر اللي فوق، والكلام من تحت. --}}
<div class="chead">
  <div class="cbrand">
    <img src="{{ asset('images/logo-icon.svg') }}" alt="">
    <div class="nm">{{ $site }}<small>دليل القرية</small></div>
  </div>
  <div class="ckick">بطاقة المكان</div>
</div>

<div class="cmain">
  @if ($place->category)
    <div class="cchip"><svg class="ic"><use href="#i-{{ $place->category->icon ?? 'pin' }}"/></svg>{{ $place->category->name }}</div>
  @endif
  <h1 class="cname">{{ $place->name }}</h1>
  @if (filled($place->tagline))
    <p class="ctag">{{ $place->tagline }}</p>
  @endif
</div>

<div class="cscan">
  <div class="cqr">{!! $qr !!}</div>
  <div class="ccta">
    <span class="for-a4">امسح الكود بكاميرا الموبايل<br>وشوف كل حاجة عن المكان على {{ $site }}</span>
    <span class="for-sticker">امسح وشوف المكان على {{ $site }}</span>
    <small>المواعيد • التليفون • المكان على الخريطة</small>
  </div>
  <div class="curl">{{ $short }}</div>
</div>

<div class="cfoot">
  <span class="credit">تصميم وتطوير: Ismail Mohamed و محمد فوزي</span>
  <span>{{ $site }} — دليل خدمات القرية</span>
</div>
