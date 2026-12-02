<div>
  <x-partials.ihead title="اطلب أوردر" icon="bus" />

  <div class="sec" style="padding-top:8px">
    <div class="place">
      <div class="thumb t-gray"><svg class="ic"><use href="#i-bus"/></svg></div>
      <div class="info">
        <h3>{{ $driver->name }}</h3>
        <div class="sub">{{ $driver->line }}@if ($driver->note) · {{ $driver->note }}@endif</div>
        <div class="pactions">
          <a class="abtn solid" href="{{ tel_link($driver->phone) }}"><svg class="ic"><use href="#i-phone"/></svg>اتصال</a>
          <a class="abtn wa" href="{{ wa_link($driver->whatsapp ?? $driver->phone) }}" target="_blank" rel="noopener"><svg class="ic"><use href="#i-wa"/></svg>واتساب</a>
        </div>
      </div>
    </div>
  </div>

  @if ($sent)
    <div class="card" style="text-align:center;padding:24px 18px">
      <div class="ai t-green" style="width:48px;height:48px;border-radius:14px;margin:0 auto 10px;display:flex;align-items:center;justify-content:center">
        <svg class="ic"><use href="#i-like"/></svg>
      </div>
      <h2 style="justify-content:center">طلبك اتسجل</h2>
      <p class="body">دوس الزرار تحت عشان تبعت الطلب للسواق على واتساب — هو اللي هيوصلك.</p>
      @if ($waUrl)
        <a class="abtn solid" style="display:inline-flex;margin-top:10px;background:var(--wa)" href="{{ $waUrl }}" target="_blank" rel="noopener"><svg class="ic" style="width:16px;height:16px"><use href="#i-wa"/></svg>ابعت الطلب على واتساب</a>
      @endif
      <div style="margin-top:14px">
        <a class="abtn" href="{{ route('drivers') }}" wire:navigate>رجوع للسواقين</a>
      </div>
    </div>
  @else
    <form class="adminform" wire:submit="submit">
      {{-- Hidden from people, filled by bots. --}}
      <div style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden" aria-hidden="true">
        <label for="hp-order">Website</label>
        <input id="hp-order" type="text" wire:model="website" tabindex="-1" autocomplete="off">
      </div>

      <h2><svg class="ic"><use href="#i-cart"/></svg>تفاصيل الطلب</h2>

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

      <div class="field">
        <label for="ordplace">هتطلب من فين؟</label>
        <select id="ordplace" wire:model="place_id">
          <option value="">اختار المكان</option>
          @foreach ($places as $place)
            <option value="{{ $place->id }}">{{ $place->name }}</option>
          @endforeach
        </select>
        @error('place_id') <div class="err">{{ $message }}</div> @enderror
      </div>

      <div class="field">
        <label for="orditems">عايز إيه؟</label>
        <textarea id="orditems" wire:model="items" placeholder="مثال: ٢ كيلو طماطم، علبة لبن، عيش"></textarea>
        @error('items') <div class="err">{{ $message }}</div> @enderror
      </div>

      <div class="grid2">
        <div class="field">
          <label for="ordname">اسمك (اختياري)</label>
          <input id="ordname" type="text" wire:model="customer_name" placeholder="إسماعيل">
          @error('customer_name') <div class="err">{{ $message }}</div> @enderror
        </div>
        <div class="field">
          <label for="ordphone">رقم موبايلك</label>
          <input id="ordphone" type="tel" wire:model="customer_phone" placeholder="01012345678" inputmode="numeric">
          @error('customer_phone') <div class="err">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="field">
        <label for="ordnote">ملاحظة للسواق (اختياري)</label>
        <input id="ordnote" type="text" wire:model="note" placeholder="مثال: الدور الثالث، العمارة اللي جنب الصيدلية">
        @error('note') <div class="err">{{ $message }}</div> @enderror
      </div>

      <button type="submit" class="btn" style="width:100%;justify-content:center" wire:loading.attr="disabled">
        <svg class="ic"><use href="#i-wa"/></svg> ابعت الطلب
      </button>
    </form>
  @endif
</div>
