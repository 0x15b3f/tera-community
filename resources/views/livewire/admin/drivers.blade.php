<div class="admin">
  <x-partials.side />
  <main class="amain">
    <x-partials.atop title="سواقين المواصلات" sub="أرقام السواقين وخطوط الميكروباص" />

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
      <h2><svg class="ic"><use href="#i-bus"/></svg>{{ $editingId ? 'تعديل سواق' : 'سواق جديد' }}</h2>
      <div class="grid2">
        <div class="field">
          <label>الاسم</label>
          <input type="text" wire:model="name" placeholder="كابتن محمود">
          @error('name')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label>الخط</label>
          <input type="text" wire:model="line" placeholder="تيره — المركز">
        </div>
      </div>
      <div class="grid2">
        <div class="field">
          <label>التليفون</label>
          <input type="text" wire:model="phone" placeholder="01012345678">
          @error('phone')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label>واتساب</label>
          <input type="text" wire:model="whatsapp" placeholder="01012345678">
        </div>
      </div>
      <div class="field">
        <label>ملاحظة (مواعيد الخط)</label>
        <input type="text" wire:model="note" placeholder="كل نص ساعة من ٦ ص لـ ١٠ م">
      </div>
      <div class="rowbtns">
        <button class="btn btn-primary" type="submit">حفظ</button>
        @if ($editingId)<button class="btn" type="button" wire:click="resetForm">إلغاء</button>@endif
      </div>
    </form>

    <div class="apanel">
      <table class="atable">
        <thead><tr><th>السواق</th><th>الخط</th><th>التليفون</th><th>الحالة</th><th>إجراءات</th></tr></thead>
        <tbody>
          @forelse ($drivers as $driver)
            <tr wire:key="d-{{ $driver->id }}">
              <td>{{ $driver->name }}</td>
              <td>{{ $driver->line ?: '—' }}</td>
              <td>{{ ar_num($driver->phone) }}</td>
              <td><span class="pill {{ $driver->is_active ? 'on' : 'off' }}">{{ $driver->is_active ? 'ظاهر' : 'مخفي' }}</span></td>
              <td><div class="rowact">
                <button wire:click="edit({{ $driver->id }})"><svg class="ic"><use href="#i-edit"/></svg></button>
                <button wire:click="toggle({{ $driver->id }})"><svg class="ic"><use href="#i-eye"/></svg></button>
                <button wire:click="delete({{ $driver->id }})" wire:confirm="تحذف السواق؟"><svg class="ic"><use href="#i-trash"/></svg></button>
              </div></td>
            </tr>
          @empty
            <tr><td colspan="5" style="text-align:center;padding:18px;color:var(--muted);font-weight:700">مفيش سواقين مسجلين.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </main>
</div>
