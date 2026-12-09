<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
class MenuController extends Controller
{
    private const KINDS = ['heading', 'pdf', 'external', 'route', 'page'];
    private const MSG = ['required' => 'Šis lauks ir obligāts.', 'max' => 'Pārāk garš.', 'in' => 'Nederīga vērtība.', 'regex' => 'Atļauti mazie burti, cipari, - un _.'];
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
        return ['title' => 'required|string|max:255', 'kind' => 'required|in:heading,pdf,external,route,page', 'url' => 'nullable|string|max:500', 's3_key' => 'nullable|string|max:500', 'open_side' => 'required|in:auto,left,right'];
    }
    public function index()
    {
        if ($r = $this->guard()) {
            return $r;
        }
        $counts = DB::connection('duckdb')->table('menu_items')->selectRaw('menu, count(*) as n')->groupBy('menu')->pluck('n', 'menu');
        return view('admin.menus', ['menus' => Menu::orderBy('created_at')->orderBy('menu_key')->get(), 'counts' => $counts]);
    }
    public function storeMenu(Request $request)
    {
        if ($r = $this->guard()) {
            return $r;
        }
        $v = $request->validate(['menu_key' => ['required', 'regex:/^[a-z0-9_-]{1,40}$/'], 'title' => 'required|string|max:120'], self::MSG);
        if (Menu::where('menu_key', $v['menu_key'])->exists()) {
            return back()->withErrors(['menu_key' => 'Šāda izvēlne jau pastāv.'])->withInput();
        }
        DB::connection('duckdb')->table('menus')->insert(['menu_key' => $v['menu_key'], 'title' => $v['title'], 'created_at' => now()->toDateTimeString()]);
        $this->log('Izveidota izvēlne', $v['menu_key']);
        return redirect()->route('admin.menus.show', $v['menu_key'])->with('status', 'Izvēlne izveidota.');
    }
    public function show(string $key)
    {
        if ($r = $this->guard()) {
            return $r;
        }
        $menu = Menu::where('menu_key', $key)->firstOrFail();
        $children = MenuItem::where('menu', $key)->orderBy('sort_order')->orderBy('id')->get()->groupBy(fn ($i) => (int) $i->parent_id);
        $s3files = [];
        try {
            foreach (\Illuminate\Support\Facades\Storage::disk('s3')->getDriver()->listContents('PDF', true) as $f) {
                if ($f->isFile()) { $s3files[] = $f->path(); }
            }
        } catch (\Throwable $e) {
        }
        sort($s3files, SORT_NATURAL | SORT_FLAG_CASE);
        return view('admin.menu', ['menu' => $menu, 'children' => $children, 'kinds' => self::KINDS, 's3files' => $s3files]);
    }
    public function storeItem(Request $request, string $key)
    {
        if ($r = $this->guard()) {
            return $r;
        }
        Menu::where('menu_key', $key)->firstOrFail();
        $v = $request->validate($this->rules() + ['parent_id' => 'nullable|integer'], self::MSG);
        $parent = $v['parent_id'] ?? null;
        abort_if($parent !== null && ! MenuItem::where('id', $parent)->where('menu', $key)->exists(), 422);
        $db = DB::connection('duckdb');
        $id = (int) $db->selectOne("SELECT nextval('menu_items_seq') AS id")->id;
        $max = (int) MenuItem::where('menu', $key)->where('parent_id', $parent)->max('sort_order');
        $now = now()->toDateTimeString();
        $db->table('menu_items')->insert(['id' => $id, 'menu' => $key, 'parent_id' => $parent, 'title' => $v['title'], 'kind' => $v['kind'], 'url' => $v['url'] ?? null, 's3_key' => $v['s3_key'] ?? null, 'sort_order' => $max + 10, 'is_visible' => $request->boolean('is_visible'), 'open_side' => $v['open_side'], 'created_at' => $now, 'updated_at' => $now]);
        $this->log('Pievienots izvēlnes punkts', $key.': '.$v['title']);
        return redirect()->to(route('admin.menus.show', $key).'#p'.$id)->with('status', 'Punkts pievienots.');
    }
    public function updateItem(Request $request, string $key, int $id)
    {
        if ($r = $this->guard()) {
            return $r;
        }
        MenuItem::where('id', $id)->where('menu', $key)->firstOrFail();
        $v = $request->validate($this->rules(), self::MSG);
        DB::connection('duckdb')->table('menu_items')->where('id', $id)->update(['title' => $v['title'], 'kind' => $v['kind'], 'url' => $v['url'] ?? null, 's3_key' => $v['s3_key'] ?? null, 'is_visible' => $request->boolean('is_visible'), 'open_side' => $v['open_side'], 'updated_at' => now()->toDateTimeString()]);
        $this->log('Labots izvēlnes punkts', $key.': '.$v['title']);
        return redirect()->to(route('admin.menus.show', $key).'#p'.$id)->with('status', 'Punkts saglabāts.');
    }
    public function moveItem(Request $request, string $key, int $id)
    {
        if ($r = $this->guard()) {
            return $r;
        }
        $item = MenuItem::where('id', $id)->where('menu', $key)->firstOrFail();
        $ids = MenuItem::where('menu', $key)->where('parent_id', $item->parent_id)->orderBy('sort_order')->pluck('id')->all();
        $pos = array_search($id, $ids);
        $to = $request->input('dir') === 'up' ? $pos - 1 : $pos + 1;
        if (isset($ids[$to])) {
            [$ids[$pos], $ids[$to]] = [$ids[$to], $ids[$pos]];
            foreach ($ids as $i => $sibling) {
                DB::connection('duckdb')->table('menu_items')->where('id', $sibling)->update(['sort_order' => ($i + 1) * 10]);
            }
            $this->log('Pārvietots izvēlnes punkts', $key.': '.$item->title);
        }
        return redirect()->to(route('admin.menus.show', $key).'#p'.$id);
    }
}
