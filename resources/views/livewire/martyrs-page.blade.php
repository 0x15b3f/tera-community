<div>
  <x-partials.ihead title="شهداء {{ setting('site.name', 'تيره') }}" />

  <div class="m-hero">
    <div class="mi"><svg class="ic f"><use href="#i-heart"/></svg></div>
    <h1>رحمهم الله وأسكنهم فسيح جناته</h1>
    <p>{{ setting('martyrs.intro') }}<br>الأسماء والمعلومات تُدار من لوحة التحكم.</p>
  </div>

  <div class="sec">
    @forelse ($martyrs as $martyr)
      <div class="m-card" style="margin-right:0;margin-left:0">
        <div class="ma"><svg class="ic"><use href="#i-star"/></svg></div>
        <div>
          <h3>الشهيد / {{ $martyr->name }}</h3>
          <p>{{ $martyr->affiliation }}@if ($martyr->note) · {{ $martyr->note }}@endif</p>
        </div>
        <span class="yr">{{ ar_num($martyr->year) }}</span>
      </div>
    @empty
      <x-partials.empty-state text="لسه مفيش أسماء مسجلة على الصفحة. لو عندك اسم شهيد من أبناء القرية، ابعتلنا وهنوثّقه بمصدر." icon="i-heart" />
    @endforelse
  </div>

  <div class="card" style="text-align:center;padding:18px">
    <p class="body" style="margin-bottom:12px">لو عندك اسم أو معلومة عن شهيد من أبناء القرية مش موجود هنا، ابعتهالنا ووثّقها بمصدر.</p>
    <a class="abtn solid" style="padding:10px 22px;font-size:12.5px" href="{{ route('contact', ['type' => 'martyr']) }}" wire:navigate><svg class="ic"><use href="#i-heart"/></svg>أضف اسم شهيد</a>
  </div>
</div>
