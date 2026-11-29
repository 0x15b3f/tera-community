@props(['active' => 'home'])
<div class="bnav">
  <a class="bi {{ $active === 'home' ? 'on' : '' }}" href="{{ route('home') }}" wire:navigate><span class="icwrap"><svg class="ic"><use href="#i-home"/></svg></span>الرئيسية</a>
  <a class="bi {{ $active === 'nearby' ? 'on' : '' }}" href="{{ route('nearby') }}" wire:navigate><span class="icwrap"><svg class="ic"><use href="#i-pin"/></svg></span>حواليك</a>
  <a class="bi {{ $active === 'offers' ? 'on' : '' }}" href="{{ route('offers') }}" wire:navigate><span class="icwrap"><svg class="ic"><use href="#i-tag"/></svg></span>العروض</a>
  <a class="bi {{ $active === 'community' ? 'on' : '' }}" href="{{ route('community') }}" wire:navigate><span class="icwrap"><svg class="ic"><use href="#i-users"/></svg></span>المجتمع</a>
  <a class="bi {{ $active === 'more' ? 'on' : '' }}" href="{{ route('more') }}" wire:navigate><span class="icwrap"><svg class="ic"><use href="#i-grid"/></svg></span>المزيد</a>
</div>
