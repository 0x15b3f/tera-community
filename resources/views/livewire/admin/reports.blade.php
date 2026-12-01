<div class="admin">
  <x-partials.side />
  <main class="amain">
    <x-partials.atop title="تبليغات الأماكن" sub="الناس بتبلّغ إن رقم غلط أو مكان اتقفل — من صفحة المكان" />

    @if (session('status'))<div class="flash">{{ session('status') }}</div>@endif

    <div class="fbar" style="padding:8px 0 12px">
      <button class="fchip {{ $filter === 'open' ? 'on' : '' }}" wire:click="setFilter('open')">مفتوح ({{ ar_num($openCount) }})</button>
      <button class="fchip {{ $filter === 'done' ? 'on' : '' }}" wire:click="setFilter('done')">متعالج</button>
      <button class="fchip {{ $filter === 'all' ? 'on' : '' }}" wire:click="setFilter('all')">الكل</button>
    </div>

    <div class="apanel">
      <table class="atable">
        <thead><tr><th>المكان</th><th>التبليغ</th><th>التفاصيل</th><th>التاريخ</th><th>الحالة</th><th>إجراءات</th></tr></thead>
        <tbody>
          @forelse ($reports as $report)
            <tr wire:key="rep-{{ $report->id }}">
              <td>
                @if ($report->place)
                  <a href="{{ route('place', $report->place->slug) }}" target="_blank" rel="noopener" style="color:inherit;font-weight:800;text-decoration:none">{{ $report->place->name }}</a>
                  <div class="sub" style="font-size:10.5px">{{ ar_num($report->place->phone) }}</div>
                @else
                  <span style="color:var(--muted)">مكان محذوف</span>
                @endif
              </td>
              <td>{{ $report->reasonLabel() }}</td>
              <td style="max-width:340px;white-space:normal">{{ $report->note ?: '—' }}</td>
              <td>{{ $report->created_at?->locale('ar')->diffForHumans() }}</td>
              <td><span class="pill {{ $report->handled_at ? 'read' : 'new' }}">{{ $report->handled_at ? 'متعالج' : 'جديد' }}</span></td>
              <td><div class="rowact">
                @if ($report->handled_at)
                  <button wire:click="reopen({{ $report->id }})" title="رجّعه مفتوح"><svg class="ic"><use href="#i-edit"/></svg></button>
                @else
                  <button wire:click="mark({{ $report->id }})" title="تم" style="color:#1F7A4D;border-color:#CBEEDB"><svg class="ic"><use href="#i-like"/></svg></button>
                @endif
                @if ($report->place)
                  <a href="{{ route('admin.places') }}" wire:navigate title="عدّل المكان"><svg class="ic"><use href="#i-pin"/></svg></a>
                @endif
                <button wire:click="delete({{ $report->id }})" wire:confirm="تحذف التبليغ؟"><svg class="ic"><use href="#i-trash"/></svg></button>
              </div></td>
            </tr>
          @empty
            <tr><td colspan="6" style="text-align:center;padding:18px;color:var(--muted);font-weight:700">مفيش تبليغات في القسم ده.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </main>
</div>
