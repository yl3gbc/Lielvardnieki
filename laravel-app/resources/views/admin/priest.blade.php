<!doctype html>
<html lang="lv"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Priestera konts — Administrācija</title>
<style>body{margin:0;background:#eef2f7;color:#172842;font-family:Arial}main{max-width:620px;margin:8vh auto;background:#fff;padding:30px;border-radius:12px;box-shadow:0 8px 30px #17345a24}label{display:block;margin:15px 0 4px}input{width:100%;padding:12px;border:1px solid #9fbbd2;border-radius:6px;box-sizing:border-box}button{margin-top:18px;padding:13px 23px;color:#fff;border:0;background:#1766bd;border-radius:6px;cursor:pointer}a{color:#205f99}.note{padding:12px;background:#eef4ff;border-radius:6px}.error{color:#a11}</style></head>
<body><main><p><a href="panelis">Administrācijas sākums</a></p><h1>Priestera konts</h1>
@if(session('status'))<p class="note">{{ session('status') }}</p>@endif
@if($errors->any())<div class="error">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
@if($exists)<p class="note">Otrs konts jau ir izveidots. Papildu lietotājus nepievienojam.</p>
@else
<form method="POST" action="priestera-konts">@csrf
<label for="name">Lietotājvārds</label><input id="name" name="name" value="{{ old('name') }}" maxlength="255" required>
<label for="email">E-pasts</label><input id="email" name="email" type="email" value="{{ old('email') }}" required>
<label for="pw">Parole (vismaz 12 rakstzīmes)</label><input id="pw" name="password" type="password" minlength="12" autocomplete="new-password" required>
<label for="pw2">Atkārtot paroli</label><input id="pw2" name="password_confirmation" type="password" minlength="12" autocomplete="new-password" required>
<button type="submit">Izveidot priestera kontu</button></form>
@endif
</main></body></html>
