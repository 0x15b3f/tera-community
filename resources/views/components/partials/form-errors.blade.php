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
