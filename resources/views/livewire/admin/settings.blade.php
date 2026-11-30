<div class="admin">
  <x-partials.side />
  <main class="amain">
    <x-partials.atop title="الإعدادات" sub="اسم الموقع، إحداثيات القرية، وحساب الأدمن" />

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
      <h2><svg class="ic"><use href="#i-gear"/></svg>بيانات الموقع</h2>
      <div class="grid2">
        <div class="field">
          <label>اسم القرية / الموقع</label>
          <input type="text" wire:model="values.site.name">
          @error('values.site.name')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label>الوصف تحت الاسم</label>
          <input type="text" wire:model="values.site.tagline">
        </div>
      </div>
      <div class="field">
        <label>عنوان الهيرو</label>
        <input type="text" wire:model="values.site.hero_title">
      </div>
      <div class="field">
        <label>الوصف تحت الهيرو</label>
        <input type="text" wire:model="values.site.hero_sub">
      </div>
      <div class="grid2">
        <div class="field">
          <label>تليفون الموقع</label>
          <input type="text" wire:model="values.site.phone" placeholder="01012345678">
        </div>
        <div class="field">
          <label>واتساب الموقع</label>
          <input type="text" wire:model="values.site.whatsapp" placeholder="01012345678">
        </div>
      </div>
      <div class="grid2">
        <div class="field">
          <label>خط عرض القرية (lat)</label>
          <input type="text" wire:model="values.site.village_lat">
          @error('values.site.village_lat')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label>خط طول القرية (lng)</label>
          <input type="text" wire:model="values.site.village_lng">
        </div>
      </div>
      <div class="field">
        <label>اسم الأدمن في الترحيب</label>
        <input type="text" wire:model="values.admin.greeting_name">
      </div>
      <div class="rowbtns"><button class="btn btn-primary" type="submit">حفظ الإعدادات</button></div>
    </form>

    <form class="adminform" wire:submit="saveAccount">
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
      <h2><svg class="ic"><use href="#i-users"/></svg>حساب الأدمن</h2>
      <div class="grid2">
        <div class="field">
          <label>الاسم</label>
          <input type="text" wire:model="adminName">
        </div>
        <div class="field">
          <label>الإيميل</label>
          <input type="email" wire:model="adminEmail">
          @error('adminEmail')<div class="err">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="field">
        <label>باسورد جديد (سيبه فاضي لو مش عايز تغيّره)</label>
        <input type="password" wire:model="newPassword" autocomplete="new-password">
        @error('newPassword')<div class="err">{{ $message }}</div>@enderror
      </div>
      <div class="rowbtns"><button class="btn btn-primary" type="submit">تحديث الحساب</button></div>
    </form>
  </main>
</div>
