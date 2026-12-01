<div>
  <x-partials.ihead title="المزيد" icon="grid" />

  <div class="sec" style="padding-top:10px">
    <div class="sec-head"><h2><svg class="ic"><use href="#i-grid"/></svg>كل التصنيفات</h2></div>
    <div class="cat-grid">
      @foreach ($categories as $category)
        <a class="cat" href="{{ route('category', $category->slug) }}" wire:navigate>
          <div class="ci {{ $category->theme }}"><svg class="ic"><use href="#{{ $category->icon }}"/></svg></div>{{ $category->name }}
        </a>
      @endforeach
    </div>
  </div>

  <div class="sec">
    <div class="sec-head"><h2><svg class="ic"><use href="#i-info"/></svg>صفحات القرية</h2></div>
  </div>
  <div class="more-list">
    <a href="{{ route('teachers') }}" wire:navigate><span class="mi t-purple"><svg class="ic"><use href="#i-cap"/></svg></span>المدرسين والسناتر</a>
    <a href="{{ route('drivers') }}" wire:navigate><span class="mi t-gray"><svg class="ic"><use href="#i-bus"/></svg></span>أرقام السواقين</a>
    <a href="{{ route('about') }}" wire:navigate><span class="mi t-amber"><svg class="ic"><use href="#i-landmark"/></svg></span>عن القرية</a>
    <a href="{{ route('martyrs') }}" wire:navigate><span class="mi t-red"><svg class="ic"><use href="#i-heart"/></svg></span>شهداء القرية</a>
    <a href="{{ route('community') }}" wire:navigate><span class="mi t-teal"><svg class="ic"><use href="#i-news"/></svg></span>مجتمع القرية</a>
    <a href="{{ route('facebook') }}" wire:navigate><span class="mi t-blue"><svg class="ic"><use href="#i-news"/></svg></span>أخبار القرية من فيسبوك</a>
    <a href="{{ route('offers') }}" wire:navigate><span class="mi t-green"><svg class="ic"><use href="#i-tag"/></svg></span>العروض</a>
    <a href="{{ route('add-place') }}" wire:navigate><span class="mi t-green"><svg class="ic"><use href="#i-plus"/></svg></span>أضف مكانك أو خدمتك</a>
    <a href="{{ route('contact') }}" wire:navigate><span class="mi t-blue"><svg class="ic"><use href="#i-phone"/></svg></span>كلمنا</a>
    <a href="#" class="install-btn"><span class="mi t-green"><svg class="ic"><path d="M12 3v12m0 0l-4-4m4 4l4-4M5 19h14"/></svg></span>ثبّت التطبيق على موبايلك</a>
    <a href="#" onclick="teraTheme();return false;"><span class="mi t-gray"><svg class="ic"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg></span>الوضع الداكن / الفاتح</a>
    <a href="{{ route('search') }}" wire:navigate><span class="mi t-brown"><svg class="ic"><use href="#i-search"/></svg></span>بحث</a>
  </div>

</div>
