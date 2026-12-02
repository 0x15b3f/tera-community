<div class="admin">
  <x-partials.side />
  <main class="amain">
    <x-partials.atop title="المدرسين والسناتر" sub="دروس خصوصية وسناتر ومجموعات" />

    @if (session('status'))<div class="flash">{{ session('status') }}</div>@endif

    <form class="adminform" wire:submit="save">
      @if ($errors->any())
        <div class="flash bad" role="alert">
          <b>الحفظ مااتعملش، راجع الآتي:</b>
          <ul style="margin:6px 18px 0;padding:0">
            @foreach ($errors->all() as $message)
              <li>{{ $message }}</li>
            @endforeach
          </ul>
        </div>
      @endif
      <h2><svg class="ic"><use href="#i-cap"/></svg>{{ $editingId ? 'تعديل بيانات' : 'إضافة مدرس / سنتر' }}</h2>
      <div class="grid2">
        <div class="field">
          <label>الاسم</label>
          <input type="text" wire:model="name" placeholder="أ/ أحمد عبد الله">
          @error('name')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label>النوع</label>
          <select wire:model="type">
            <option value="private">مدرس خصوصي</option>
            <option value="center">سنتر دروس</option>
          </select>
        </div>
      </div>
      <div class="grid2">
        <div class="field">
          <label>المادة</label>
          <input type="text" wire:model="subject" placeholder="رياضيات وهندسة">
        </div>
        <div class="field">
          <label>المراحل</label>
          <input type="text" wire:model="stages" placeholder="إعدادي وثانوي">
        </div>
      </div>
      <div class="grid2">
        <div class="field">
          <label>التليفون</label>
          <input type="text" wire:model="phone" placeholder="01012345678">
        </div>
        <div class="field">
          <label>واتساب</label>
          <input type="text" wire:model="whatsapp" placeholder="01012345678">
        </div>
      </div>
      <div class="field">
        <label>العنوان</label>
        <input type="text" wire:model="address" placeholder="شارع المدرسة الإعدادية — تيره">
      </div>
      <div class="grid2">
        <div class="field">
          <label>سعر الحصة / الاشتراك</label>
          <input type="text" wire:model="priceNote" placeholder="٥٠ ج / الحصة">
        </div>
        <div class="field">
          <label>المواد (افصل بفاصلة)</label>
          <input type="text" wire:model="tagsText" placeholder="رياضيات، هندسة، إحصاء">
        </div>
      </div>
      <div class="field">
        <label>نبذة</label>
        <textarea wire:model="bio"></textarea>
      </div>
      <div class="grid2">
        <div class="field">
          <label>التقييم</label>
          <input type="number" step="0.1" min="0" max="5" wire:model="rating">
        </div>
        <div class="field">
          <label>عدد التقييمات</label>
          <input type="number" min="0" wire:model="reviews">
        </div>
      </div>
      <label style="display:flex;align-items:center;gap:8px;font-size:12px;font-weight:700;margin-bottom:8px">
        <input type="checkbox" wire:model="accepting" style="width:auto"> يستقبل طلاب جدد
      </label>
      <label style="display:flex;align-items:center;gap:8px;font-size:12px;font-weight:700;margin-bottom:12px">
        <input type="checkbox" wire:model="isActive" style="width:auto"> ظاهر على الموقع
      </label>
      <div class="rowbtns">
        <button class="btn btn-primary" type="submit">حفظ</button>
        @if ($editingId)<button class="btn" type="button" wire:click="resetForm">إلغاء</button>@endif
      </div>
    </form>

    <div class="apanel">
      <div class="asearch" style="display:flex;align-items:center;gap:8px;background:var(--card);border:1px solid var(--line);border-radius:11px;padding:8px 12px;margin-bottom:12px;max-width:340px">
        <svg class="ic" style="width:16px;height:16px;color:var(--muted)"><use href="#i-search"/></svg>
        <input type="search" wire:model.live.debounce.400ms="search" placeholder="ابحث في المدرسين والسناتر…" style="border:none;background:transparent;outline:none;font-family:inherit;font-size:12.5px;font-weight:700">
      </div>
      <table class="atable">
        <thead><tr><th>الاسم</th><th>النوع</th><th>المادة</th><th>التليفون</th><th>الحالة</th><th>إجراءات</th></tr></thead>
        <tbody>
          @forelse ($teachers as $teacher)
            <tr wire:key="t-{{ $teacher->id }}">
              <td><div class="tcell"><span class="tt {{ $teacher->theme }}"><svg class="ic"><use href="#{{ $teacher->icon }}"/></svg></span>{{ $teacher->name }}</div></td>
              <td>{{ $teacher->typeLabel() }}</td>
              <td>{{ $teacher->subject }}</td>
              <td>{{ ar_num($teacher->phone) }}</td>
              <td><span class="pill {{ $teacher->is_active ? 'on' : 'off' }}">{{ $teacher->is_active ? 'ظاهر' : 'مخفي' }}</span></td>
              <td><div class="rowact">
                <button wire:click="edit({{ $teacher->id }})"><svg class="ic"><use href="#i-edit"/></svg></button>
                <button wire:click="toggle({{ $teacher->id }})"><svg class="ic"><use href="#i-eye"/></svg></button>
                <button wire:click="delete({{ $teacher->id }})" wire:confirm="تحذف المدرس؟"><svg class="ic"><use href="#i-trash"/></svg></button>
              </div></td>
            </tr>
          @empty
            <tr><td colspan="6" style="text-align:center;padding:18px;color:var(--muted);font-weight:700">مفيش مدرسين مسجلين.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </main>
</div>
