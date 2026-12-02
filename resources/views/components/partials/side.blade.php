@php
    $items = [
        ['admin.dashboard', 'i-dash', 'لوحة التحكم'],
        ['admin.places', 'i-pin', 'الأماكن والخدمات'],
        ['admin.categories', 'i-grid', 'التصنيفات'],
        ['admin.teachers', 'i-cap', 'المدرسين والسناتر'],
        ['admin.offers', 'i-tag', 'العروض والإعلانات'],
        ['admin.posts', 'i-news', 'أخبار المجتمع'],
        ['admin.drivers', 'i-bus', 'سواقين المواصلات'],
        ['admin.orders', 'i-cart', 'أوردرات السواقين'],
        ['admin.qr', 'i-qr', 'كروت QR'],
        ['admin.about', 'i-landmark', 'صفحة عن القرية'],
        ['admin.martyrs', 'i-heart', 'شهداء القرية'],
        ['admin.messages', 'i-comment', 'طلبات ورسايل'],
        ['admin.reports', 'i-bell', 'تبليغات الأماكن'],
        ['admin.settings', 'i-gear', 'الإعدادات'],
    ];
@endphp
<aside class="side">
  <div class="brand">
    <span style="width:36px;height:36px;border-radius:12px;background:rgba(255,255,255,.16);display:flex;align-items:center;justify-content:center;flex:none">
      <img src="{{ asset('images/logo-icon.svg') }}" width="26" height="26" alt="">
    </span>
    <div class="wm" style="font-size:19px">{{ setting('site.name', 'تيره') }}<small>لوحة تحكم الأدمن</small></div>
  </div>
  <nav class="snav">
    @foreach ($items as [$route, $icon, $label])
      <a class="{{ request()->routeIs($route) ? 'on' : '' }}" href="{{ route($route) }}" wire:navigate>
        <svg class="ic"><use href="#{{ $icon }}"/></svg>{{ $label }}
      </a>
    @endforeach
    <a href="{{ route('home') }}" target="_blank" rel="noopener"><svg class="ic"><use href="#i-eye"/></svg>شوف الموقع</a>
    <form method="POST" action="{{ route('logout') }}" style="margin-top:10px">
      @csrf
      <button type="submit" class="btn btn-sm" style="width:100%;justify-content:center">خروج</button>
    </form>
  </nav>
</aside>
