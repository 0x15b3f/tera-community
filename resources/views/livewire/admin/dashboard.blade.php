<div class="admin">
  <x-partials.side />
  <main class="amain">
    <x-partials.atop :title="'أهلاً يا '.setting('admin.greeting_name', 'إسماعيل')" sub="نظرة سريعة على الموقع النهارده" />

    @if ($newMessages > 0)
      <a class="flash" href="{{ route('admin.messages') }}" wire:navigate style="display:block">
        عندك {{ ar_num($newMessages) }} طلب جديد من نموذج «كلمنا». اضغط تشوفهم.
      </a>
    @endif

    @if ($pendingPlaces > 0)
      <a class="flash warn" href="{{ route('admin.places') }}" wire:navigate style="display:block">
        عندك {{ ar_num($pendingPlaces) }} مكان مستني موافقة من أصحاب المحلات. اضغط تشوفهم.
      </a>
    @endif

    @if ($openReports > 0)
      <a class="flash bad" href="{{ route('admin.reports') }}" wire:navigate style="display:block">
        عندك {{ ar_num($openReports) }} تبليغ عن أماكن (رقم غلط أو مكان اتقفل). اضغط تشوفهم.
      </a>
    @endif

    @if ($newOrders > 0)
      <a class="flash warn" href="{{ route('admin.orders') }}" wire:navigate style="display:block">
        عندك {{ ar_num($newOrders) }} أوردر جديد من صفحة السواقين. اضغط تشوفهم.
      </a>
    @endif

    <div class="astats">
      <div class="astat"><div class="ai t-green"><svg class="ic"><use href="#i-pin"/></svg></div><div><b>{{ ar_num($placesCount) }}</b><span>مكان وخدمة مسجلة</span></div></div>
      <div class="astat"><div class="ai t-amber"><svg class="ic"><use href="#i-tag"/></svg></div><div><b>{{ ar_num($offersCount) }}</b><span>عروض نشطة دلوقتي</span></div></div>
      <div class="astat"><div class="ai t-blue"><svg class="ic"><use href="#i-news"/></svg></div><div><b>{{ ar_num($postsCount) }}</b><span>خبر منشور في المجتمع</span></div></div>
      <div class="astat"><div class="ai t-purple"><svg class="ic"><use href="#i-eye"/></svg></div><div><b>{{ ar_num($viewsToday) }}</b><span>زيارة النهارده</span></div></div>
      <div class="astat"><div class="ai t-gray"><svg class="ic"><use href="#i-cart"/></svg></div><div><b>{{ ar_num($newOrders) }}</b><span>أوردر سواقين جديد</span></div></div>
    </div>

    <div class="apanel">
      <div class="ph">
        <h2>أحدث الإضافات</h2>
        <a class="abtn-primary" href="{{ route('admin.places') }}" wire:navigate style="text-decoration:none">
          <svg class="ic"><use href="#i-plus"/></svg>إضافة جديدة
        </a>
      </div>
      <table class="atable">
        <thead><tr><th>المكان</th><th>التصنيف</th><th>التليفون</th><th>الحالة</th><th>آخر تعديل</th><th>إجراءات</th></tr></thead>
        <tbody>
          @foreach ($latestPlaces as $place)
            <tr>
              <td><div class="tcell"><span class="tt {{ $place->theme }}"><svg class="ic"><use href="#{{ $place->icon }}"/></svg></span>{{ $place->name }}</div></td>
              <td>{{ $place->category?->name ?? '—' }}</td>
              <td>{{ ar_num($place->phone) }}</td>
              <td><span class="pill {{ $place->isPending() ? 'new' : ($place->is_active ? 'on' : 'off') }}">{{ $place->reviewLabel() }}</span></td>
              <td>{{ $place->updated_at?->locale('ar')->diffForHumans() }}</td>
              <td>
                <div class="rowact">
                  <a href="{{ route('admin.places') }}" wire:navigate><svg class="ic"><use href="#i-edit"/></svg></a>
                  <a href="{{ route('place', $place->slug) }}" target="_blank" rel="noopener"><svg class="ic"><use href="#i-eye"/></svg></a>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <p style="font-size:11.5px;color:var(--muted);font-weight:700;padding:12px 4px">
      عدد المدرسين والسناتر المسجلين: {{ ar_num($teachersCount) }}
    </p>
  </main>
</div>
