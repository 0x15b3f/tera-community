<div class="admin">
  <x-partials.side />
  <main class="amain">
    <x-partials.atop title="الأماكن والخدمات" sub="كل مطعم، عيادة، صيدلية، محل أو خدمة في القرية" />

    @if (session('status'))
      <div class="flash">{{ session('status') }}</div>
    @endif

    @if ($pendingCount > 0)
      <div class="flash" style="background:#FFF6E0;border-color:#F3DFAE;color:#8A5B12">
        عندك {{ ar_num($pendingCount) }} مكان مستني موافقة (معلّمين «قيد المراجعة» تحت). راجعهم ووافق أو ارفض.
      </div>
    @endif

    <div class="apanel">
      <div class="ph">
        <div class="asearch" style="display:flex;align-items:center;gap:8px;background:#FCFBF7;border:1px solid var(--line);border-radius:11px;padding:8px 12px">
          <svg class="ic" style="width:16px;height:16px;color:var(--muted)"><use href="#i-search"/></svg>
          <input type="search" wire:model.live.debounce.400ms="search" placeholder="ابحث بالاسم أو التصنيف…" style="border:none;background:transparent;outline:none;font-family:inherit;font-size:12.5px;font-weight:700">
        </div>
        <button class="abtn-primary" wire:click="create"><svg class="ic"><use href="#i-plus"/></svg>مكان جديد</button>
      </div>

      @if ($showForm)
        <form class="adminform" style="margin:0 0 14px" wire:submit="save">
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
          <h2><svg class="ic"><use href="#i-{{ $editingId ? 'edit' : 'plus' }}"/></svg>{{ $editingId ? 'تعديل مكان' : 'مكان جديد' }}</h2>

          <div class="grid2">
            <div class="field">
              <label>الاسم</label>
              <input type="text" wire:model="form.name" placeholder="مطعم البركة">
              @error('form.name') <div class="err">{{ $message }}</div> @enderror
            </div>
            <div class="field">
              <label>التصنيف</label>
              <select wire:model="form.category_id">
                <option value="">اختار التصنيف</option>
                @foreach ($categories as $category)
                  <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
              </select>
              @error('form.category_id') <div class="err">{{ $message }}</div> @enderror
            </div>
          </div>

          <div class="field">
            <label>وصف مختصر (بيظهر جنب الاسم)</label>
            <input type="text" wire:model="form.tagline" placeholder="مشويات وفراخ">
          </div>

          <div class="field">
            <label>الوصف الكامل</label>
            <textarea wire:model="form.description" placeholder="اكتب عن المكان…"></textarea>
          </div>

          <div class="grid2">
            <div class="field">
              <label>التليفون</label>
              <input type="text" wire:model="form.phone" placeholder="01012345678">
            </div>
            <div class="field">
              <label>واتساب</label>
              <input type="text" wire:model="form.whatsapp" placeholder="01012345678">
            </div>
          </div>

          <div class="field">
            <label>العنوان</label>
            <input type="text" wire:model="form.address" placeholder="الشارع الرئيسي، جنب مسجد النور — تيره">
          </div>

          <div class="field">
            <label>الموقع من لينك جوجل ماب (اختياري)</label>
            <input type="text" wire:model="mapsLink" wire:change="applyMapsLink" dir="ltr" placeholder="الصق لينك جوجل ماب أو 31.09, 31.24">
            <button type="button" class="btn" wire:click="applyMapsLink" style="margin-top:6px">استخراج الإحداثيات</button>
            @if ($mapsMessage)<div class="{{ $mapsOk ? '' : 'err' }}" style="font-size:12px;margin-top:4px;{{ $mapsOk ? 'color:#1F7A4D;font-weight:700' : '' }}">{{ $mapsMessage }}</div>@endif
          </div>

          <div class="grid2">
            <div class="field">
              <label>خط العرض (lat)</label>
              <input type="text" wire:model="form.lat" placeholder="30.0444">
            </div>
            <div class="field">
              <label>خط الطول (lng)</label>
              <input type="text" wire:model="form.lng" placeholder="31.2357">
            </div>
          </div>

          <div class="grid2">
            <div class="field">
              <label>التقييم (0 - 5)</label>
              <input type="number" step="0.1" min="0" max="5" wire:model="form.rating">
            </div>
            <div class="field">
              <label>عدد التقييمات</label>
              <input type="number" min="0" wire:model="form.reviews_count">
            </div>
          </div>

          <div class="grid2">
            <div class="field">
              <label>الأيقونة</label>
              <select wire:model="form.icon">
                @foreach ($icons as $icon)
                  <option value="{{ $icon }}">{{ $icon }}</option>
                @endforeach
              </select>
            </div>
            <div class="field">
              <label>اللون</label>
              <select wire:model="form.theme">
                @foreach ($themes as $theme)
                  <option value="{{ $theme }}">{{ $theme }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="field">
            <label>الخدمات (افصل بينهم بفاصلة)</label>
            <input type="text" wire:model="tagsText" placeholder="مشويات، توصيل، وجبات عائلية">
          </div>

          <div class="grid2">
            <div class="field">
              <label>يفتح الساعة</label>
              <input type="time" wire:model="opensAt" @disabled($alwaysOpen)>
            </div>
            <div class="field">
              <label>يقفل الساعة</label>
              <input type="time" wire:model="closesAt" @disabled($alwaysOpen)>
            </div>
          </div>

          <label style="display:flex;align-items:center;gap:8px;font-size:12px;font-weight:700;margin-bottom:8px">
            <input type="checkbox" wire:model="alwaysOpen" style="width:auto"> مفتوح ٢٤ ساعة
          </label>
          <label style="display:flex;align-items:center;gap:8px;font-size:12px;font-weight:700;margin-bottom:8px">
            <input type="checkbox" wire:model="closedFriday" style="width:auto"> مقفول يوم الجمعة
          </label>
          <label style="display:flex;align-items:center;gap:8px;font-size:12px;font-weight:700;margin-bottom:8px">
            <input type="checkbox" wire:model="form.is_featured" style="width:auto"> مكان مميز (يظهر في المقدمة)
          </label>
          <label style="display:flex;align-items:center;gap:8px;font-size:12px;font-weight:700;margin-bottom:12px">
            <input type="checkbox" wire:model="form.is_active" style="width:auto"> ظاهر على الموقع
          </label>

          <div class="rowbtns">
            <button class="btn btn-primary" type="submit"><svg class="ic" style="width:15px;height:15px"><use href="#i-edit"/></svg>حفظ</button>
            <button class="btn" type="button" wire:click="$set('showForm', false)">إلغاء</button>
          </div>
        </form>
      @endif

      <table class="atable">
        <thead><tr><th>المكان</th><th>التصنيف</th><th>التليفون</th><th>الحالة</th><th>آخر تعديل</th><th>إجراءات</th></tr></thead>
        <tbody>
          @forelse ($places as $place)
            <tr wire:key="place-{{ $place->id }}">
              <td><div class="tcell"><span class="tt {{ $place->theme }}"><svg class="ic"><use href="#{{ $place->icon }}"/></svg></span>{{ $place->name }}</div></td>
              <td>{{ $place->category?->name ?? '—' }}</td>
              <td>{{ ar_num($place->phone) }}</td>
              <td>
                <span class="pill {{ $place->isPending() ? 'new' : ($place->is_active ? 'on' : 'off') }}">{{ $place->reviewLabel() }}</span>
                @if ($place->isPending() && $place->submitter_name)
                  <div class="sub" style="font-size:10.5px;margin-top:3px">{{ $place->submitter_name }} · {{ ar_num($place->submitter_phone) }}</div>
                @endif
              </td>
              <td>{{ $place->updated_at?->locale('ar')->diffForHumans() }}</td>
              <td>
                <div class="rowact">
                  @if ($place->isPending())
                    <button wire:click="approve({{ $place->id }})" title="موافقة ونشر" style="color:#1F7A4D;border-color:#CBEEDB"><svg class="ic"><use href="#i-like"/></svg></button>
                    <button wire:click="reject({{ $place->id }})" title="رفض" style="color:#B03030;border-color:#F3C9C9"><svg class="ic"><use href="#i-trash"/></svg></button>
                  @endif
                  <button wire:click="edit({{ $place->id }})" title="تعديل"><svg class="ic"><use href="#i-edit"/></svg></button>
                  <button wire:click="toggle({{ $place->id }})" title="إظهار/إخفاء"><svg class="ic"><use href="#i-eye"/></svg></button>
                  <button wire:click="delete({{ $place->id }})" wire:confirm="متأكد إنك عايز تحذف {{ $place->name }}؟" title="حذف"><svg class="ic"><use href="#i-trash"/></svg></button>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" style="text-align:center;padding:18px;color:var(--muted);font-weight:700">مفيش نتايج.</td></tr>
          @endforelse
        </tbody>
      </table>

      <div style="padding-top:10px">{{ $places->links('components.partials.pager') }}</div>
    </div>
  </main>
</div>
