@props(['title', 'sub' => null])
<div class="atop">
  <div>
    <h1>{{ $title }}</h1>
    @if ($sub)<div style="font-size:12px;color:var(--muted);font-weight:700;margin-top:2px">{{ $sub }}</div>@endif
  </div>
  <div style="flex:1"></div>
  @livewire('admin.global-search')
  <button type="button" class="themetog" onclick="teraTheme()" title="الوضع الداكن / الفاتح" aria-label="الوضع الداكن أو الفاتح">
    <svg class="ic"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
  </button>
  <div class="auser"><span class="aua">إ</span>{{ setting('admin.greeting_name', 'إسماعيل') }}<small style="color:var(--muted);font-weight:700">· أدمن</small></div>
</div>
