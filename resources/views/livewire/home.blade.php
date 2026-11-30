<div>
    <div class="appbar">
      <div class="brand">
        <img src="{{ asset('images/logo-icon.svg') }}" width="36" height="36" alt="شعار تيره">
        <div class="wm">{{ setting('site.name', 'تيره') }}<small>{{ setting('site.tagline', 'دليل خدمات القرية') }}</small></div>
      </div>
      <div class="grow"></div>
      <a class="loc-chip" href="{{ route('nearby') }}" wire:navigate><svg class="ic"><use href="#i-pin"/></svg>قرية {{ setting('site.name', 'تيره') }}</a>
      <button type="button" class="round-btn install-btn" aria-label="ثبّت التطبيق"><svg class="ic"><path d="M12 3v12m0 0l-4-4m4 4l4-4M5 19h14"/></svg></button>
      <button type="button" class="round-btn theme-btn" onclick="teraTheme()" aria-label="الوضع الداكن"><svg class="ic"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg></button>
      <a class="round-btn" href="{{ route('community') }}" wire:navigate aria-label="أخبار المجتمع"><svg class="ic"><use href="#i-bell"/></svg><span class="dot"></span></a>
    </div>

    <div class="hero">
      <h1>{{ setting('site.hero_title') }}</h1>
      <p>{{ str_replace('١٥٠', ar_num($placesCount), setting('site.hero_sub')) }}</p>
      <form class="search search-form" action="{{ route('search') }}" method="GET" role="search">
        <svg class="ic"><use href="#i-search"/></svg>
        <input type="search" name="q" value="{{ request('q') }}" placeholder="دوّر على مطعم، دكتور، مدرس، محل موبايل…" aria-label="بحث">
      </form>
      <div class="chips">
        <a class="chip" href="{{ route('nearby') }}" wire:navigate><svg class="ic"><use href="#i-target"/></svg>الأقرب لي</a>
        <a class="chip" href="{{ route('nearby', ['open' => 1]) }}" wire:navigate><svg class="ic"><use href="#i-clock"/></svg>مفتوح دلوقتي</a>
        <a class="chip" href="{{ route('offers') }}" wire:navigate><svg class="ic"><use href="#i-tag"/></svg>عروض النهارده</a>
      </div>
    </div>

    <div class="sec">
      <div class="sec-head">
        <h2><svg class="ic"><use href="#i-grid"/></svg>التصنيفات</h2>
        <a href="{{ route('more') }}" wire:navigate>عرض الكل<svg class="ic"><use href="#i-chev"/></svg></a>
      </div>
      <div class="cat-grid">
        @foreach ($categories as $category)
          <a class="cat" href="{{ route('category', $category->slug) }}" wire:navigate>
            <div class="ci {{ $category->theme }}"><svg class="ic"><use href="#{{ $category->icon }}"/></svg></div>{{ $category->name }}
          </a>
        @endforeach
      </div>
    </div>

    @if ($offers->isNotEmpty())
      <div class="sec">
        <div class="sec-head">
          <h2><svg class="ic"><use href="#i-tag"/></svg>عروض وإعلانات</h2>
          <a href="{{ route('offers') }}" wire:navigate>كل العروض<svg class="ic"><use href="#i-chev"/></svg></a>
        </div>
        <div class="hscroll" x-data="{ t: null }"
             x-init="t = setInterval(() => { const e = $el; if (e.scrollWidth <= e.clientWidth + 4) return; const rtl = getComputedStyle(e).direction === 'rtl'; const card = (e.firstElementChild?.offsetWidth || 225) + 10; const atEnd = Math.abs(e.scrollLeft) + e.clientWidth >= e.scrollWidth - 6; atEnd ? e.scrollTo({ left: 0, behavior: 'smooth' }) : e.scrollBy({ left: rtl ? -card : card, behavior: 'smooth' }); }, 4000)"
             x-on:pointerdown="clearInterval(t)" x-on:touchstart.passive="clearInterval(t)">
          @foreach ($offers as $offer)
            <x-partials.offer-card :offer="$offer" />
          @endforeach
        </div>
      </div>
    @endif

    <div class="sec">
      <div class="sec-head">
        <h2><svg class="ic"><use href="#i-target"/></svg>الأقرب ليك</h2>
        <a href="{{ route('nearby') }}" wire:navigate>الخريطة<svg class="ic"><use href="#i-chev"/></svg></a>
      </div>
      @foreach ($nearby as $place)
        <x-partials.place-card :place="$place" :actions="false" />
      @endforeach
    </div>

    @if ($latestPost)
      <div class="sec">
        <div class="sec-head">
          <h2><svg class="ic"><use href="#i-news"/></svg>آخر أخبار المجتمع</h2>
          <a href="{{ route('community') }}" wire:navigate>المجتمع<svg class="ic"><use href="#i-chev"/></svg></a>
        </div>
        <a class="news-card" href="{{ route('community') }}" wire:navigate style="display:flex">
          <div class="ni t-green"><svg class="ic"><use href="#i-users"/></svg></div>
          <div><h3>{{ $latestPost->title }}</h3><p>{{ $latestPost->source ? $latestPost->source.' · ' : '' }}{{ $latestPost->ago() }}</p></div>
        </a>
      </div>
    @endif

    <a class="vbanner" href="{{ route('facebook') }}" wire:navigate style="display:flex;margin-bottom:0">
      <div class="vi"><svg class="ic" style="color:var(--amber)"><use href="#i-news"/></svg></div>
      <div><h3>أخبار القرية من فيسبوك</h3><p>آخر منشورات صفحات تيره الرسمية، جوه التطبيق</p></div>
    </a>

    <a class="vbanner" href="{{ route('about') }}" wire:navigate style="display:flex">
      <div class="vi"><svg class="ic" style="color:var(--amber)"><use href="#i-landmark"/></svg></div>
      <div><h3>اعرف أكتر عن {{ setting('site.name', 'تيره') }}</h3><p>تاريخ القرية، إنجازاتها، وصفحة وفاء لشهدائها</p></div>
    </a>

</div>
