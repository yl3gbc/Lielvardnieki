@if(auth()->user()?->role === 'super_admin')
@include('admin.super-admin')
@else
<!doctype html>
<html lang="lv"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Lielvardnieki — Administrācija</title>
<style>body{margin:0;font-family:Arial;background:#f2f5f9;color:#182a43}.app{display:flex;min-height:100vh}aside{width:240px;background:#e4ebf3;padding:24px;border-right:1px solid #b9c9dd}nav{display:grid;gap:10px;margin:25px 0}nav a,nav span{display:block;padding:12px;background:white;border-radius:7px;color:#214d79;text-decoration:none}nav span{color:#6b7887}main{flex:1;padding:35px}section{max-width:730px;background:white;border-radius:10px;padding:24px;margin:20px 0;box-shadow:0 3px 12px #17365a14}.action,button{display:inline-block;background:#1766bd;color:white;border:0;border-radius:6px;padding:12px 18px;text-decoration:none;cursor:pointer}@media(max-width:650px){.app{display:block}aside{width:auto}main{padding:20px}}</style></head>
<body><div class="app">
<aside><h2>Administrācija</h2>
<nav><a href="panelis">Sākums</a><span>Izvēlnes</span><span>Raksti</span><span>Kategorijas</span>
@if(auth()->user()?->role === 'super_admin')<a href="priestera-konts">Priestera konts</a>@endif
</nav><form method="POST" action="logout">@csrf<button type="submit">Iziet</button></form>
</aside>
<main><h1>Administrācijas sākums</h1><p>Lielvārdes draudzes vietnes pārvaldība.</p>
@if(auth()->user()?->role === 'super_admin')
<section><h2>Priestera piekļuve</h2><p>Šeit vari izveidot vienu priestera kontu.</p><a class="action" href="priestera-konts">Pārvaldīt priestera kontu</a></section>
@endif
<section><h2>Vietnes saturs</h2><p>Izvēļņu, rakstu un kategoriju pārvaldību pievienosim nākamajos posmos.</p></section>
</main></div></body></html>

@endif
