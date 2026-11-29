<div class="admin">
  <x-partials.side />
  <main class="amain">
    <x-partials.atop title="طلبات ورسايل" sub="الطلبات اللي بتيجي من نموذج «كلمنا»" />

    @if (session('status'))<div class="flash">{{ session('status') }}</div>@endif

    <div class="fbar" style="padding:8px 0 12px">
      <button class="fchip {{ $filter === 'all' ? 'on' : '' }}" wire:click="setFilter('all')">الكل</button>
      @foreach ($statuses as $key => $label)
        <button class="fchip {{ $filter === $key ? 'on' : '' }}" wire:click="setFilter('{{ $key }}')">{{ $label }}</button>
      @endforeach
    </div>

    <div class="apanel">
      <table class="atable">
        <thead><tr><th>الاسم</th><th>التليفون</th><th>النوع</th><th>التفاصيل</th><th>الحالة</th><th>إجراءات</th></tr></thead>
        <tbody>
          @forelse ($messages as $message)
            <tr wire:key="msg-{{ $message->id }}">
              <td>{{ $message->name }}</td>
              <td>{{ ar_num($message->phone) }}</td>
              <td>{{ $message->typeLabel() }}</td>
              <td style="max-width:360px;white-space:normal">{{ $message->body ?: '—' }}</td>
              <td><span class="pill {{ $message->status === 'new' ? 'new' : 'read' }}">{{ $statuses[$message->status] ?? $message->status }}</span></td>
              <td><div class="rowact">
                <button wire:click="mark({{ $message->id }}, 'read')"><svg class="ic"><use href="#i-eye"/></svg></button>
                <button wire:click="mark({{ $message->id }}, 'done')"><svg class="ic"><use href="#i-like"/></svg></button>
                <button wire:click="delete({{ $message->id }})" wire:confirm="تحذف الرسالة؟"><svg class="ic"><use href="#i-trash"/></svg></button>
              </div></td>
            </tr>
          @empty
            <tr><td colspan="6" style="text-align:center;padding:18px;color:var(--muted);font-weight:700">مفيش رسايل في القسم ده.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </main>
</div>
