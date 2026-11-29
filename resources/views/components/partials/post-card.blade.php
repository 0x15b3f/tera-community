@props(['post'])
@php
    $kinds = ['news' => ['k-news', 'i-users', 't-green'], 'lost' => ['k-lost', 'i-search', 't-red'], 'job' => ['k-job', 'i-wrench', 't-blue'], 'facebook' => ['k-fb', 'i-news', 't-purple']];
    [$kindClass, $icon, $theme] = $kinds[$post->kind] ?? $kinds['news'];
@endphp
<div class="post" style="margin-right:0;margin-left:0">
  <span class="kind {{ $kindClass }}">{{ $post->kindLabel() }}</span>
  <div class="pt">
    <div class="av {{ $theme }}"><svg class="ic"><use href="#{{ $icon }}"/></svg></div>
    <div>
      <h3>{{ $post->author }}</h3>
      <span>{{ $post->ago() }}@if($post->source) · {{ $post->source }}@endif</span>
    </div>
  </div>
  <p>{{ $post->body }}</p>
  @if($post->image_path)
    <div class="pimg"><img src="{{ asset('storage/'.ltrim($post->image_path, '/')) }}" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:14px"></div>
  @else
    <div class="pimg"><svg class="ic"><use href="#i-img"/></svg></div>
  @endif
  <div class="pact">
    @if($post->likes > 0)<span><svg class="ic"><use href="#i-like"/></svg>{{ ar_num($post->likes) }}</span>@endif
    <span><svg class="ic"><use href="#i-comment"/></svg>{{ ar_num($post->comments_count) }}</span>
    <span><svg class="ic"><use href="#i-share"/></svg>مشاركة</span>
  </div>
</div>
