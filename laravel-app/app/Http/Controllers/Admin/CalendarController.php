<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
class CalendarController extends Controller
{
    private function guard()
    {
        if (! Auth::check()) {
            return redirect()->route('admin.login');
        }
        abort_unless(in_array(Auth::user()->role, ['super_admin', 'priest'], true), 403);
        return null;
    }
    public function index(Request $request)
    {
        if ($r = $this->guard()) {
            return $r;
        }
        $q = trim((string) $request->query('q', ''));
        $like = '%'.$q.'%';
        $sql = 'SELECT e.event_key, min(e.event_date) AS d, any_value(e.name_la) AS name_la, t.name_pl, t.name_lv, t.readings_lv, any_value(r.readings) AS rd_la FROM litcal_events e LEFT JOIN litcal_translations t ON t.event_key = e.event_key LEFT JOIN litcal_readings r ON r.event_key = e.event_key AND r.event_date = e.event_date';
        $sql .= ' WHERE e.name_la ILIKE ? OR coalesce(t.name_lv, \'\') ILIKE ? GROUP BY e.event_key, t.name_pl, t.name_lv, t.readings_lv ORDER BY d LIMIT 150';
        return view('admin.calendar', ['rows' => DB::connection('duckdb')->select($sql, [$like, $like]), 'q' => $q]);
    }
    public function update(Request $request)
    {
        if ($r = $this->guard()) {
            return $r;
        }
        $v = $request->validate(['event_key' => 'required|string|max:200', 'name_pl' => 'nullable|string|max:255', 'name_lv' => 'nullable|string|max:255', 'readings_lv' => 'nullable|string|max:3000']);
        $db = DB::connection('duckdb');
        $n = fn ($k) => ($v[$k] ?? '') === '' ? null : $v[$k];
        $db->statement('INSERT INTO litcal_translations (event_key, name_pl, name_lv, readings_lv) VALUES (?, ?, ?, ?) ON CONFLICT (event_key) DO UPDATE SET name_pl = excluded.name_pl, name_lv = excluded.name_lv, readings_lv = excluded.readings_lv', [$v['event_key'], $n('name_pl'), $n('name_lv'), $n('readings_lv')]);
        $db->table('admin_activity')->insert(['user_id' => Auth::id(), 'user_name' => Auth::user()->name, 'action' => 'Labots kalendāra ieraksts', 'details' => $v['event_key'], 'created_at' => now()->toDateTimeString()]);
        return back()->with('status', 'Saglabāts.');
    }
}
