<div class="admin">
  <x-partials.side />
  <main class="amain">
    <x-partials.atop title="كروت QR" sub="كل مكان بيطبع كارت بكود خاص بيه — يتعلّق على الباب أو الكاشير" />

    <div class="flash">
      اختار المكان، بعدين ظبّط القالب والمقاس، واضغط «طباعة / PDF». الكود بيفتح صفحة المكان على
      <b>{{ setting('site.name', 'تيره') }}</b> — <span dir="ltr">{{ $host }}</span>.
      للطباعة على ورق A4 اختار «A4»، ولو عايز ستيكر صغير يلزق على الزجاج اختار «ستيكر».
    </div>

    <div class="apanel" style="margin-bottom:14px">
      <div class="ph"><h2>اختار القالب</h2><span class="pill on">{{ ar_num(count($templates)) }} قوالب</span></div>
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(104px,1fr));gap:10px">
        @foreach ($templates as $id => $t)
          @php $v = $t['vars']; @endphp
          <button type="button" wire:click="pickTemplate('{{ $id }}')" wire:key="tpl-{{ $id }}"
            style="border:2px solid {{ $template === $id ? 'var(--green)' : 'var(--line)' }};border-radius:14px;padding:6px;background:#fff;cursor:pointer;font-family:inherit;text-align:center">
            <div style="position:relative;aspect-ratio:210/297;border-radius:8px;overflow:hidden;background:{{ $v['bg'] }};border:1px solid {{ $v['line'] }};display:flex;flex-direction:column;align-items:center;justify-content:space-between;padding:7px 5px">
              <div style="width:60%;height:5px;border-radius:3px;background:{{ $v['accent'] }}"></div>
              <div style="font-size:9px;font-weight:900;color:{{ $v['ink'] }};line-height:1.2">اسم المكان</div>
              <div style="width:46%;aspect-ratio:1;background:#fff;border:2px solid {{ $v['qr'] }};border-radius:{{ $t['variant'] === 'frame' ? '50%' : '4px' }};padding:2px;line-height:0">{!! preg_replace('/width="[^"]*" height="[^"]*"/', 'width="100%" height="100%"', $thumb, 1) !!}</div>
              <div style="width:70%;height:4px;border-radius:2px;background:{{ $v['muted'] }};opacity:.6"></div>
            </div>
            <div style="font-size:11px;font-weight:800;margin-top:5px;color:var(--gt9)">{{ $t['label'] }}</div>
          </button>
        @endforeach
      </div>
    </div>

    <div class="apanel">
      <div class="ph">
        <div style="display:flex;align-items:center;gap:8px;background:var(--card);border:1px solid var(--line);border-radius:11px;padding:8px 12px">
          <svg class="ic" style="width:16px;height:16px;color:var(--muted)"><use href="#i-search"/></svg>
          <input type="search" wire:model.live.debounce.400ms="search" placeholder="ابحث باسم المكان أو التصنيف…" style="border:none;background:transparent;outline:none;font-family:inherit;font-size:12.5px;font-weight:700">
        </div>
        <span class="pill on">{{ ar_num($places->count()) }} مكان</span>
      </div>

      <div class="fbar" style="padding:0 0 12px;flex-wrap:wrap">
        <button class="fchip {{ $category === '' ? 'on' : '' }}" wire:click="$set('category', '')">الكل</button>
        @foreach ($categories as $cat)
          <button class="fchip {{ $category === $cat->slug ? 'on' : '' }}" wire:click="pickCategory('{{ $cat->slug }}')">{{ $cat->name }}</button>
        @endforeach
      </div>

      @if ($places->isEmpty())
        <div style="text-align:center;padding:22px;color:var(--muted);font-weight:700">مفيش أماكن مطابقة للبحث ده.</div>
      @else
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:10px">
          @foreach ($places as $place)
            <div wire:key="qr-{{ $place->id }}" style="border:1px solid var(--line);border-radius:14px;padding:11px;display:flex;align-items:center;gap:10px;background:#FCFBF7">
              <span style="width:36px;height:36px;border-radius:11px;background:var(--green-soft);color:var(--g700);display:flex;align-items:center;justify-content:center;flex:none">
                <svg class="ic" style="width:18px;height:18px"><use href="#i-{{ $place->category->icon ?? 'pin' }}"/></svg>
              </span>
              <div style="flex:1;min-width:0">
                <div style="font-weight:800;font-size:13px;color:var(--gt9);overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $place->name }}</div>
                <div class="sub" style="font-size:11px;color:var(--muted);font-weight:700">{{ $place->category->name ?? 'بدون تصنيف' }}</div>
              </div>
              <div style="display:flex;align-items:center;gap:6px;flex:none">
                <a class="abtn-primary" href="{{ route('admin.qr.card', ['place' => $place, 't' => $template]) }}" target="_blank" rel="noopener" style="padding:7px 11px;font-size:11.5px">
                  <svg class="ic"><use href="#i-qr"/></svg>بطاقة QR
                </a>
                <a class="abtn" href="{{ route('admin.qr.png', $place) }}" title="تحميل الكود PNG">
                  <svg class="ic"><use href="#i-eye"/></svg>PNG
                </a>
              </div>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </main>
</div>
