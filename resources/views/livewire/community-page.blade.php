<div>
  <x-partials.ihead title="مجتمع {{ setting('site.name', 'تيره') }}" icon="search" />

  <div class="fbar">
    @foreach ($filters as $key => $label)
      <button class="fchip {{ $filter === $key ? 'on' : '' }}" wire:click="setFilter('{{ $key }}')">{{ $label }}</button>
    @endforeach
  </div>

  <div class="sec" style="padding-top:12px">
    @forelse ($posts as $post)
      <x-partials.post-card :post="$post" />
    @empty
      <x-partials.empty-state text="مفيش أخبار في القسم ده لسه." icon="i-news" />
    @endforelse
  </div>

  <div class="card" style="text-align:center;padding:18px">
    <p class="body" style="margin-bottom:12px">عندك خبر أو حاجة مفقودة أو وظيفة تنشرها لأهل القرية؟</p>
    <a class="abtn solid" style="padding:10px 22px;font-size:12.5px" href="{{ route('contact', ['type' => 'contact']) }}" wire:navigate><svg class="ic"><use href="#i-plus"/></svg>ابعتلنا الخبر</a>
  </div>

  <x-partials.bnav active="community" />
</div>
