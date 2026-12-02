<style>
  @media (max-width:760px){
    .orders-tbl thead{display:none}
    .orders-tbl tbody tr{display:block;padding:12px;border-bottom:1px solid #EFEAE0}
    .orders-tbl tbody td{display:block;width:auto!important;padding:0 0 5px!important;border:0}
    .orders-tbl tbody td.os{display:inline-block;padding:0 0 0 8px!important}
    .orders-tbl tbody td.oa{display:inline-block;padding:0!important}
    .orders-tbl tbody td.oc,.orders-tbl tbody td.oo{white-space:normal!important}
  }
</style>
<div class="admin">
  <x-partials.side />
  <main class="amain">
    <x-partials.atop title="أوردرات السواقين" sub="طلبات الناس من المحلات — بتوصل من صفحة السواقين" />

    @if (session('status'))<div class="flash">{{ session('status') }}</div>@endif

    <div class="fbar" style="padding:8px 0 12px">
      <button class="fchip {{ $filter === 'new' ? 'on' : '' }}" wire:click="setFilter('new')">جديد ({{ ar_num($newCount) }})</button>
      <button class="fchip {{ $filter === 'done' ? 'on' : '' }}" wire:click="setFilter('done')">اتنفذ</button>
      <button class="fchip {{ $filter === 'cancelled' ? 'on' : '' }}" wire:click="setFilter('cancelled')">ملغي</button>
      <button class="fchip {{ $filter === 'all' ? 'on' : '' }}" wire:click="setFilter('all')">الكل</button>
    </div>

    <div class="apanel" style="overflow-x:auto">
      <table class="atable orders-tbl" style="table-layout:fixed;width:100%">
        <thead><tr><th style="width:20%">المكان</th><th style="width:36%">الطلب</th><th style="width:14%">العميل</th><th style="width:10%">الحالة</th><th style="width:120px">إجراءات</th></tr></thead>
        <tbody>
          @forelse ($orders as $order)
            <tr wire:key="ord-{{ $order->id }}">
              <td class="op">
                <div class="sub" style="font-size:10.5px;margin-bottom:2px">{{ $order->created_at?->locale('ar')->diffForHumans() }}</div>
                @if ($order->place)
                  <a href="{{ route('place', $order->place->slug) }}" target="_blank" rel="noopener" style="color:inherit;font-weight:800;text-decoration:none">{{ $order->place->name }}</a>
                @else
                  <span style="font-weight:800">{{ $order->place_name ?: 'مكان محذوف' }}</span>
                @endif
                <div class="sub" style="font-size:10.5px">السواق: {{ $order->driver?->name ?? 'محذوف' }}</div>
              </td>
              <td class="oo" style="white-space:normal;word-break:break-word">
                {{ $order->items }}
                @if ($order->note)<div class="sub" style="font-size:10.5px">{{ $order->note }}</div>@endif
              </td>
              <td class="oc">
                {{ $order->customer_name ?: 'بدون اسم' }}
                <div class="sub" style="font-size:10.5px">
                  @if (wa_link($order->customer_phone))
                    <a href="{{ wa_link($order->customer_phone) }}" target="_blank" rel="noopener" style="color:inherit" dir="ltr">{{ ar_num($order->customer_phone) }}</a>
                  @else
                    <span dir="ltr">{{ ar_num($order->customer_phone) }}</span>
                  @endif
                </div>
              </td>
              <td class="os"><span class="pill {{ $order->status === 'new' ? 'new' : ($order->status === 'done' ? 'on' : 'off') }}">{{ $order->statusLabel() }}</span></td>
              <td class="oa"><div class="rowact">
                @if ($order->status !== 'done')
                  <button wire:click="mark({{ $order->id }})" title="اتنفذ" style="color:#1F7A4D;border-color:#CBEEDB"><svg class="ic"><use href="#i-like"/></svg></button>
                @endif
                @if ($order->status === 'new')
                  <button wire:click="cancel({{ $order->id }})" title="إلغاء" wire:confirm="تلغي الأوردر ده؟"><svg class="ic"><use href="#i-trash"/></svg></button>
                @else
                  <button wire:click="reopen({{ $order->id }})" title="رجّعه جديد"><svg class="ic"><use href="#i-edit"/></svg></button>
                @endif
                @if ($order->driver)
                  <a href="{{ wa_link($order->driver->whatsapp ?? $order->driver->phone, $order->waText()) }}" target="_blank" rel="noopener" title="ابعت للسواق على واتساب"><svg class="ic"><use href="#i-wa"/></svg></a>
                @endif
                <button wire:click="delete({{ $order->id }})" wire:confirm="تحذف الأوردر؟"><svg class="ic"><use href="#i-trash"/></svg></button>
              </div></td>
            </tr>
          @empty
            <tr><td colspan="5" style="text-align:center;padding:18px;color:var(--muted);font-weight:700">مفيش أوردرات في القسم ده.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </main>
</div>
