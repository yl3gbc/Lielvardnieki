<!doctype html>
<html lang="lv"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Fotogalerijas — Administrācija</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f2f5fa;color:#233854;font:15px Arial,sans-serif}
header{background:#173f70;color:white;padding:22px}main{max-width:950px;margin:auto;padding:25px}
section{background:white;border:1px solid #d5dfea;border-radius:12px;padding:24px;margin:18px 0}
label{display:block;font-weight:bold;margin:16px 0 7px}input{display:block;width:100%;padding:12px}
button{background:#19558c;color:white;border:0;border-radius:7px;padding:13px 22px;margin-top:16px;cursor:pointer}
a{color:#19558c}.gallery{padding:14px;border-bottom:1px solid #e1e6ee}.note{color:#66758a}
</style></head><body><header><h2>Draudzes fotogaleriju pārvaldība</h2></header>
<main><p><a href="{{ route('admin.panel') }}">Atpakaļ uz administrāciju</a></p>
<section><h2>Izveidot fotogaleriju</h2>@if(session('status'))<p>{{ session('status') }}</p>@endif
@if($errors->any())@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach@endif
<form method="POST" action="{{ route('admin.galleries.store') }}" enctype="multipart/form-data">@csrf
<label for="title">Galerijas nosaukums</label><input id="title" name="title" value="{{ old('title') }}" maxlength="120" required>
<label for="photos">Fotogrāfijas</label><input id="photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp,image/gif" multiple required>
<p class="note">Līdz 12 fotogrāfijām vienlaikus, katra līdz 10 MiB. Oriģināli glabāsies S3.</p><button type="submit">Izveidot galeriju</button></form></section>
<section><h2>Izveidotās galerijas</h2>@forelse($galleries as $gallery)<div class="gallery"><strong>{{ $gallery->title }}</strong><p class="note">Melnraksts · ID {{ $gallery->id }}</p></div>@empty<p>Galeriju vēl nav.</p>@endforelse</section>
</main></body></html>