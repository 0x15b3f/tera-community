<div class="admin">
  <x-partials.side />
  <main class="amain">
    <x-partials.atop title="صفحة عن القرية" sub="نص الصفحة، تاريخ القرية، الإنجازات، والأرقام" />

    @if (session('status'))<div class="flash">{{ session('status') }}</div>@endif

    <form class="adminform" wire:submit="saveSettings">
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
      <h2><svg class="ic"><use href="#i-landmark"/></svg>نصوص الصفحة</h2>
      <div class="field">
        <label>مقدمة صفحة «عن القرية»</label>
        <textarea wire:model="intro"></textarea>
      </div>
      <div class="field">
        <label>مقدمة صفحة الشهداء</label>
        <textarea wire:model="martyrsIntro"></textarea>
      </div>
      <div class="rowbtns"><button class="btn btn-primary" type="submit">حفظ النصوص</button></div>
    </form>

    <form class="adminform" wire:submit="saveItem">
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
      <h2><svg class="ic"><use href="#i-edit"/></svg>{{ $editingId ? 'تعديل عنصر' : 'إضافة عنصر للتاريخ أو الإنجازات' }}</h2>
      <div class="grid2">
        <div class="field">
          <label>النوع</label>
          <select wire:model="type">
            <option value="timeline">تاريخ القرية</option>
            <option value="achievement">إنجاز</option>
          </select>
        </div>
        <div class="field">
          <label>العنوان</label>
          <input type="text" wire:model="title" placeholder="أول مدرسة">
          @error('title')<div class="err">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="field">
        <label>النص</label>
        <textarea wire:model="body"></textarea>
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
        @if ($editingId)<button class="btn" type="button" wire:click="resetItem">إلغاء</button>@endif
      </div>
    </form>

    <div class="apanel">
      <div class="ph"><h2>تاريخ القرية</h2></div>
      <table class="atable">
        <thead><tr><th>العنوان</th><th>النص</th><th>إجراءات</th></tr></thead>
        <tbody>
          @foreach ($timeline as $item)
            <tr wire:key="tl-{{ $item->id }}">
              <td>{{ $item->title }}</td>
              <td style="max-width:420px;white-space:normal">{{ \Illuminate\Support\Str::limit($item->body, 90) }}</td>
              <td><div class="rowact">
                <button wire:click="editItem({{ $item->id }})"><svg class="ic"><use href="#i-edit"/></svg></button>
                <button wire:click="deleteItem({{ $item->id }})" wire:confirm="تحذف العنصر؟"><svg class="ic"><use href="#i-trash"/></svg></button>
              </div></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="apanel">
      <div class="ph"><h2>الإنجازات</h2></div>
      <table class="atable">
        <thead><tr><th>العنوان</th><th>النص</th><th>إجراءات</th></tr></thead>
        <tbody>
          @foreach ($achievements as $item)
            <tr wire:key="ac-{{ $item->id }}">
              <td>{{ $item->title }}</td>
              <td style="max-width:420px;white-space:normal">{{ \Illuminate\Support\Str::limit($item->body, 90) }}</td>
              <td><div class="rowact">
                <button wire:click="editItem({{ $item->id }})"><svg class="ic"><use href="#i-edit"/></svg></button>
                <button wire:click="deleteItem({{ $item->id }})" wire:confirm="تحذف العنصر؟"><svg class="ic"><use href="#i-trash"/></svg></button>
              </div></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <form class="adminform" wire:submit="saveStat">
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
      <h2><svg class="ic"><use href="#i-star"/></svg>{{ $statId ? 'تعديل رقم' : 'إضافة رقم للصفحة' }}</h2>
      <div class="grid2">
        <div class="field">
          <label>الاسم</label>
          <input type="text" wire:model="statLabel" placeholder="نسمة">
          @error('statLabel')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label>القيمة</label>
          <input type="text" wire:model="statValue" placeholder="+١٥ ألف">
          @error('statValue')<div class="err">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="rowbtns"><button class="btn btn-primary" type="submit">حفظ الرقم</button></div>
    </form>

    <div class="apanel">
      <table class="atable">
        <thead><tr><th>الرقم</th><th>الاسم</th><th>إجراءات</th></tr></thead>
        <tbody>
          @foreach ($stats as $stat)
            <tr wire:key="st-{{ $stat->id }}">
              <td>{{ $stat->value }}</td>
              <td>{{ $stat->label }}</td>
              <td><div class="rowact">
                <button wire:click="editStat({{ $stat->id }})"><svg class="ic"><use href="#i-edit"/></svg></button>
                <button wire:click="deleteStat({{ $stat->id }})" wire:confirm="تحذف الرقم؟"><svg class="ic"><use href="#i-trash"/></svg></button>
              </div></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </main>
</div>
