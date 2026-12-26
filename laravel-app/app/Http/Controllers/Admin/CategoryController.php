<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class CategoryController extends Controller
{
    private const MSG = ['required' => 'Šis lauks ir obligāts.', 'max' => 'Pārāk garš.', 'integer' => 'Jābūt skaitlim.'];
    private function guard()
    {
        if (! Auth::check()) {
            return redirect()->route('admin.login');
        }
        abort_unless(in_array(Auth::user()->role, ['super_admin', 'priest'], true), 403);
        return null;
    }
    private function log(string $action, string $details): void
    {
        DB::connection('duckdb')->table('admin_activity')->insert(['user_id' => Auth::id(), 'user_name' => Auth::user()->name, 'action' => $action, 'details' => $details, 'created_at' => now()->toDateTimeString()]);
    }
    private function rules(): array
    {
        return ['title' => 'required|string|max:255', 'parent_key' => 'nullable|string|max:80', 'description' => 'nullable|string|max:2000', 'sort_order' => 'nullable|integer|min:0|max:99999'];
    }
    public function index()
    {
        if ($r = $this->guard()) {
            return $r;
        }
        $rows = DB::connection('duckdb')->select('select c.*, (select count(*) from articles a where a.category_key = c.category_key) as n, (select count(*) from categories k where k.parent_key = c.category_key) as kids from categories c order by c.sort_order, c.title');
        return view('admin.categories', ['rows' => $rows, 'tree' => $this->tree($rows)]);
    }
    private function tree(array $rows): array
    {
        $by = [];
        foreach ($rows as $c) {
            $by[(string) $c->parent_key][] = $c;
        }
        $out = [];
        $walk = function ($parent, $depth) use (&$walk, &$out, $by) {
            foreach ($by[$parent] ?? [] as $c) {
                $c->depth = $depth;
                $out[$c->category_key] = $c;
                if ($depth < 8) {
                    $walk($c->category_key, $depth + 1);
                }
            }
        };
        $walk('', 0);
        foreach ($rows as $c) {
            if (! isset($out[$c->category_key])) {
                $c->depth = 0;
                $out[$c->category_key] = $c;
            }
        }
        return array_values($out);
    }
    public function store(Request $request)
    {
        if ($r = $this->guard()) {
            return $r;
        }
        $v = $request->validate($this->rules(), self::MSG);
        $db = DB::connection('duckdb');
        $parent = ($v['parent_key'] ?? '') !== '' ? $v['parent_key'] : null;
        abort_if($parent !== null && ! $db->table('categories')->where('category_key', $parent)->exists(), 422);
        $key = 'admin:'.Str::lower((string) Str::ulid());
        $max = (int) $db->table('categories')->max('sort_order');
        $db->table('categories')->insert(['category_key' => $key, 'source_kind' => 'admin', 'parent_key' => $parent, 'title' => trim($v['title']), 'alias' => Str::slug($v['title']), 'description' => $v['description'] ?? null, 'published' => true, 'sort_order' => $max + 10]);
        $this->log('Izveidota kategorija', $key.': '.trim($v['title']));
        return redirect()->route('admin.categories.index')->with('status', 'Kategorija izveidota.');
    }
    public function update(Request $request, string $key)
    {
        if ($r = $this->guard()) {
            return $r;
        }
        $v = $request->validate($this->rules(), self::MSG);
        $db = DB::connection('duckdb');
        abort_unless($db->table('categories')->where('category_key', $key)->exists(), 404);
        $parent = ($v['parent_key'] ?? '') !== '' ? $v['parent_key'] : null;
        for ($p = $parent, $i = 0; $p !== null && $i < 50; $i++) {
            if ($p === $key) {
                return back()->withErrors(['parent_key' => 'Kategoriju nevar ievietot pašā sevī vai tās apakškategorijā.'])->withInput();
            }
            $p = $db->table('categories')->where('category_key', $p)->value('parent_key');
        }
        $db->table('categories')->where('category_key', $key)->update(['title' => trim($v['title']), 'parent_key' => $parent, 'description' => $v['description'] ?? null, 'sort_order' => (int) ($v['sort_order'] ?? 0), 'published' => $request->boolean('published')]);
        $this->log('Labota kategorija', $key.': '.trim($v['title']));
        return redirect()->route('admin.categories.index')->with('status', 'Kategorija saglabāta.');
    }
    public function destroy(string $key)
    {
        if ($r = $this->guard()) {
            return $r;
        }
        $db = DB::connection('duckdb');
        $c = $db->table('categories')->where('category_key', $key)->first();
        abort_unless($c, 404);
        if ($db->table('articles')->where('category_key', $key)->exists() || $db->table('categories')->where('parent_key', $key)->exists()) {
            return back()->withErrors(['delete' => 'Dzēst var tikai tukšu kategoriju (bez rakstiem un apakškategorijām).']);
        }
        $db->table('categories')->where('category_key', $key)->delete();
        $this->log('Dzēsta kategorija', $key.': '.trim($c->title));
        return redirect()->route('admin.categories.index')->with('status', 'Kategorija dzēsta.');
    }
}
