@extends('admin.layout')
@section('title', $menu->title)
@section('content')
<h2>{{ $menu->title }} <small>({{ $menu->menu_key }})</small></h2>
<p><a href="{{ route('admin.menus.index') }}">← Visas izvēlnes</a></p>
<div class="box">
@include('admin.menu-node', ['items' => $children->get(1, collect())->merge($children->get(0, collect())), 'depth' => 0])
</div>
<form class="box" method="post" action="{{ route('admin.menus.items.store', $menu->menu_key) }}">
@csrf<strong>Jauns augšējā līmeņa punkts</strong><br>
<input type="hidden" name="open_side" value="auto"><input type="hidden" name="is_visible" value="1">
<input name="title" placeholder="Nosaukums" required>
<select name="kind">@foreach ($kinds as $k)<option>{{ $k }}</option>@endforeach</select>
<input name="url" placeholder="saite"><input list="s3files" name="s3_key" placeholder="S3 fails"><button>Pievienot</button>
</form>
<datalist id="s3files">@foreach ($s3files as $f)<option value="{{ $f }}">@endforeach</datalist>
@endsection
