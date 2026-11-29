<div>
  <x-partials.ihead :title="$category->name" icon="search" />

  <div class="fbar">
    <button class="fchip {{ $filter === 'all' ? 'on' : '' }}" wire:click="setFilter('all')">الكل ({{ ar_num($total) }})</button>
    <button class="fchip {{ $filter === 'open' ? 'on' : '' }}" wire:click="setFilter('open')">مفتوح دلوقتي</button>
    <button class="fchip {{ $filter === 'rated' ? 'on' : '' }}" wire:click="setFilter('rated')">الأعلى تقييماً</button>
  </div>

  <div class="sec" style="padding-top:12px">
    <div class="fbar" style="padding:0 0 10px">
      <input class="fchip" style="flex:1;min-width:0;text-align:right" type="search" wire:model.live.debounce.400ms="q" placeholder="دوّر جوه {{ $category->name }}…" aria-label="بحث في التصنيف">
    </div>

    @forelse ($places as $place)
      <x-partials.place-card :place="$place" />
    @empty
      <x-partials.empty-state text="مفيش نتايج هنا دلوقتي. جرّب تشيل الفلتر أو تغيّر كلمة البحث." />
    @endforelse
  </div>

  <x-partials.bnav active="more" />
</div>
