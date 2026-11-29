<div>
  <x-partials.ihead title="كلمنا" icon="phone" />

  @if ($sent)
    <div class="card" style="text-align:center;padding:24px 18px">
      <div class="ai t-green" style="width:48px;height:48px;border-radius:14px;margin:0 auto 10px;display:flex;align-items:center;justify-content:center">
        <svg class="ic"><use href="#i-like"/></svg>
      </div>
      <h2 style="justify-content:center">وصلتنا رسالتك</h2>
      <p class="body">شكراً يا معلم، هنراجعها ونكلمك في أقرب وقت. لو الواتساب ماتفتحش لوحده، اضغط الزرار:</p>
      @if (! empty($waUrl ?? null))
        <a class="abtn solid" style="display:inline-flex;margin-top:10px;background:var(--wa)" href="{{ $waUrl }}" target="_blank" rel="noopener"><svg class="ic" style="width:16px;height:16px"><use href="#i-phone"/></svg>كمّل على واتساب</a><br>
      @endif
      <a class="abtn solid" style="display:inline-flex;margin-top:12px" href="{{ route('home') }}" wire:navigate>رجوع للرئيسية</a>
    </div>
  @else
    <form class="adminform" wire:submit="submit">
      <h2><svg class="ic"><use href="#i-mega"/></svg>ابعتلنا طلبك</h2>

      <div class="field">
        <label for="type">نوع الطلب</label>
        <select id="type" wire:model="type">
          @foreach ($types as $key => $label)
            <option value="{{ $key }}">{{ $label }}</option>
          @endforeach
        </select>
        @error('type') <div class="err">{{ $message }}</div> @enderror
      </div>

      <div class="field">
        <label for="name">الاسم</label>
        <input id="name" type="text" wire:model="name" placeholder="اسمك أو اسم المحل">
        @error('name') <div class="err">{{ $message }}</div> @enderror
      </div>

      <div class="field">
        <label for="phone">رقم الموبايل</label>
        <input id="phone" type="tel" inputmode="tel" wire:model="phone" placeholder="01012345678">
        @error('phone') <div class="err">{{ $message }}</div> @enderror
      </div>

      <div class="field">
        <label for="body">التفاصيل</label>
        <textarea id="body" wire:model="body" placeholder="اكتب تفاصيل المكان أو الخدمة أو المعلومة…"></textarea>
        @error('body') <div class="err">{{ $message }}</div> @enderror
      </div>

      <button class="btn btn-primary" type="submit" wire:loading.attr="disabled">
        <svg class="ic" style="width:16px;height:16px"><use href="#i-phone"/></svg>ابعت الطلب
      </button>
      <p class="sub" style="margin-top:8px">الطلب بيتسجل عندنا وبيتفتح لك واتساب برسالة جاهزة تبعتها لإدارة الموقع.</p>
    </form>
  @endif
</div>
