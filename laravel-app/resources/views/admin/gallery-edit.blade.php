@extends('admin.layout')
@section('title', $g->title)
@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>.gd{display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:12px}.it{border:1px solid #d8c9b6;border-radius:10px;overflow:hidden;background:#fff}.it img{display:block;width:100%;aspect-ratio:4/3;object-fit:cover;cursor:grab}.it .b{padding:7px}.it .cap{width:100%;font-size:13px}.it .t{display:flex;gap:6px;margin-top:6px}.it .t button,.it .t form button{padding:3px 8px}.it.hid img{opacity:.35}.it.cv{outline:3px solid #e2b34d}#drop{border:2px dashed #b7883b;border-radius:10px;padding:18px;text-align:center;background:#fffaf0}</style>
<h2>Foto albums: {{ $g->title }}</h2>
<p><a href="{{ route('admin.galleries.index') }}">← Visi albumi</a></p>
<form class="box" method="POST" action="{{ route('admin.galleries.update', $g->id) }}">@csrf
<p><b>Nosaukums</b><br><input name="title" size="50" maxlength="120" value="{{ old('title', $g->title) }}" required></p>
<p><b>Datums</b><br><input type="date" name="event_date" value="{{ old('event_date', substr((string) $g->event_date, 0, 10)) }}"></p>
<p><b>Apraksts</b><br><textarea name="description" rows="3" cols="70">{{ old('description', $g->description) }}</textarea></p>
<p><label><input type="checkbox" name="is_published" value="1" @checked($g->is_published)> Publicēts (redzams apmeklētājiem)</label></p>
<button type="submit">Saglabāt</button></form>
<div class="box"><h3>Pievienot fotogrāfijas</h3>
<div id="drop">Ievelc bildes šeit vai izvēlies failus: <input type="file" id="files" multiple accept="image/jpeg,image/png,image/webp"></div>
<div id="queue" style="margin-top:8px;font-size:13px"></div><small>jpg, png, webp, līdz 30 MB katra. Samazinātās versijas un sīktēli tiek izveidoti automātiski.</small></div>
<div class="box"><h3>Fotogrāfijas ({{ count($items) }})</h3><p><small>Velc bildi, lai mainītu secību. Paraksts saglabājas, atstājot lauku.</small></p>
<div class="gd" id="grid" data-upload="{{ route('admin.galleries.upload', $g->id) }}" data-order="{{ route('admin.galleries.reorder', $g->id) }}">
@foreach ($items as $p)
<div class="it {{ $p->is_hidden ? 'hid' : '' }} {{ $p->is_cover ? 'cv' : '' }}" draggable="true" data-id="{{ $p->id }}" data-url="{{ route('admin.galleries.photo', [$g->id, $p->id]) }}" data-h="{{ $p->is_hidden ? 1 : 0 }}">
<img src="{{ route('admin.galleries.image', [$p->id, 't']) }}" alt="" draggable="false"><div class="b">
<input class="cap" value="{{ $p->title }}" maxlength="200" placeholder="Paraksts (nav obligāts)">
<div class="t"><button type="button" data-act="cover" title="Albuma vāks">{{ $p->is_cover ? '★ Vāks' : '☆ Vāks' }}</button><button type="button" data-act="hide">{{ $p->is_hidden ? 'Rādīt' : 'Slēpt' }}</button>
<form method="POST" action="{{ route('admin.galleries.photo.delete', [$g->id, $p->id]) }}" onsubmit="return confirm('Dzēst šo fotogrāfiju?')">@csrf<button type="submit">Dzēst</button></form></div></div></div>
@endforeach</div></div>
<form class="box" method="POST" action="{{ route('admin.galleries.destroy', $g->id) }}" onsubmit="return confirm('Dzēst visu albumu ar visām fotogrāfijām?')">@csrf<button type="submit" style="background:#8b1a1a">Dzēst visu albumu</button></form>
<script src="/js/admin-galerija.js"></script>
@endsection
