<div>
  <x-partials.ihead title="أضف مكانك" icon="plus" />

  @if ($sent)
    <div class="card" style="text-align:center;padding:24px 18px">
      <div class="ai t-green" style="width:48px;height:48px;border-radius:14px;margin:0 auto 10px;display:flex;align-items:center;justify-content:center">
        <svg class="ic"><use href="#i-like"/></svg>
      </div>
      <h2 style="justify-content:center">وصلنا طلبك</h2>
      <p class="body">شكراً يا معلم 💜 هنراجع المكان قبل ما ينزل على الموقع، ولو محتاجين حاجة هنكلمك على رقمك.</p>
      @if ($waUrl)
        <a class="abtn solid" style="display:inline-flex;margin-top:10px;background:var(--wa)" href="{{ $waUrl }}" target="_blank" rel="noopener"><svg class="ic" style="width:16px;height:16px"><use href="#i-wa"/></svg>ابعت التفاصيل على واتساب كمان</a>
      @endif
      <div style="margin-top:14px">
        <a class="abtn" href="{{ route('home') }}" wire:navigate>رجوع للرئيسية</a>
      </div>
    </div>
  @else
    <form class="adminform" wire:submit="submit">
      {{-- Hidden from people, filled by bots. --}}
      <div style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden" aria-hidden="true">
        <label for="hp-site">Website</label>
        <input id="hp-site" type="text" wire:model="website" tabindex="-1" autocomplete="off">
      </div>
      <h2><svg class="ic"><use href="#i-plus"/></svg>بيانات المكان</h2>

      @if ($errors->any())
        <div class="flash bad" role="alert">
          <b>الطلب مااتبعتش، راجع الآتي:</b>
          <ul style="margin:6px 18px 0;padding:0">
            @foreach ($errors->all() as $message)
              <li>{{ $message }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div class="grid2">
        <div class="field">
          <label for="pname">اسم المكان</label>
          <input id="pname" type="text" wire:model="name" placeholder="مطعم البركة">
          @error('name') <div class="err">{{ $message }}</div> @enderror
        </div>
        <div class="field">
          <label for="pcat">نوع المكان</label>
          <select id="pcat" wire:model="category_id">
            <option value="">اختار النوع</option>
            @foreach ($categories as $category)
              <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
          </select>
          @error('category_id') <div class="err">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="field">
        <label for="ptag">وصف مختصر (بيظهر جنب الاسم)</label>
        <input id="ptag" type="text" wire:model="tagline" placeholder="مشويات وفراخ">
        @error('tagline') <div class="err">{{ $message }}</div> @enderror
      </div>

      <div class="grid2">
        <div class="field">
          <label for="pphone">التليفون</label>
          <input id="pphone" type="tel" inputmode="tel" wire:model="phone" placeholder="01012345678">
          @error('phone') <div class="err">{{ $message }}</div> @enderror
        </div>
        <div class="field">
          <label for="pwa">واتساب (لو مختلف)</label>
          <input id="pwa" type="tel" inputmode="tel" wire:model="whatsapp" placeholder="01012345678">
          @error('whatsapp') <div class="err">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="field">
        <label for="paddr">العنوان</label>
        <input id="paddr" type="text" wire:model="address" placeholder="الشارع الرئيسي، جنب مسجد النور — تيره">
        @error('address') <div class="err">{{ $message }}</div> @enderror
      </div>

      <div class="field">
        <label for="pdesc">عن المكان</label>
        <textarea id="pdesc" wire:model="description" placeholder="اكتب عن المكان: بتقدم إيه، مواعيدك، وأي حاجة تفيد الناس…"></textarea>
        @error('description') <div class="err">{{ $message }}</div> @enderror
      </div>

      <div class="field">
        <label for="pmaps">الموقع من جوجل ماب (اختياري)</label>
        <input id="pmaps" type="text" wire:model="mapsLink" dir="ltr" placeholder="الصق لينك جوجل ماب هنا">
        @error('mapsLink') <div class="err">{{ $message }}</div> @enderror
        <p class="sub" style="font-size:11.5px;margin-top:4px">افتح مكانك على جوجل ماب، اضغط «مشاركة»، وانسخ اللينك وحطه هنا.</p>
      </div>

      <div class="grid2">
        <div class="field">
          <label for="psub">اسمك</label>
          <input id="psub" type="text" wire:model="submitter_name" placeholder="اسمك">
          @error('submitter_name') <div class="err">{{ $message }}</div> @enderror
        </div>
        <div class="field">
          <label for="psubphone">رقمك</label>
          <input id="psubphone" type="tel" inputmode="tel" wire:model="submitter_phone" placeholder="01012345678">
          @error('submitter_phone') <div class="err">{{ $message }}</div> @enderror
        </div>
      </div>

      <button class="btn btn-primary" type="submit" wire:loading.attr="disabled">
        <svg class="ic" style="width:16px;height:16px"><use href="#i-plus"/></svg>ابعت المكان للمراجعة
      </button>
      <p class="sub" style="margin-top:8px">كل مكان بنراجعه قبل ما ينزل على الموقع، عشان البيانات تفضل صح.</p>
    </form>
  @endif
</div>
