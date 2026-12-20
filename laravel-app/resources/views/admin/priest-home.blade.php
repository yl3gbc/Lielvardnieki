@extends('admin.layout')
@section('title', 'Sākumlapa')
@section('content')
<h1 style="margin:0 0 6px">✝ Priestera administrācijas sākums</h1>
<p>Lielvārdes Svētā Krusta draudzes vietnes satura pārvaldība.</p>
<div class="box" style="background:#f6ebe6"><strong>Jūs esat pieteicies kā Priesteris.</strong><p>Izvēlieties sadaļu, ar kuru strādāt.</p></div>
<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px">
<div class="box"><h2 style="font-size:18px;margin:0 0 10px">▤ Raksti</h2><a href="{{ route('admin.articles.index') }}">Pārvaldīt rakstus →</a><br><a href="{{ route('admin.articles.create') }}">＋ Jauns raksts →</a></div>
<div class="box"><h2 style="font-size:18px;margin:0 0 10px">▱ Kategorijas</h2><a href="{{ route('admin.categories.index') }}">Pārvaldīt kategorijas →</a></div>
<div class="box"><h2 style="font-size:18px;margin:0 0 10px">☷ Izvēlnes</h2><a href="{{ route('admin.menus.index') }}">Pārvaldīt izvēlnes →</a></div>
<div class="box"><h2 style="font-size:18px;margin:0 0 10px">▧ Faili (S3)</h2><a href="{{ route('admin.files.index') }}">Pārvaldīt failus →</a></div>
<div class="box"><h2 style="font-size:18px;margin:0 0 10px">★ Izceltie raksti</h2><a href="{{ route('admin.articles.index', ['sak' => 1]) }}">Sākumlapas raksti →</a></div>
<div class="box"><h2 style="font-size:18px;margin:0 0 10px">✠ Kalendārs</h2><a href="{{ route('admin.calendar.index') }}">Liturģiskais kalendārs →</a></div>
</div>
@endsection
