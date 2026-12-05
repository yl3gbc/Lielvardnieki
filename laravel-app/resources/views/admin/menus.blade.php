@extends('admin.layout')
@section('title', 'Izvēlnes')
@section('content')
<h2>Izvēlnes</h2>
@foreach ($menus as $m)
<div class="box">
<strong>{{ $m->title }}</strong> <small>({{ $m->menu_key }}, punktu: {{ $counts[$m->menu_key] ?? 0 }})</small>
<a href="{{ route('admin.menus.show', $m->menu_key) }}">Rediģēt</a>
</div>
@endforeach
<form class="box" method="post" action="{{ route('admin.menus.store') }}">
@csrf
<strong>Jauna izvēlne</strong><br>
<input name="menu_key" placeholder="atslēga, piem. jauna" value="{{ old('menu_key') }}" required>
<input name="title" placeholder="Nosaukums" value="{{ old('title') }}" required>
<button>Izveidot</button>
</form>
@endsection
