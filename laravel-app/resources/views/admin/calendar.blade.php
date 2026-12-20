@extends('admin.layout')
@section('title', 'Liturģiskais kalendārs')
@section('content')
<h2>Liturģiskais kalendārs – tulkojumi</h2>
<form method="get" class="box"><input name="q" value="{{ $q }}" placeholder="Meklēt nosaukumā"> <button>Meklēt</button></form>
<div class="box" style="font-size:13px;color:#64748b">Latīņu nosaukums un lasījumu atsauces ir no oficiālā avota (oriģinālteksta nav). Latviešu nosaukumu un lasījumu tekstu ievada priesteris.</div>
@foreach ($rows as $r)
<form method="post" action="{{ route('admin.calendar.update') }}" class="box" style="display:grid;grid-template-columns:1fr 1fr;gap:8px 16px;align-items:start">
@csrf<input type="hidden" name="event_key" value="{{ $r->event_key }}">
<div><small>{{ substr($r->d, 0, 10) }}</small><input value="{{ $r->name_la }}" readonly style="width:100%;margin:4px 0;background:#eef1f5;font-weight:bold"><input name="name_lv" value="{{ $r->name_lv }}" placeholder="Latviešu nosaukums" style="width:100%"></div>
<div><div style="font-size:12px;color:#475569;margin-bottom:6px">{{ $r->rd_la }}</div>
<textarea name="readings_lv" rows="4" placeholder="Lasījumu un psalmu teksts latviski" style="width:100%">{{ $r->readings_lv }}</textarea><button style="margin-top:6px">Saglabāt</button></div>
</form>
@endforeach
@endsection
