<!doctype html>
<html lang="lv">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Administrācijas ielogošanās — Lielvardnieki</title><link rel="stylesheet" href="/css/admin-login.css"></head>
<body><main class="login-screen">
<section class="login-card" aria-label="Administrācijas pieteikšanās">
<div class="identity">
<svg class="church" viewBox="0 0 144 160" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round" aria-hidden="true"><path d="M72 5v22M62 16h20M72 25L49 65h46L72 25ZM57 65V48h30v17M57 65v70h30V65M28 135V92l29-19M116 135V92L87 73M28 101l29-15M116 101L87 86M18 140h108M64 135v-26a8 8 0 0 1 16 0v26M65 78h14v15H65zM35 109h12v22H35zM97 109h12v22H97zM72 28v24"/></svg>
<strong class="church-name">Lielvārdes<br>Romas katoļu<br>draudze</strong>
</div><div class="form-side">
<h1>lielvardnieki.online</h1>
<p class="subtitle">Administrācijas ielogošanās</p>
@if($errors->any())<p role="alert" class="error">Nepareizs lietotājvārds vai parole.</p>@endif
<form method="POST" action="/login">
@csrf
<label class="field"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="7" r="4"/><path d="M3 22v-3c0-6 18-6 18 0v3"/></svg><input name="username" value="{{ old('username') }}" placeholder="Lietotājvārds" autocomplete="username" aria-label="Lietotājvārds" required autofocus></label>
<label class="field"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="10" width="16" height="12" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg><input name="password" type="password" placeholder="Parole" autocomplete="current-password" aria-label="Parole" required></label>
<button class="submit" type="submit">Pieteikties <span aria-hidden="true">➜</span></button>
</form></div></section></main></body></html>
