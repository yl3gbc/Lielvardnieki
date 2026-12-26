@extends('admin.layout')
@section('title', 'Kategorijas')
@section('content')
<link rel="stylesheet" href="/css/admin-saraksti.css">
@php $by = []; foreach ($tree as $x) { $by[(string) $x->parent_key][] = $x; } @endphp
<div class="adm" style="--ak: {{ auth()->user()->role === 'priest' ? '#7a0f26' : '#154d90' }}">
<div class="top2"><div><h2 class="hd">Kategorijas</h2><div class="sub">{{ count($tree) }} {{ (count($tree) % 10 === 1 && count($tree) % 100 !== 11) ? 'kategorija' : 'kategorijas' }}</div></div>
<div class="tools"><button type="button" class="btn lt" onclick="document.querySelectorAll('.adm details.cn').forEach(function (d) { d.open = true })">Izvērst visu</button><button type="button" class="btn lt" onclick="document.querySelectorAll('.adm details.cn').forEach(function (d) { d.open = false })">Sakļaut visu</button></div></div>
<div class="filt"><div class="srch"><span>🔍</span><input id="ksrch" placeholder="Meklēt kategoriju" oninput="var v=this.value.toLowerCase();document.querySelectorAll('.adm .crow').forEach(function (r) { r.style.display = (v === '' || r.textContent.toLowerCase().indexOf(v) >= 0) ? '' : 'none' }); if (v !== '') { document.querySelectorAll('.adm details.cn').forEach(function (d) { d.open = true }) }"></div></div>
<details class="newc"><summary>＋ Jauna kategorija</summary>
<form method="post" action="{{ route('admin.categories.store') }}">@csrf
<input name="title" placeholder="Nosaukums" size="32" required> <select name="parent_key"><option value="">(galvenā kategorija)</option>@foreach ($tree as $p)<option value="{{ $p->category_key }}">{{ str_repeat('— ', $p->depth) }}{{ trim($p->title) }}</option>@endforeach</select>
<input name="sort_order" placeholder="secība" size="5"> <button class="btn">Izveidot</button></form></details>
<div class="tree">@include('admin.category-node', ['nodes' => $by[''] ?? [], 'by' => $by, 'all' => $tree])</div>
</div>
@endsection
