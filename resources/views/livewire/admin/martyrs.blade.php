<div class="admin">
  <x-partials.side />
  <main class="amain">
    <x-partials.atop title="شهداء القرية" sub="الأسماء اللي بتظهر في صفحة الشهداء" />

    @if (session('status'))<div class="flash">{{ session('status') }}</div>@endif

    <form class="adminform" wire:submit="save">
      @if ($errors->any())
        <div class="flash" style="background:#FBE3E3;color:#B03030;border-color:#F3C9C9" role="alert">
          <b>الحفظ مااتعملش، راجع الآتي:</b>
          <ul style="margin:6px 18px 0;padding:0">
            @foreach ($errors->all() as $message)
              <li>{{ $message }}</li>
            @endforeach
          </ul>
        </div>
      @endif
      <h2><svg class="ic"><use href="#i-heart"/></svg>{{ $editingId ? 'تعديل بيانات شهيد' : 'إضافة شهيد' }}</h2>
      <div class="grid2">
        <div class="field">
          <label>الاسم</label>
          <input type="text" wire:model="name" placeholder="الاسم الكامل">
          @error('name')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label>الجهة / السلاح</label>
          <input type="text" wire:model="affiliation" placeholder="قوات مسلحة / شرطة / مدني">
          @error('affiliation')<div class="err">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="grid2">
        <div class="field">
          <label>السنة</label>
          <input type="text" wire:model="year" placeholder="٢٠١٥">
          @error('year')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label>الترتيب</label>
          <input type="number" min="0" wire:model="sortOrder">
        </div>
      </div>
      <div class="field">
        <label>ملاحظة (اختياري)</label>
        <textarea wire:model="note" rows="4"></textarea>
        @error('note')<div class="err">{{ $message }}</div>@enderror
      </div>
      <div class="rowbtns">
        <button class="btn btn-primary" type="submit">حفظ</button>
        @if ($editingId)<button class="btn" type="button" wire:click="resetForm">إلغاء</button>@endif
      </div>
    </form>

    <div class="apanel">
      <table class="atable">
        <thead><tr><th>الاسم</th><th>الجهة</th><th>السنة</th><th>الحالة</th><th>إجراءات</th></tr></thead>
        <tbody>
          @forelse ($martyrs as $martyr)
            <tr wire:key="m-{{ $martyr->id }}">
              <td>{{ $martyr->name }}</td>
              <td>{{ $martyr->affiliation ?: '—' }}</td>
              <td>{{ $martyr->year ? ar_num($martyr->year) : '—' }}</td>
              <td><span class="pill {{ $martyr->is_active ? 'on' : 'off' }}">{{ $martyr->is_active ? 'ظاهر' : 'مخفي' }}</span></td>
              <td><div class="rowact">
                <button wire:click="edit({{ $martyr->id }})"><svg class="ic"><use href="#i-edit"/></svg></button>
                <button wire:click="toggle({{ $martyr->id }})"><svg class="ic"><use href="#i-eye"/></svg></button>
                <button wire:click="delete({{ $martyr->id }})" wire:confirm="تحذف الاسم؟"><svg class="ic"><use href="#i-trash"/></svg></button>
              </div></td>
            </tr>
          @empty
            <tr><td colspan="5" style="text-align:center;padding:18px;color:var(--muted);font-weight:700">لسه مفيش أسماء. أضف أول اسم.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </main>
</div>
