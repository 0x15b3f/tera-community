<div>
  <x-partials.ihead title="سواقين المواصلات" icon="search" />

  <div class="sec" style="padding-top:12px">
    @forelse ($drivers as $driver)
      <div class="place">
        <div class="thumb t-gray"><svg class="ic"><use href="#i-bus"/></svg></div>
        <div class="info">
          <h3>{{ $driver->name }}</h3>
          <div class="sub">{{ $driver->line }}@if ($driver->note) · {{ $driver->note }}@endif</div>
          <div class="pactions">
            <a class="abtn solid" href="{{ tel_link($driver->phone) }}"><svg class="ic"><use href="#i-phone"/></svg>اتصال</a>
            <a class="abtn wa" href="{{ wa_link($driver->whatsapp ?? $driver->phone) }}" target="_blank" rel="noopener"><svg class="ic"><use href="#i-wa"/></svg>واتساب</a>
            <a class="abtn" href="{{ route('order', $driver) }}" wire:navigate><svg class="ic"><use href="#i-cart"/></svg>اطلب أوردر</a>
          </div>
        </div>
      </div>
    @empty
      <x-partials.empty-state text="مفيش أرقام سواقين مسجلة لسه." icon="i-bus" />
    @endforelse
  </div>
</div>
