@extends('admin.layout')
@section('title', 'Kategorijas')
@section('content')
<h2>Kategorijas ({{ count($rows) }})</h2>
<form class="box" method="post" action="{{ route('admin.categories.store') }}">@csrf<strong>Jauna kategorija</strong><br>
<input name="title" placeholder="Nosaukums" size="40" required> <select name="parent_key"><option value="">(bez virskategorijas)</option>@foreach ($rows as $c)<option value="{{ $c->category_key }}">{{ trim($c->title) }}</option>@endforeach</select>
<input name="sort_order" placeholder="secība" size="5"> <button>Izveidot</button></form>
@foreach ($rows as $c)
<div class="box" id="k{{ $loop->iteration }}">
<form method="post" action="{{ route('admin.categories.update', $c->category_key) }}">@csrf
<input name="title" value="{{ trim($c->title) }}" size="34" required>
<select name="parent_key"><option value="">(bez virskategorijas)</option>@foreach ($rows as $p)@if ($p->category_key !== $c->category_key)<option value="{{ $p->category_key }}" @selected($c->parent_key === $p->category_key)>{{ trim($p->title) }}</option>@endif @endforeach</select>
<input name="sort_order" value="{{ $c->sort_order }}" size="5" title="secība">
<label><input type="checkbox" name="published" value="1" @checked($c->published)> publicēta</label>
<button>Saglabāt</button><br>
<input name="description" value="{{ $c->description }}" placeholder="apraksts" size="90" style="margin-top:6px">
</form>
<small>Raksti: {{ (int) $c->n }} · apakškategorijas: {{ (int) $c->kids }} · <a href="{{ route('admin.articles.index', ['kat' => $c->category_key]) }}">rādīt rakstus</a></small>
@if ((int) $c->n === 0 && (int) $c->kids === 0)
<form method="post" action="{{ route('admin.categories.destroy', $c->category_key) }}" style="display:inline" onsubmit="return confirm('Dzēst šo tukšo kategoriju?')">@csrf <button>Dzēst</button></form>
@endif
</div>
@endforeach
@endsection
