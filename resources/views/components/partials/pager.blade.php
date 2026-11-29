@if ($paginator->hasPages())
  <div class="pager">
    @if ($paginator->onFirstPage())
      <button type="button" disabled style="opacity:.45">السابق</button>
    @else
      <button type="button" wire:click="previousPage" wire:loading.attr="disabled">السابق</button>
    @endif

    @foreach ($elements as $element)
      @if (is_array($element))
        @foreach ($element as $page => $url)
          <button type="button" class="{{ $page == $paginator->currentPage() ? 'on' : '' }}" wire:click="gotoPage({{ $page }})">{{ ar_num($page) }}</button>
        @endforeach
      @endif
    @endforeach

    @if ($paginator->hasMorePages())
      <button type="button" wire:click="nextPage" wire:loading.attr="disabled">التالي</button>
    @else
      <button type="button" disabled style="opacity:.45">التالي</button>
    @endif
  </div>
@endif
