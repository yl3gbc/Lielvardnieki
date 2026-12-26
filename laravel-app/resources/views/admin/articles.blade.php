@extends('admin.layout')
@section('title', 'Raksti')
@section('content')
<link rel="stylesheet" href="/css/admin-saraksti.css">
<link rel="stylesheet" href="/css/admin-raksti.css">
@php $u = fn ($a) => route('admin.articles.index', array_filter(array_merge(['q' => $q, 'kat' => $cat, 'st' => $st, 'sak' => $sak ? 1 : '', 'ord' => $ord, 'dir' => $dir], $a), fn ($v) => $v !== '' && $v !== null)); @endphp
@php $so = fn ($k) => $u(['v' => 'list', 'ord' => $k, 'dir' => ($ord === $k && $dir === 'asc') ? 'desc' : 'asc', 'lp' => '']); @endphp
@php $ar = fn ($k) => $ord === $k ? ($dir === 'asc' ? ' ▲' : ' ▼') : ''; @endphp
@php $pages = max(1, (int) ceil($total / 50)); @endphp
<div class="adm" style="--ak: {{ auth()->user()->role === 'priest' ? '#7a0f26' : '#154d90' }}">
<div class="top2"><div><h2 class="hd">{{ $sak ? 'Izceltie raksti' : 'Raksti' }}</h2><div class="sub">{{ $total }} {{ ($total % 10 === 1 && $total % 100 !== 11) ? 'raksts' : 'raksti' }}{{ $grouped ? ' · '.count($groups).' grupās' : '' }}</div></div><a class="btn" href="{{ route('admin.articles.create') }}">＋ Jauns raksts</a></div>
<form class="filt" method="get" action="{{ route('admin.articles.index') }}">
<div class="srch"><span>🔍</span><input name="q" value="{{ $q }}" placeholder="Meklēt visos rakstos pēc nosaukuma"></div>
<select name="kat" onchange="this.form.submit()"><option value="">Visas kategorijas</option>@foreach ($cats as $c)<option value="{{ $c->category_key }}" @selected($cat === $c->category_key)>{{ trim($c->title) }}</option>@endforeach</select>
@if ($st !== '')<input type="hidden" name="st" value="{{ $st }}">@endif @if ($sak)<input type="hidden" name="sak" value="1">@endif
<button class="btn">Meklēt</button>
</form>
<div class="pills">
<a class="pill {{ $grouped ? 'on' : '' }}" href="{{ route('admin.articles.index') }}">▤ Pa kategorijām</a>
<a class="pill {{ ! $grouped && $st === '' && ! $sak ? 'on' : '' }}" href="{{ route('admin.articles.index', ['v' => 'list']) }}">☰ Visi sarakstā</a>
<a class="pill {{ $st === 'p' ? 'on' : '' }}" href="{{ route('admin.articles.index', ['st' => 'p']) }}">Publicēti</a>
<a class="pill {{ $st === 'd' ? 'on' : '' }}" href="{{ route('admin.articles.index', ['st' => 'd']) }}">Melnraksti</a>
<a class="pill {{ $sak ? 'on' : '' }}" href="{{ route('admin.articles.index', ['sak' => 1]) }}">★ Sākumlapā</a>
</div>
@if ($grouped)
<div class="tools2"><button type="button" class="btn lt" onclick="document.querySelectorAll('.adm details.grp').forEach(function (d) { d.open = true })">Izvērst visu</button><button type="button" class="btn lt" onclick="document.querySelectorAll('.adm details.grp').forEach(function (d) { d.open = false })">Sakļaut visu</button></div>
@php $order = array_merge(['~core'], array_keys($tree), ['']); @endphp
@foreach ($order as $gk)
@continue(empty($groups[$gk]))
@php $g = $groups[$gk]; $ct = $tree[$gk] ?? null; $dr = count(array_filter($g, fn ($x) => ! $x->published)); @endphp
<details class="grp"><summary><span class="chev">▸</span><span class="fold">📁</span><span class="nm">{{ $gk === '~core' ? 'Pamatraksti' : ($ct ? $ct->path : 'Bez kategorijas') }}</span><span class="tag">{{ count($g) }} {{ (count($g) % 10 === 1 && count($g) % 100 !== 11) ? 'raksts' : 'raksti' }}</span>@if ($dr)<span class="tag b-draft">{{ $dr }} {{ ($dr % 10 === 1 && $dr % 100 !== 11) ? 'melnraksts' : 'melnraksti' }}</span>@endif<span class="sp"></span>@if ($ct)<a class="ic" href="{{ route('admin.articles.create', ['kat' => $gk]) }}" title="Jauns raksts šajā kategorijā">＋</a>@endif</summary>
<table class="tb inner"><tbody>@foreach ($g as $r)@include('admin.article-row', ['r' => $r, 'showCat' => false])@endforeach</tbody></table></details>
@endforeach
@else
<table class="tb"><thead><tr><th><a class="{{ $ord === 'title' ? 'on' : '' }}" href="{{ $so('title') }}">Nosaukums{{ $ar('title') }}</a></th><th class="ct"><a class="{{ $ord === 'cat' ? 'on' : '' }}" href="{{ $so('cat') }}">Kategorija{{ $ar('cat') }}</a></th><th class="dt"><a class="{{ $ord === 'date' ? 'on' : '' }}" href="{{ $so('date') }}">Datums{{ $ar('date') }}</a></th><th class="st"><a class="{{ $ord === 'st' ? 'on' : '' }}" href="{{ $so('st') }}">Statuss{{ $ar('st') }}</a></th><th class="hm">Sākumlapā</th><th class="ac"></th></tr></thead><tbody>
@forelse ($rows as $r)@include('admin.article-row', ['r' => $r, 'showCat' => true])
@empty
<tr><td colspan="6" class="empty">Šajā skatā rakstu nav.</td></tr>
@endforelse
</tbody></table>
@if ($pages > 1)<div class="pg">@if ($page > 1)<a class="btn lt" href="{{ $u(['v' => 'list', 'lp' => $page - 1]) }}">← Iepriekšējā</a>@endif<span>Lappuse {{ $page }} no {{ $pages }}</span>@if ($page < $pages)<a class="btn lt" href="{{ $u(['v' => 'list', 'lp' => $page + 1]) }}">Nākamā →</a>@endif</div>@endif
@endif
</div>
@endsection
