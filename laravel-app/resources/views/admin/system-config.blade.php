@extends('admin.layout')
@section('title', 'Sistēmas konfigurācija')
@section('content')
<h2>Sistēmas konfigurācija</h2>
<div class="box">
<div><strong>PHP:</strong> {{ $php }} ({{ $sapi }}) · <strong>Laravel:</strong> {{ $laravel }} · <strong>Vide:</strong> {{ $env }}</div>
<div><strong>Sistēma:</strong> {{ $os }} · <strong>Docker attēls:</strong> yl3gbc/php-duckdb:php8.7-dev-duckdb2.1-dev100274 · <strong>Laika zona:</strong> {{ $tz }} {{ gmdate('H:i') }}</div>
<div><strong>Disks:</strong> brīvs {{ number_format($free / 1073741824, 1) }} GB no {{ number_format($total / 1073741824, 1) }} GB</div>
</div>
<div class="box"><strong>Augšupielādes un PHP limiti</strong>
@foreach ($ini as $k => $v)
<div>{{ $k }} = {{ $v }}</div>
@endforeach
</div>
<div class="box"><strong>S3 krātuve:</strong> {{ $bucket }} · {{ $region }}
@if ($s3 === null)
<div><a href="{{ route('admin.system.config', ['s3' => 1]) }}">Aprēķināt mapju skaitu un izmēru</a></div>
@elseif (isset($s3['error']))
<div class="er">{{ $s3['error'] }}</div>
@else
<div>Mapes: {{ $s3['dirs'] }} · faili: {{ $s3['files'] }} · kopā {{ number_format($s3['bytes'] / 1048576, 1) }} MB</div>
@endif
</div>
<div class="box"><strong>PHP paplašinājumi ({{ count($ext) }})</strong><div>{{ implode(', ', $ext) }}</div></div>
@endsection
