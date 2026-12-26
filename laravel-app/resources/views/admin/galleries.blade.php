@extends('admin.layout')
@section('title', 'Foto galerijas')
@section('content')
<h2>Foto galerijas</h2>
<details class="box" @if ($errors->any()) open @endif><summary><b>＋ Jauns albums</b></summary>
<form method="POST" action="{{ route('admin.galleries.store') }}">@csrf
<p><input name="title" placeholder="Nosaukums" size="40" maxlength="120" value="{{ old('title') }}" required> <input type="date" name="event_date" value="{{ old('event_date', now()->toDateString()) }}"></p>
<p><textarea name="description" rows="3" cols="60" placeholder="Īss apraksts (nav obligāts)">{{ old('description') }}</textarea></p>
<button type="submit">Izveidot albumu</button></form></details>
@forelse ($galleries as $g)
<div class="box" style="display:flex;gap:14px;align-items:center">
<div style="width:110px;height:80px;border-radius:8px;background:#e8dfd2 @if ($g->cover_id) url('{{ route('admin.galleries.image', [$g->cover_id, 't']) }}') center/cover @endif;flex:none"></div>
<div style="flex:1"><b>{{ $g->title }}</b><br><small>{{ substr((string) $g->event_date, 0, 10) }} · {{ $g->n }} foto · {{ $g->is_published ? 'publicēts' : 'melnraksts' }}</small></div>
<a href="{{ route('admin.galleries.edit', $g->id) }}">Rediģēt</a></div>
@empty<div class="box">Albumu vēl nav.</div>@endforelse
@endsection
