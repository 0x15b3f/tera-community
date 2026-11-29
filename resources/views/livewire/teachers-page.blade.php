<div>
  <x-partials.ihead title="المدرسين وسناتر الدروس" icon="search" />

  <div class="fbar">
    <span class="flabel">النوع:</span>
    <button class="fchip {{ $type === 'all' ? 'on' : '' }}" wire:click="setType('all')">الكل</button>
    <button class="fchip {{ $type === 'private' ? 'on' : '' }}" wire:click="setType('private')">مدرس خصوصي</button>
    <button class="fchip {{ $type === 'center' ? 'on' : '' }}" wire:click="setType('center')">سنتر دروس</button>
  </div>
  <div class="fbar">
    <span class="flabel">المادة:</span>
    @foreach ($subjects as $key => $label)
      <button class="fchip {{ $subject === $key ? 'on' : '' }}" wire:click="setSubject('{{ $key }}')">{{ $label }}</button>
    @endforeach
  </div>
  <div class="fbar">
    <span class="flabel">المرحلة:</span>
    @foreach ($stages as $key => $label)
      <button class="fchip {{ $stage === $key ? 'on' : '' }}" wire:click="setStage('{{ $key }}')">{{ $label }}</button>
    @endforeach
  </div>

  <div class="sec">
    @forelse ($teachers as $teacher)
      <div class="place">
        <div class="thumb {{ $teacher->theme }}"><svg class="ic"><use href="#{{ $teacher->icon }}"/></svg></div>
        <div class="info">
          <h3>
            <a href="{{ route('teacher', $teacher->slug) }}" wire:navigate style="color:inherit">{{ $teacher->name }}</a>
            <span class="ttype {{ $teacher->typeClass() }}">{{ $teacher->typeLabel() }}</span>
          </h3>
          <div class="sub">{{ $teacher->subject }} · {{ $teacher->stages }} · <span class="rate"><svg class="ic f"><use href="#i-star"/></svg>{{ ar_num(number_format((float) $teacher->rating, 1, '.', '')) }}</span></div>
          @if ($teacher->slots->isNotEmpty() || $teacher->price_note)
            <div class="sub" style="margin-top:6px">
              <svg class="ic"><use href="#i-clock"/></svg>
              {{ $teacher->slots->map(fn ($slot) => day_name($slot->day_of_week))->unique()->implode(' و') }}
              @if ($teacher->price_note) · <span class="price">{{ $teacher->price_note }}</span>@endif
            </div>
          @endif
          <div class="pactions">
            <a class="abtn solid" href="{{ tel_link($teacher->phone) }}"><svg class="ic"><use href="#i-phone"/></svg>اتصال</a>
            <a class="abtn wa" href="{{ wa_link($teacher->whatsapp ?? $teacher->phone) }}" target="_blank" rel="noopener"><svg class="ic"><use href="#i-wa"/></svg>واتساب</a>
          </div>
        </div>
      </div>
    @empty
      <x-partials.empty-state text="مفيش مدرسين مطابقين للفلتر ده. جرّب تشيل فلتر أو تغيّره." icon="i-cap" />
    @endforelse
  </div>
</div>
