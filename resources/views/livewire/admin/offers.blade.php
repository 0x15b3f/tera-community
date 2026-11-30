<div class="admin">
  <x-partials.side />
  <main class="amain">
    <x-partials.atop title="العروض والإعلانات" sub="العروض بتظهر في الرئيسية وصفحة العروض" />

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
      <h2><svg class="ic"><use href="#i-tag"/></svg>{{ $editingId ? 'تعديل عرض' : 'عرض جديد' }}</h2>
      <div class="field">
        <label>العنوان</label>
        <input type="text" wire:model="title" placeholder="مطعم البركة — خصم ٢٠٪">
        @error('title')<div class="err">{{ $message }}</div>@enderror
      </div>
      <div class="field">
        <label>التفاصيل</label>
        <textarea wire:model="description"></textarea>
      </div>
      <div class="grid2">
        <div class="field">
          <label>الشارة (badge)</label>
          <input type="text" wire:model="badge" placeholder="خصم ٢٠٪">
        </div>
        <div class="field">
          <label>نص الزرار</label>
          <input type="text" wire:model="ctaLabel" placeholder="اتصل دلوقتي">
        </div>
      </div>
      <div class="grid2">
        <div class="field">
          <label>المكان (اختياري)</label>
          <select wire:model="placeId">
            <option value="">بدون مكان</option>
            @foreach ($places as $place)
              <option value="{{ $place->id }}">{{ $place->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label>شكل الكارت</label>
          <select wire:model="theme">
            <option value="">أخضر</option>
            <option value="alt">بيج</option>
            <option value="alt2">أزرق</option>
          </select>
        </div>
      </div>
      <div class="grid2">
        <div class="field">
          <label>يبدأ</label>
          <input type="date" wire:model="startsAt">
        </div>
        <div class="field">
          <label>ينتهي</label>
          <input type="date" wire:model="endsAt">
        </div>
      </div>
      <label style="display:flex;align-items:center;gap:8px;font-size:12px;font-weight:700;margin-bottom:8px">
        <input type="checkbox" wire:model="featured" style="width:auto"> عرض مميز
      </label>
      <label style="display:flex;align-items:center;gap:8px;font-size:12px;font-weight:700;margin-bottom:12px">
        <input type="checkbox" wire:model="isActive" style="width:auto"> نشط
      </label>
      <div class="rowbtns">
        <button class="btn btn-primary" type="submit">حفظ</button>
        @if ($editingId)<button class="btn" type="button" wire:click="resetForm">إلغاء</button>@endif
      </div>
    </form>

    <div class="apanel">
      <table class="atable">
        <thead><tr><th>العرض</th><th>المكان</th><th>ينتهي</th><th>الحالة</th><th>إجراءات</th></tr></thead>
        <tbody>
          @forelse ($offers as $offer)
            <tr wire:key="o-{{ $offer->id }}">
              <td><div class="tcell">{{ $offer->title }}</div></td>
              <td>{{ $offer->place?->name ?? '—' }}</td>
              <td>{{ $offer->endsLabel() }}</td>
              <td><span class="pill {{ $offer->is_active ? 'on' : 'off' }}">{{ $offer->is_active ? 'نشط' : 'متوقف' }}</span></td>
              <td><div class="rowact">
                <button wire:click="edit({{ $offer->id }})"><svg class="ic"><use href="#i-edit"/></svg></button>
                <button wire:click="toggle({{ $offer->id }})"><svg class="ic"><use href="#i-eye"/></svg></button>
                <button wire:click="delete({{ $offer->id }})" wire:confirm="تحذف العرض؟"><svg class="ic"><use href="#i-trash"/></svg></button>
              </div></td>
            </tr>
          @empty
            <tr><td colspan="5" style="text-align:center;padding:18px;color:var(--muted);font-weight:700">مفيش عروض.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </main>
</div>
