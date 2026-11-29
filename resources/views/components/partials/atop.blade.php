@props(['title', 'sub' => null])
<div class="atop">
  <div>
    <h1>{{ $title }}</h1>
    @if ($sub)<div style="font-size:12px;color:var(--muted);font-weight:700;margin-top:2px">{{ $sub }}</div>@endif
  </div>
  <div style="flex:1"></div>
  <div class="auser"><span class="aua">إ</span>{{ setting('admin.greeting_name', 'إسماعيل') }}<small style="color:var(--muted);font-weight:700">· أدمن</small></div>
</div>
