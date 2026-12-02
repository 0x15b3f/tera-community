<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>بطاقة QR — {{ $place->name }}</title>
<link rel="icon" href="{{ asset('images/logo-icon.svg') }}" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap">
<style>
:root{
  --g900:#0B3B2C;--g800:#0F5138;--g700:#146B49;--green:#17835B;--amber:#F2A93B;
  --cream:#FAF7F0;--ink:#22302A;--muted:#71827A;--line:#EAE4D6;
}
*{box-sizing:border-box;margin:0;padding:0}
html,body{background:#DCD8CB}
body{font-family:'Cairo','Noto Sans Arabic',sans-serif;color:var(--ink);-webkit-font-smoothing:antialiased}

/* ---- toolbar (screen only) ---- */
.bar{position:sticky;top:0;z-index:20;display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;padding:10px 14px;background:var(--g900);color:#fff;font-size:12px;font-weight:800}
.bar .grp{display:flex;align-items:center;gap:6px;flex-wrap:wrap}
.bar .ttl{font-size:13px;font-weight:900;margin-inline-end:6px}
.bar a{color:#fff;text-decoration:none;border:1px solid rgba(255,255,255,.24);background:rgba(255,255,255,.10);border-radius:9px;padding:6px 10px;white-space:nowrap}
.bar a.on{background:var(--amber);border-color:var(--amber);color:#3B2A00}
.bar button{font-family:inherit;font-size:12px;font-weight:900;color:#fff;background:var(--green);border:none;border-radius:9px;padding:7px 13px;cursor:pointer;white-space:nowrap}
.bar .hint{font-size:10.5px;font-weight:700;opacity:.75}

.stage{padding:16px;display:flex;justify-content:center;align-items:flex-start}

/* ---- the card ---- */
.card{
  background:#fff;position:relative;overflow:hidden;display:flex;flex-direction:column;
  -webkit-print-color-adjust:exact;print-color-adjust:exact;
  box-shadow:0 10px 30px rgba(20,40,30,.18);
}
.chead{display:flex;align-items:center;justify-content:space-between;gap:4mm}
.cbrand{display:flex;align-items:center;gap:3mm}
.cbrand img{width:13mm;height:13mm;display:block}
.cbrand .nm{font-size:7mm;font-weight:900;color:var(--g900);line-height:1}
.cbrand .nm small{display:block;font-size:3.2mm;font-weight:700;color:var(--muted);margin-top:1.2mm}
.ckick{font-size:3.2mm;font-weight:800;color:var(--g700);background:#E9F3EE;border-radius:999px;padding:2mm 4.5mm;white-space:nowrap}
.cmain{text-align:center;display:flex;flex-direction:column;align-items:center;gap:3.5mm}
.cchip{display:inline-flex;align-items:center;gap:2mm;background:#E9F3EE;color:var(--g700);border-radius:999px;padding:2.2mm 5mm;font-size:3.4mm;font-weight:800}
.cchip .ic{width:4.4mm;height:4.4mm;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
.cname{font-size:13mm;font-weight:900;line-height:1.25;color:var(--g900)}
.ctag{font-size:4.2mm;font-weight:700;color:var(--muted);max-width:150mm;line-height:1.5}
.cscan{display:flex;flex-direction:column;align-items:center;gap:3.5mm}
.cqr{padding:6mm;border-radius:8mm;border:1.2mm solid var(--g800);background:#fff;line-height:0}
.cqr svg{display:block;width:74mm;height:74mm}
.ccta{font-size:5mm;font-weight:900;color:var(--g900);line-height:1.5;text-align:center}
.ccta small{display:block;font-size:3.6mm;font-weight:700;color:var(--muted);margin-top:1mm}
.curl{font-size:3.2mm;font-weight:700;color:var(--muted);direction:ltr;letter-spacing:.2px}
.cfoot{display:flex;align-items:center;justify-content:space-between;gap:4mm;border-top:.4mm solid var(--line);padding-top:4mm;font-size:3mm;font-weight:700;color:var(--muted)}
.for-sticker{display:none}

/* ---- A4 poster ---- */
.s-a4 .card{width:210mm;height:296mm;padding:16mm 18mm;justify-content:space-between}
.s-a4 .stage{zoom:.5}

/* ---- sticker 85 x 55 mm ---- */
.s-sticker .card{
  width:85mm;height:55mm;padding:4.5mm;
  display:grid;grid-template-columns:1fr 28mm;
  grid-template-areas:"head scan" "main scan" "foot scan";
  gap:2mm 3.5mm;align-items:start;align-content:center;
}
.s-sticker .chead{grid-area:head;gap:2mm}
.s-sticker .cmain{grid-area:main;text-align:right;align-items:flex-start;gap:1.1mm}
.s-sticker .cscan{grid-area:scan;gap:1.4mm}
.s-sticker .cfoot{grid-area:foot;border-top:.25mm solid var(--line);padding-top:1.2mm;font-size:1.8mm;gap:2mm}
.s-sticker .cfoot .credit{display:none}
.s-sticker .cbrand{gap:1.6mm}
.s-sticker .cbrand img{width:5.4mm;height:5.4mm}
.s-sticker .cbrand .nm{font-size:3.8mm}
.s-sticker .cbrand .nm small{display:none}
.s-sticker .ckick{display:none}
.s-sticker .cchip{font-size:2.4mm;padding:.8mm 2.1mm;gap:1mm}
.s-sticker .cchip .ic{width:2.4mm;height:2.4mm}
.s-sticker .cname{font-size:6.4mm;line-height:1.2}
.s-sticker .ctag{font-size:2.4mm;max-width:100%;line-height:1.35}
.s-sticker .cqr{padding:1.6mm;border-radius:2.6mm;border-width:.55mm}
.s-sticker .cqr svg{width:23mm;height:23mm}
.s-sticker .ccta{font-size:2.3mm;line-height:1.3}
.s-sticker .ccta small{display:none}
.s-sticker .curl{font-size:1.7mm}
.s-sticker .for-a4{display:none}
.s-sticker .for-sticker{display:block}

/* ---- dark template ---- */
.t-dark .card{background:var(--g900);color:var(--cream)}
.t-dark .cbrand .nm{color:#fff}
.t-dark .cbrand .nm small{color:#B9CDBF}
.t-dark .ckick{background:rgba(255,255,255,.12);color:#F5E3BE}
.t-dark .cchip{background:rgba(242,169,59,.16);color:#F7DCA6}
.t-dark .cname{color:#fff}
.t-dark .ctag{color:#C3D5C9}
.t-dark .cqr{border-color:var(--amber);background:#fff}
.t-dark .ccta{color:#fff}
.t-dark .ccta small{color:#C3D5C9}
.t-dark .curl{color:#9DB3A5}
.t-dark .cfoot{border-color:rgba(255,255,255,.18);color:#A8BFB0}

/* ---- print ---- */
@media print{
  html,body{background:#fff}
  .bar{display:none!important}
  .stage{padding:0!important;zoom:1!important;display:block}
  .card{box-shadow:none!important;break-inside:avoid;page-break-inside:avoid}
}
@if ($size === 'a4')
@page{size:210mm 297mm;margin:0}
@else
@page{size:85mm 55mm;margin:0}
@endif
</style>
</head>
<body class="s-{{ $size }} t-{{ $template }}">

<div class="bar">
  <div class="grp">
    <a href="{{ route('admin.qr') }}">→ كل الأماكن</a>
    <span class="ttl">{{ $place->name }}</span>
  </div>
  <div class="grp">
    <a class="{{ $template === 'classic' ? 'on' : '' }}" href="?t=classic&s={{ $size }}">قالب كلاسيك</a>
    <a class="{{ $template === 'dark' ? 'on' : '' }}" href="?t=dark&s={{ $size }}">قالب غامق</a>
    <a class="{{ $size === 'a4' ? 'on' : '' }}" href="?t={{ $template }}&s=a4">A4</a>
    <a class="{{ $size === 'sticker' ? 'on' : '' }}" href="?t={{ $template }}&s=sticker">ستيكر 8.5×5.5</a>
  </div>
  <div class="grp">
    <span class="hint">في الطباعة اختار «حجم فعلي 100%» و«خلفيات رسومات»</span>
    <button type="button" onclick="window.print()">طباعة / PDF</button>
    <a href="{{ route('admin.qr.png', $place) }}">PNG</a>
    <a href="{{ route('admin.qr.svg', $place) }}">SVG</a>
  </div>
</div>

@include('components.partials.icons')

<div class="stage">
  <div class="card">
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
  </div>
</div>

</body>
</html>
