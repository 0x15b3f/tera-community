{{-- qr-template: {"label":"أبيض وأسود","order":8,"variant":"minimal","pattern":"none","bg":"#FFFFFF","ink":"#000000","muted":"#555555","accent":"#000000","accent-ink":"#FFFFFF","soft":"#EFEFEF","line":"#D8D8D8","qr":"#000000","qr-ink":"#000000"} --}}
{{-- قالب أبيض وأسود — عدّل الألوان من السطر اللي فوق، والكلام من تحت. --}}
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
    <span class="for-a4">امسح الكود وشوف المكان على {{ $site }}</span>
    <span class="for-sticker">امسح وشوف المكان</span>
    <small>المواعيد • التليفون • المكان على الخريطة</small>
  </div>
  <div class="curl">{{ $short }}</div>
</div>

<div class="cfoot">
  <span class="credit">تصميم وتطوير: Ismail Mohamed و محمد فوزي</span>
  <span>{{ $site }} — دليل خدمات القرية</span>
</div>
