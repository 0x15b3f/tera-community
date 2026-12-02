<div style="position:relative;flex:1;max-width:340px;min-width:0">
  <div class="asearch" style="max-width:none">
    <svg class="ic"><use href="#i-search"/></svg>
    <input type="search" wire:model.live.debounce.350ms="q" placeholder="ابحث في كل حاجة…" style="border:none;background:transparent;outline:none;font-family:inherit;font-size:12.5px;font-weight:700;width:100%;min-width:0">
  </div>
  @if ($term !== '')
    <div style="position:absolute;top:calc(100% + 6px);inset-inline:0;z-index:60;background:var(--card);border:1px solid var(--line);border-radius:14px;box-shadow:var(--sh2);padding:8px;max-height:70vh;overflow:auto;min-width:min(320px,90vw)">
      @forelse ($groups as $label => $rows)
        @if (count($rows))
          <div style="font-size:11px;font-weight:800;color:var(--muted);padding:6px 8px 2px">{{ $label }}</div>
          @foreach ($rows as $i => $row)
            <div wire:key="gs-{{ $label }}-{{ $i }}" style="display:flex;align-items:center;gap:8px;padding:7px 8px;border-radius:10px">
              <a href="{{ $row['admin'] }}" wire:navigate style="flex:1;min-width:0;text-decoration:none;color:inherit">
                <div style="font-weight:800;font-size:12.5px;color:var(--gt9);overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $row['name'] }}</div>
                @if ($row['sub'] !== '')<div style="font-size:11px;color:var(--muted);font-weight:700;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $row['sub'] }}</div>@endif
              </a>
              @if ($row['qr'])
                <a class="abtn-primary" href="{{ $row['qr'] }}" target="_blank" rel="noopener" style="padding:5px 9px;font-size:11px;flex:none"><svg class="ic"><use href="#i-qr"/></svg>QR</a>
              @endif
            </div>
          @endforeach
        @endif
      @empty
        <div style="padding:12px;text-align:center;font-size:12px;font-weight:700;color:var(--muted)">
          {{ mb_strlen($term) < 2 ? 'اكتب حرفين على الأقل.' : 'مفيش نتايج لـ «'.$term.'».' }}
        </div>
      @endforelse
    </div>
  @endif
</div>
