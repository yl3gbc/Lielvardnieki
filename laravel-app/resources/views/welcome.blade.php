<!DOCTYPE html>
<html lang="lv">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Lielvārdes Svētā Krusta Paaugstināšanas Romas katoļu draudze</title>
<style>
*{box-sizing:border-box}
html,body{margin:0;width:100%;min-height:100%}
body{background:#fff7ec;color:#4a2422;font-family:Georgia,serif}
.layout{display:grid;grid-template-columns:260px minmax(0,1fr);min-height:70vh}
.sidebar{padding:10px;background:#f3e6d0}
.content{position:relative;min-width:0;min-height:70vh;background:#fff8ec}
.content::before{content:"✝";position:absolute;left:50%;top:42%;transform:translate(-50%,-50%);font:180px Georgia,serif;color:#e4c68a;opacity:.25}
.content::after{content:"✝";position:absolute;bottom:18px;left:50%;transform:translateX(-50%);font:32px Georgia,serif;color:#b7883b}
@media(max-width:700px){.layout{grid-template-columns:1fr}.content{min-height:50vh}}
</style>
<style id="dzeltens-vidus">.content{background:#fbf1dc url("{{ asset('images/dzeltens-fons.png') }}") center/contain no-repeat}.content::before,.content::after{content:none}@media(min-width:701px){html,body{height:100%;min-height:0;overflow:hidden}body{display:flex;flex-direction:column;height:100vh;height:100dvh}body>:not(.layout){flex:0 0 auto}.layout{flex:1 1 0%;min-height:0;grid-template-rows:minmax(0,1fr);overflow:hidden}.sidebar{min-height:0}.content{min-height:0;overflow:auto;overscroll-behavior:contain}}</style>
<style>.content.gallery-content{background:#fbf1dc url("{{ asset('images/foto-galerijas/fons.png') }}") center/cover no-repeat}</style>
<link rel="stylesheet" href="/css/raksts.css"><style>.raksts{position:relative;max-width:920px;margin:0 auto;padding:14px 22px;background:#fffaf0d9;line-height:1.5}.raksts img,.raksts video{max-width:100%;height:auto}</style>
</head>
<body>
@include('banner')
@includeIf('menu')
<div class="layout"><aside class="sidebar">@includeIf('sidebar')</aside><main class="content{{ !empty($galleryPage) ? " gallery-content" : "" }}">@if(!empty($galleryPage))@include("gallery.public")@endif
@if(!empty($livePage))@include('tiesraide')@endif
@if(!empty($pageArticle))<article class="raksts">{!! $pageArticle->intro_html !!}</article>@endif</main></div>
</body>
</html>
