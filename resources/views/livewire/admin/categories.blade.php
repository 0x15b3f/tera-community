<div class="admin">
  <x-partials.side />
  <main class="amain">
    <x-partials.atop title="التصنيفات" sub="ترتيب التصنيفات اللي بتظهر في الرئيسية وصفحة المزيد" />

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
      <h2><svg class="ic"><use href="#i-grid"/></svg>{{ $editingId ? 'تعديل تصنيف' : 'تصنيف جديد' }}</h2>
      <div class="grid2">
        <div class="field">
          <label>الاسم</label>
          <input type="text" wire:model="name" placeholder="مطاعم">
          @error('name')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label>الترتيب</label>
          <input type="number" min="0" wire:model="sortOrder">
        </div>
      </div>
      <div class="field">
        <label>وصف مختصر</label>
        <input type="text" wire:model="tagline" placeholder="أكل بلدي ومشويات">
      </div>
      <div class="grid2">
        <div class="field">
          <label>الأيقونة</label>
          <select wire:model="icon">@foreach ($icons as $i)<option value="{{ $i }}">{{ $i }}</option>@endforeach</select>
        </div>
        <div class="field">
          <label>اللون</label>
          <select wire:model="theme">@foreach ($themes as $t)<option value="{{ $t }}">{{ $t }}</option>@endforeach</select>
        </div>
      </div>
      <div class="rowbtns">
        <button class="btn btn-primary" type="submit">حفظ</button>
        @if ($editingId)<button class="btn" type="button" wire:click="resetForm">إلغاء</button>@endif
      </div>
    </form>

    <div class="apanel">
      <table class="atable">
        <thead><tr><th>التصنيف</th><th>الأماكن</th><th>الترتيب</th><th>الحالة</th><th>إجراءات</th></tr></thead>
        <tbody>
          @foreach ($categories as $category)
            <tr wire:key="cat-{{ $category->id }}">
              <td><div class="tcell"><span class="tt {{ $category->theme }}"><svg class="ic"><use href="#{{ $category->icon }}"/></svg></span>{{ $category->name }}</div></td>
              <td>{{ ar_num($category->places_count) }}</td>
              <td>{{ ar_num($category->sort_order) }}</td>
              <td><span class="pill {{ $category->is_active ? 'on' : 'off' }}">{{ $category->is_active ? 'ظاهر' : 'مخفي' }}</span></td>
              <td><div class="rowact">
                <button wire:click="edit({{ $category->id }})"><svg class="ic"><use href="#i-edit"/></svg></button>
                <button wire:click="toggle({{ $category->id }})"><svg class="ic"><use href="#i-eye"/></svg></button>
                <button wire:click="delete({{ $category->id }})" wire:confirm="تحذف التصنيف؟"><svg class="ic"><use href="#i-trash"/></svg></button>
              </div></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </main>
</div>
