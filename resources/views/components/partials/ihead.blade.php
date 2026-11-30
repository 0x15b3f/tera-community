@props(['title', 'icon' => null])
<div class="ihead">
  <a class="back" href="{{ url()->previous() }}"><svg class="ic" style="transform:scaleX(-1)"><use href="#i-chev"/></svg></a>
  <h1>{{ $title }}</h1>
  <button type="button" class="round-btn install-btn" aria-label="ثبّت التطبيق"><svg class="ic"><path d="M12 3v12m0 0l-4-4m4 4l4-4M5 19h14"/></svg></button>
  @if ($icon)
  <div class="round-btn"><svg class="ic"><use href="#i-{{ $icon }}"/></svg></div>
  @endif
</div>
