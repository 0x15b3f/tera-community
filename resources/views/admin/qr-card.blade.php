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
.bar{position:sticky;top:0;z-index:20;display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;padding:9px 14px;background:var(--g900);color:#fff;font-size:12px;font-weight:800}
.bar .grp{display:flex;align-items:center;gap:6px;flex-wrap:wrap}
.bar .ttl{font-size:13px;font-weight:900;margin-inline-end:4px}
.bar a{color:#fff;text-decoration:none;border:1px solid rgba(255,255,255,.24);background:rgba(255,255,255,.10);border-radius:9px;padding:5px 9px;white-space:nowrap}
.bar a.on{background:var(--amber);border-color:var(--amber);color:#3B2A00}
.bar button{font-family:inherit;font-size:12px;font-weight:900;color:#fff;background:var(--green);border:none;border-radius:9px;padding:7px 13px;cursor:pointer;white-space:nowrap}
.bar .hint{font-size:10.5px;font-weight:700;opacity:.75}
.bar .sep{width:1px;height:18px;background:rgba(255,255,255,.25);margin:0 3px}

.stage{padding:16px;display:flex;justify-content:center;align-items:flex-start}

/* ---- the card: everything is driven by these custom properties ---- */
.card{
  --c-bg:#fff;--c-ink:#0B3B2C;--c-muted:#71827A;--c-accent:#146B49;--c-accent-ink:#fff;
  --c-soft:#E9F3EE;--c-line:#EAE4D6;--c-qr:#0F5138;
  position:relative;overflow:hidden;display:flex;flex-direction:column;
  background:var(--c-bg);color:var(--c-ink);
  -webkit-print-color-adjust:exact;print-color-adjust:exact;
  box-shadow:0 10px 30px rgba(20,40,30,.18);
}
.card>*{position:relative;z-index:1}
.cdeco{position:absolute;inset:0;z-index:0;pointer-events:none}

.chead{display:flex;align-items:center;justify-content:space-between;gap:4mm}
.cbrand{display:flex;align-items:center;gap:3mm}
.cbrand img{width:13mm;height:13mm;display:block}
.cbrand .nm{font-size:7mm;font-weight:900;color:var(--c-ink);line-height:1}
.cbrand .nm small{display:block;font-size:3.2mm;font-weight:700;color:var(--c-muted);margin-top:1.2mm}
.ckick{font-size:3.2mm;font-weight:800;color:var(--c-accent);background:var(--c-soft);border-radius:999px;padding:2mm 4.5mm;white-space:nowrap}
.cmain{text-align:center;display:flex;flex-direction:column;align-items:center;gap:3.5mm}
.cchip{display:inline-flex;align-items:center;gap:2mm;background:var(--c-soft);color:var(--c-accent);border-radius:999px;padding:2.2mm 5mm;font-size:3.4mm;font-weight:800}
.cchip .ic{width:4.4mm;height:4.4mm;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
.cname{font-size:13mm;font-weight:900;line-height:1.25;color:var(--c-ink)}
.ctag{font-size:4.2mm;font-weight:700;color:var(--c-muted);max-width:150mm;line-height:1.5}
.cscan{display:flex;flex-direction:column;align-items:center;gap:3.5mm}
.cqr{padding:6mm;border-radius:8mm;border:1.2mm solid var(--c-qr);background:#fff;line-height:0}
.cqr svg{display:block;width:74mm;height:74mm}
.ccta{font-size:5mm;font-weight:900;color:var(--c-ink);line-height:1.5;text-align:center}
.ccta small{display:block;font-size:3.6mm;font-weight:700;color:var(--c-muted);margin-top:1mm}
.curl{font-size:3.2mm;font-weight:700;color:var(--c-muted);direction:ltr;letter-spacing:.2px}
.cfoot{display:flex;align-items:center;justify-content:space-between;gap:4mm;border-top:.4mm solid var(--c-line);padding-top:4mm;font-size:3mm;font-weight:700;color:var(--c-muted)}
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
.s-sticker .cfoot{grid-area:foot;border-top:.25mm solid var(--c-line);padding-top:1.2mm;font-size:1.8mm;gap:2mm}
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

/* ---- variant: minimal (clean, no pills, thin rules) ---- */
.v-minimal .ckick{display:none}
.v-minimal .cchip{background:none;padding:0;color:var(--c-muted);font-size:3mm;gap:1.6mm}
.v-minimal .cname{font-weight:800;letter-spacing:-.2mm}
.v-minimal .cqr{border-width:.4mm;border-radius:2.5mm;padding:5mm}
.v-minimal .cqr svg{width:76mm;height:76mm}
.v-minimal .cfoot{border-top:.25mm solid var(--c-line)}
.s-sticker.v-minimal .cchip{font-size:2.2mm}
.s-sticker.v-minimal .cqr{padding:1.2mm;border-radius:1.6mm;border-width:.3mm}
.s-sticker.v-minimal .cqr svg{width:23mm;height:23mm}

/* ---- variant: bold (huge type, thick QR frame, filled footer strip) ---- */
.v-bold .cname{font-size:15mm;line-height:1.15}
.v-bold .ckick{background:var(--c-accent);color:var(--c-accent-ink)}
.v-bold .cqr{border-width:2.4mm;border-radius:6mm}
.v-bold .cfoot{background:var(--c-accent);color:var(--c-accent-ink);border:0;border-radius:3mm;padding:3.5mm 5mm}
.s-sticker.v-bold .cname{font-size:6.8mm}
.s-sticker.v-bold .cqr{border-width:1mm;border-radius:2.2mm}
.s-sticker.v-bold .cfoot{padding:1mm 1.6mm;border-radius:1.4mm;font-size:1.7mm}

/* ---- variant: frame (double rule, medallion QR) ---- */
.s-a4.v-frame .card{padding:26mm 24mm}
.v-frame .card::after{content:"";position:absolute;inset:7mm;border:1.2mm solid var(--c-accent);border-radius:6mm;pointer-events:none;z-index:0}
.v-frame .card::before{content:"";position:absolute;inset:9.5mm;border:.35mm solid var(--c-accent);border-radius:4.5mm;pointer-events:none;opacity:.45;z-index:0}
.v-frame .cqr{border-radius:50%;padding:13mm}
.v-frame .cqr svg{width:58mm;height:58mm}
.v-frame .ckick{background:none;color:var(--c-accent);padding:0;letter-spacing:.3mm}
.s-sticker.v-frame .card::after{inset:1.8mm;border-width:.5mm;border-radius:2mm}
.s-sticker.v-frame .card::before{inset:2.9mm;border-width:.2mm;border-radius:1.4mm}
.s-sticker.v-frame .cqr{border-radius:50%;padding:3.2mm}
.s-sticker.v-frame .cqr svg{width:18mm;height:18mm}

/* ---- background patterns ---- */
.p-dots .cdeco{background-image:radial-gradient(var(--c-accent) 1.1px, transparent 1.2px);background-size:7mm 7mm;opacity:.12}
.p-glow .cdeco{background:radial-gradient(circle at 12% -8%,var(--c-accent) 0,transparent 42%),radial-gradient(circle at 106% 108%,var(--c-accent) 0,transparent 38%);opacity:.22}
.p-stripes .cdeco{background-image:repeating-linear-gradient(45deg,var(--c-accent) 0 .8mm,transparent .8mm 7mm);opacity:.07}
.s-sticker.p-dots .cdeco{background-size:4mm 4mm;opacity:.10}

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
<body class="s-{{ $size }} v-{{ $tpl['variant'] }} p-{{ $tpl['pattern'] }} t-{{ $template }}">

<div class="bar">
  <div class="grp">
    <a href="{{ route('admin.qr') }}">→ كل الأماكن</a>
    <span class="ttl">{{ $place->name }}</span>
  </div>
  <div class="grp">
    @foreach ($templates as $id => $t)
      <a class="{{ $template === $id ? 'on' : '' }}" href="?t={{ $id }}&s={{ $size }}">{{ $t['label'] }}</a>
    @endforeach
    <span class="sep"></span>
    <a class="{{ $size === 'a4' ? 'on' : '' }}" href="?t={{ $template }}&s=a4">A4</a>
    <a class="{{ $size === 'sticker' ? 'on' : '' }}" href="?t={{ $template }}&s=sticker">ستيكر</a>
  </div>
  <div class="grp">
    <span class="hint">في الطباعة: «حجم فعلي 100%» + «خلفيات ورسومات»</span>
    <button type="button" onclick="window.print()">طباعة / PDF</button>
    <a href="{{ route('admin.qr.png', $place) }}">PNG</a>
    <a href="{{ route('admin.qr.svg', $place) }}">SVG</a>
  </div>
</div>

@include('components.partials.icons')

<div class="stage">
  <div class="card" style="--c-bg:{{ $tpl['vars']['bg'] }};--c-ink:{{ $tpl['vars']['ink'] }};--c-muted:{{ $tpl['vars']['muted'] }};--c-accent:{{ $tpl['vars']['accent'] }};--c-accent-ink:{{ $tpl['vars']['accent-ink'] }};--c-soft:{{ $tpl['vars']['soft'] }};--c-line:{{ $tpl['vars']['line'] }};--c-qr:{{ $tpl['vars']['qr'] }}">
    <div class="cdeco"></div>
    @include('qr-templates.'.$template)
  </div>
</div>

</body>
</html>
