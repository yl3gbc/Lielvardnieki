@extends('admin.layout')
@section('title', 'Raksti')
@section('content')
<h2>Raksti ({{ count($rows) }})</h2>
<form class="box" method="get" action="{{ route('admin.articles.index') }}"><input name="q" value="{{ $q }}" placeholder="meklēt nosaukumā"> <select name="kat"><option value="">Visas kategorijas</option>@foreach ($cats as $c)<option value="{{ $c->category_key }}" @selected($cat === $c->category_key)>{{ trim($c->title) }}</option>@endforeach</select> <button>Rādīt</button></form>
<div class="box">
@forelse ($rows as $r)
<div>{{ $r->published ? '' : '🚫 ' }}@if ($r->on_homepage)🏠 @endif<a href="{{ route('admin.articles.edit', $r->article_key) }}">{{ trim($r->title) }}</a> <small>{{ trim((string) $r->cat) }} · {{ $r->len }} zīm.@if ($r->on_homepage) · sākumlapā #{{ $r->homepage_position }}@endif</small> <form method="post" action="{{ route('admin.articles.lift', $r->article_key) }}" style="display:inline">@csrf<button title="Pacelt augšā">⬆</button></form></div>
@empty
<small>Rakstu nav.</small>
@endforelse
</div>
@endsection
