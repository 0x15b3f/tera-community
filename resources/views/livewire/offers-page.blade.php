<div>
  <x-partials.ihead title="العروض والإعلانات" icon="bell" />

  <div class="fbar">
    @foreach ($filters as $key => $label)
      <button class="fchip {{ $filter === $key ? 'on' : '' }}" wire:click="setFilter('{{ $key }}')">{{ $label }}</button>
    @endforeach
  </div>

  <div class="sec" style="padding-top:12px">
    @forelse ($offers as $offer)
      <x-partials.offer-card :offer="$offer" :full="true" />
    @empty
      <x-partials.empty-state text="مفيش عروض شغالة دلوقتي. تابعنا قريب." icon="i-tag" />
    @endforelse
  </div>

  <div class="card" style="margin-top:14px;text-align:center;padding:18px">
    <h2 style="justify-content:center"><svg class="ic"><use href="#i-mega"/></svg>عندك محل أو خدمة؟</h2>
    <p class="body" style="margin-bottom:12px">اعرضها هنا لكل أهالي {{ setting('site.name', 'تيره') }}. الإعلانات المميزة بتظهر في الصفحة الرئيسية.</p>
    <a class="abtn solid" style="padding:10px 22px;font-size:12.5px" href="{{ route('contact', ['type' => 'ad']) }}" wire:navigate><svg class="ic"><use href="#i-phone"/></svg>كلمنا نضيف إعلانك</a>
  </div>

  <x-partials.bnav active="offers" />
</div>
