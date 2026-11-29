@props(['text' => 'مفيش نتايج هنا لسه.', 'icon' => 'i-search'])
<div class="card" style="text-align:center;padding:26px 18px;margin:14px 16px">
  <div class="ai {{ $theme ?? 't-gray' }}" style="width:46px;height:46px;border-radius:14px;margin:0 auto 10px;display:flex;align-items:center;justify-content:center">
    <svg class="ic"><use href="#{{ $icon }}"/></svg>
  </div>
  <p class="body">{{ $text }}</p>
</div>
