<div class="login-wrap">
  <form class="login-card" wire:submit="login">
    <div class="brand">
      <img src="{{ asset('images/logo-icon.svg') }}" width="40" height="40" alt="">
      <div class="wm">{{ setting('site.name', 'تيره') }}<small>لوحة تحكم الأدمن</small></div>
    </div>
    <h1>تسجيل الدخول</h1>
    <p class="hint">الأدمن بس اللي يقدر يدخل هنا ويضيف الأماكن.</p>

    <div class="field">
      <label for="email">الإيميل</label>
      <input id="email" type="email" wire:model="email" autocomplete="username" placeholder="admin@tera.local">
      @error('email') <div class="err">{{ $message }}</div> @enderror
    </div>

    <div class="field">
      <label for="password">الباسورد</label>
      <input id="password" type="password" wire:model="password" autocomplete="current-password">
      @error('password') <div class="err">{{ $message }}</div> @enderror
    </div>

    <label style="display:flex;align-items:center;gap:8px;font-size:12px;font-weight:700;color:var(--muted);margin-bottom:14px">
      <input type="checkbox" wire:model="remember" style="width:auto"> افتكرني
    </label>

    <button class="btn btn-primary" type="submit" style="width:100%;justify-content:center" wire:loading.attr="disabled">
      دخول
    </button>

    <div style="display:flex;justify-content:center;margin-top:12px">
      <button type="button" class="themetog" onclick="teraTheme()" title="الوضع الداكن / الفاتح" aria-label="الوضع الداكن أو الفاتح">
        <svg class="ic"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
      </button>
    </div>

    <p class="hint" style="margin:14px 0 0;text-align:center">
      <a href="{{ route('home') }}" style="color:var(--green);font-weight:800">رجوع للموقع</a>
    </p>
  </form>
</div>
