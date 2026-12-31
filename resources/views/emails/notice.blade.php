<div style="background:#f4f6f8;padding:32px 12px;font-family:Barlow,Arial,sans-serif;color:#14202b">
  <div style="max-width:560px;margin:auto;background:#fff;border-radius:12px;overflow:hidden">
    <div style="background:#14202b;color:#fff;padding:22px 28px;font-size:22px;font-weight:700"><span style="color:#f0a30f">&#9673;</span> Equipment</div>
    <div style="padding:30px 28px;line-height:1.6">
      <h1 style="font-size:22px;margin-top:0">{{ $heading }}</h1>
      <p style="white-space:pre-line">{{ $text }}</p>
      <a href="{{ $link }}" style="display:inline-block;background:#f0a30f;color:#14202b;padding:12px 22px;border-radius:8px;font-weight:700;text-decoration:none">{{ $button }}</a>
      @if($unsubscribe)<p style="font-size:13px"><a href="{{ $unsubscribe }}">Unsubscribe</a></p>@endif
    </div>
  </div>
</div>