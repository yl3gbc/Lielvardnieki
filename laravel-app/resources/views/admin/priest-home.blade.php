@extends('admin.layout')
@section('title', 'Sākumlapa')
@section('content')
<h1 style="margin:0 0 6px">✝ Priestera administrācijas sākums</h1>
<p>Lielvārdes Svētā Krusta draudzes vietnes satura pārvaldība.</p>
<div class="box" style="background:#f6ebe6"><strong>Jūs esat pieteicies kā Priesteris.</strong><p>Šeit pakāpeniski pieslēgsim satura pārvaldības sadaļas.</p></div>
<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px">
<div class="box"><h2 style="font-size:18px;margin:0 0 10px">▤ Raksti</h2><span style="color:#64748b">Pārvaldība tiks pieslēgta</span></div>
<div class="box"><h2 style="font-size:18px;margin:0 0 10px">▱ Kategorijas</h2><span style="color:#64748b">Pārvaldība tiks pieslēgta</span></div>
<div class="box"><h2 style="font-size:18px;margin:0 0 10px">☷ Izvēlnes</h2><a href="{{ route('admin.menus.index') }}">Pārvaldīt izvēlnes →</a></div>
<div class="box"><h2 style="font-size:18px;margin:0 0 10px">▧ Faili (S3)</h2><span style="color:#64748b">Pārvaldība tiks pieslēgta</span></div>
</div>
@endsection
