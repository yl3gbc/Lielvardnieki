@extends('admin.layout')
@section('title', 'DuckDB informācija')
@section('content')
<h2>DuckDB informācija</h2>
<div class="box"><p><strong>Versija:</strong> {{ $version }}</p><p><strong>Fails:</strong> {{ $file }}@if ($size !== null) ({{ number_format($size / 1048576, 2) }} MB)@endif</p></div>
<div class="box"><strong>Tabulas ({{ count($tables) }})</strong>
@foreach ($tables as $name => $n)
<div>{{ $name }} <small>{{ number_format($n, 0, ',', ' ') }} rindas</small></div>
@endforeach
</div>
<div class="box"><strong>Paplašinājumi</strong>
@foreach ($ext as $e)
<div>{{ $e->extension_name }} <small>{{ $e->loaded ? 'ielādēts' : 'uzstādīts' }}</small></div>
@endforeach
</div>
@endsection
