@props(['title', 'icon' => null])
@php
  $siteName = setting('site.name', 'تيره');
  // The share icon in the top bar shares the app itself, not the page it sits
  // on. Page-level sharing (a place, a teacher) lives with that page's own
  // buttons and passes its own data-share-* values.
  $appText = 'دليل '.$siteName.': كل خدمات القرية في مكان واحد. افتح اللينك ونزّل تطبيق '.$siteName.' على موبايلك.';
  $appUrl = route('home');
  // A short code per page load, so each share is a URL WhatsApp has not seen
  // and it fetches a fresh preview instead of the card it cached.
  $appShareUrl = $appUrl.'?s='.\Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(5));
  $appShare = 'https://wa.me/?text='.rawurlencode($appText."\n".$appShareUrl);
@endphp
<div class="ihead">
  <a class="back" href="{{ url()->previous() }}"><svg class="ic" style="transform:scaleX(-1)"><use href="#i-chev"/></svg></a>
  <h1>{{ $title }}</h1>
  <button type="button" class="round-btn install-btn" aria-label="ثبّت التطبيق"><svg class="ic"><path d="M12 3v12m0 0l-4-4m4 4l4-4M5 19h14"/></svg></button>
  @if ($icon === 'share')
    <a class="round-btn" href="{{ $appShare }}" target="_blank" rel="noopener" data-share
       data-share-title="{{ $siteName }} — دليل خدمات القرية"
       data-share-text="{{ $appText }}"
       data-share-url="{{ $appShareUrl }}"
       aria-label="شارك تطبيق {{ $siteName }}"><svg class="ic"><use href="#i-share"/></svg></a>
  @elseif ($icon)
    <div class="round-btn"><svg class="ic"><use href="#i-{{ $icon }}"/></svg></div>
  @endif
</div>
