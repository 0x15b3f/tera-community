<div class="admin">
  <x-partials.side />
  <main class="amain">
    <x-partials.atop title="أخبار المجتمع" sub="الأخبار والمفقودات والوظائف" />

    @if (session('status'))<div class="flash">{{ session('status') }}</div>@endif

    <form class="adminform" wire:submit="save">
      @if ($errors->any())
        <div class="flash" style="background:#FBE3E3;color:#B03030;border-color:#F3C9C9" role="alert">
          <b>الحفظ مااتعملش، راجع الآتي:</b>
          <ul style="margin:6px 18px 0;padding:0">
            @foreach ($errors->all() as $message)
              <li>{{ $message }}</li>
            @endforeach
          </ul>
        </div>
      @endif
      <h2><svg class="ic"><use href="#i-news"/></svg>{{ $editingId ? 'تعديل خبر' : 'خبر جديد' }}</h2>
      <div class="grid2">
        <div class="field">
          <label>العنوان</label>
          <input type="text" wire:model="title">
          @error('title')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label>النوع</label>
          <select wire:model="kind">
            @foreach ($kinds as $key => $label)
              <option value="{{ $key }}">{{ $label }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <div class="grid2">
        <div class="field">
          <label>الناشر</label>
          <input type="text" wire:model="author">
        </div>
        <div class="field">
          <label>المصدر</label>
          <input type="text" wire:model="source" placeholder="منقول من فيسبوك">
        </div>
      </div>
      <div class="field">
        <label>النص</label>
        <textarea wire:model="body"></textarea>
        @error('body')<div class="err">{{ $message }}</div>@enderror
      </div>
      <div class="grid2">
        <div class="field">
          <label>لايكات</label>
          <input type="number" min="0" wire:model="likes">
        </div>
        <div class="field">
          <label>تعليقات</label>
          <input type="number" min="0" wire:model="comments">
        </div>
      </div>
      <div class="field">
        <label>صورة (اختياري)</label>
        <input type="file" wire:model="image" accept="image/*">
        @error('image')<div class="err">{{ $message }}</div>@enderror
        <div wire:loading wire:target="image" style="font-size:11.5px;color:var(--muted);font-weight:700">بيتم رفع الصورة…</div>
      </div>
      <label style="display:flex;align-items:center;gap:8px;font-size:12px;font-weight:700;margin-bottom:12px">
        <input type="checkbox" wire:model="isPublished" style="width:auto"> منشور
      </label>
      <div class="rowbtns">
        <button class="btn btn-primary" type="submit">حفظ</button>
        @if ($editingId)<button class="btn" type="button" wire:click="resetForm">إلغاء</button>@endif
      </div>
    </form>

    <div class="apanel">
      <table class="atable">
        <thead><tr><th>الخبر</th><th>النوع</th><th>الناشر</th><th>التاريخ</th><th>الحالة</th><th>إجراءات</th></tr></thead>
        <tbody>
          @forelse ($posts as $post)
            <tr wire:key="p-{{ $post->id }}">
              <td><div class="tcell">{{ $post->title }}</div></td>
              <td>{{ $post->kindLabel() }}</td>
              <td>{{ $post->author }}</td>
              <td>{{ $post->published_at?->locale('ar')->diffForHumans() }}</td>
              <td><span class="pill {{ $post->is_published ? 'on' : 'off' }}">{{ $post->is_published ? 'منشور' : 'مخفي' }}</span></td>
              <td><div class="rowact">
                <button wire:click="edit({{ $post->id }})"><svg class="ic"><use href="#i-edit"/></svg></button>
                <button wire:click="toggle({{ $post->id }})"><svg class="ic"><use href="#i-eye"/></svg></button>
                <button wire:click="delete({{ $post->id }})" wire:confirm="تحذف الخبر؟"><svg class="ic"><use href="#i-trash"/></svg></button>
              </div></td>
            </tr>
          @empty
            <tr><td colspan="6" style="text-align:center;padding:18px;color:var(--muted);font-weight:700">مفيش أخبار.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </main>
</div>
