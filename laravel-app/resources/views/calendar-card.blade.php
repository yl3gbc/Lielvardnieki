@php
    $litToday = \Carbon\Carbon::now('Europe/Riga')->toDateString();
    $litRows = \Illuminate\Support\Facades\DB::select(
        'SELECT e.name_la, e.grade_lcl, e.color, t.name_pl, t.name_lv, t.readings_lv, r.readings AS rd_la
         FROM litcal_events e LEFT JOIN litcal_translations t ON t.event_key = e.event_key
         LEFT JOIN litcal_readings r ON r.event_key = e.event_key AND r.event_date = e.event_date
         WHERE e.event_date = ? ORDER BY e.grade DESC', [$litToday]);
    $litColors = ['purple'=>'#6b3fa0','green'=>'#2f7d3b','red'=>'#b3202a','white'=>'#c9a227','rose'=>'#d77a9a'];
    $litMain = $litRows[0] ?? null;
    $litC = $litMain ? ($litColors[explode(',', $litMain->color)[0]] ?? '#9b364a') : '#9b364a';
@endphp
<section class="side-block">
<h2>Šodien</h2>
<div style="border-left:5px solid {{ $litC }};max-height:110px;overflow-y:auto;padding:6px 9px;font:13px Georgia;color:#64283b">
<div style="font-size:11px;color:#9b8062">{{ \Carbon\Carbon::now('Europe/Riga')->format('d.m.Y') }}</div>
@forelse($litRows as $r)
<div style="font-weight:bold;margin-top:3px">{{ $r->name_lv ?: ($r->name_pl ?: $r->name_la) }}</div>
@empty
<div style="font-weight:bold">Nav datu</div>
@endforelse
</div>
</section>
