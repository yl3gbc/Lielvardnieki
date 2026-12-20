@php
$rbAll = \Illuminate\Support\Facades\DB::select('SELECT e.name_la, t.name_lv, t.readings_lv, r.readings AS rd_la FROM litcal_events e LEFT JOIN litcal_translations t ON t.event_key = e.event_key LEFT JOIN litcal_readings r ON r.event_key = e.event_key AND r.event_date = e.event_date WHERE e.event_date = ? ORDER BY e.grade DESC', [\Carbon\Carbon::now('Europe/Riga')->toDateString()]);
$rb = collect($rbAll)->filter(fn ($r) => $r->readings_lv ?: $r->rd_la);
@endphp
<div class="side-quote-space" style="height:90px;min-height:0;overflow-y:auto;text-align:left;font:12px Georgia;color:#64283b;padding:6px 9px;box-sizing:border-box">
@forelse($rb as $r)
<div style="font-weight:bold;margin-top:2px">{{ $r->name_lv ?: $r->name_la }}</div>
<div>{!! nl2br(e(str_replace(' | ', "\n", $r->readings_lv ?: $r->rd_la))) !!}</div>
@empty
<div style="font-style:italic;color:#9b8062">Šodien lasījumu nav</div>
@endforelse
</div>
