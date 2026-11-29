<div>
  <x-partials.ihead title="آخر الأخبار" icon="news" />

  @if (count($pages))
    <div wire:ignore
         x-data="{ tab: 0, loaded: {{ json_encode(array_map(fn ($i) => $i === 0, array_keys($pages))) }}, w: 340, urls: @js(array_column($pages, 'url')),
                   src(i) { return 'https://www.facebook.com/plugins/page.php?href=' + encodeURIComponent(this.urls[i]) + '&tabs=timeline&width=' + this.w + '&height=1210&small_header=true&adapt_container_width=true&hide_cover=true&show_facepile=false&locale=ar_AR'; } }"
         x-init="w = Math.max(180, Math.min(500, Math.floor($el.clientWidth - 34)))">
      <div class="fbar">
        @foreach ($pages as $i => $page)
          <button type="button" class="fchip" :class="{ 'on': tab === {{ $i }} }" @click="tab = {{ $i }}; loaded[{{ $i }}] = true">{{ $i === 0 ? 'آخر الأخبار' : 'أخبار تانية' }}</button>
        @endforeach
      </div>

      <div class="sec" style="padding-top:12px">
        @foreach ($pages as $i => $page)
          <div x-show="tab === {{ $i }}" @if ($i > 0) style="display:none" @endif>
            <template x-if="loaded[{{ $i }}]">
              <div style="height:900px;overflow:hidden;border-radius:16px;background:#fff;box-shadow:var(--sh)">
                <iframe :src="src({{ $i }})" title="آخر الأخبار" loading="lazy" scrolling="yes" allow="encrypted-media"
                        style="border:0;width:100%;height:1210px;margin-top:-312px;display:block"></iframe>
              </div>
            </template>
            <a class="abtn" style="display:flex;justify-content:center;margin-top:10px;padding:10px" href="{{ $page['url'] }}" target="_blank" rel="noopener">المزيد على فيسبوك</a>
          </div>
        @endforeach
      </div>
    </div>
    <p class="sub" style="text-align:center;margin:6px 14px 0">المنشورات بتتحمّل مباشرة من فيسبوك. لو مظهرتش، افتح الصفحة من الزرار اللي تحتها أو عطّل حماية التتبع للموقع.</p>
  @else
    <x-partials.empty-state text="مفيش صفحات فيسبوك متضافة لسه." icon="i-news" />
  @endif
</div>
