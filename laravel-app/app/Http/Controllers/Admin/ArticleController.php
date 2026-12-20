<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class ArticleController extends Controller
{
    private const MSG = ['required' => 'Šis lauks ir obligāts.', 'max' => 'Teksts ir pārāk garš.', 'integer' => 'Jābūt skaitlim.', 'date' => 'Nederīgs datums.'];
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
        return ['title' => 'required|string|max:255', 'category_key' => 'nullable|string|max:80', 'intro_html' => 'required|string|max:200000', 'body_html' => 'nullable|string|max:500000', 'sort_at' => 'nullable|date', 'homepage_position' => 'nullable|integer|min:0|max:9999'];
    }
    private function cats()
    {
        return DB::connection('duckdb')->table('categories')->orderBy('title')->get(['category_key', 'title']);
    }
    public function index(Request $request)
    {
        if ($r = $this->guard()) {
            return $r;
        }
        $q = trim((string) $request->query('q', ''));
        $cat = (string) $request->query('kat', '');
        $sak = $request->boolean('sak');
        $db = DB::connection('duckdb');
        $rows = $db->table('articles as a')->leftJoin('categories as c', 'c.category_key', '=', 'a.category_key')->select('a.article_key', 'a.title', 'a.published', 'a.on_homepage', 'a.homepage_position', 'c.title as cat', DB::raw('length(a.intro_html) as len'));
        if ($q !== '') {
            $rows->whereRaw('a.title ilike ?', ['%'.$q.'%']);
        }
        if ($cat !== '') {
            $rows->where('a.category_key', $cat);
        }
        if ($sak) {
            $rows->where('a.on_homepage', true)->orderBy('a.homepage_position');
        }
        return view('admin.articles', ['rows' => $rows->orderByDesc('a.sort_at')->limit(300)->get(), 'cats' => $this->cats(), 'q' => $q, 'cat' => $cat, 'sak' => $sak]);
    }
    public function create()
    {
        if ($r = $this->guard()) {
            return $r;
        }
        return view('admin.article', ['a' => null, 'cats' => $this->cats()]);
    }
    public function store(Request $request)
    {
        if ($r = $this->guard()) {
            return $r;
        }
        $v = $request->validate($this->rules(), self::MSG);
        $db = DB::connection('duckdb');
        $cat = ($v['category_key'] ?? '') !== '' ? $v['category_key'] : null;
        abort_if($cat !== null && ! $db->table('categories')->where('category_key', $cat)->exists(), 422);
        $key = 'admin:'.Str::lower((string) Str::ulid());
        $now = now()->toDateTimeString();
        $when = ! empty($v['sort_at']) ? \Carbon\Carbon::parse($v['sort_at'])->toDateTimeString() : $now;
        $db->table('articles')->insert(['article_key' => $key, 'source_kind' => 'admin', 'category_key' => $cat, 'title' => trim($v['title']), 'alias' => Str::slug($v['title']), 'intro_html' => $v['intro_html'], 'body_html' => $v['body_html'] ?? null, 'published' => $request->boolean('published'), 'on_homepage' => $request->boolean('on_homepage'), 'homepage_position' => $v['homepage_position'] ?? null, 'created_at' => $now, 'sort_at' => $when]);
        $this->log('Izveidots raksts', $key.': '.trim($v['title']));
        return redirect()->route('admin.articles.edit', $key)->with('status', 'Raksts izveidots.');
    }
    public function edit(string $key)
    {
        if ($r = $this->guard()) {
            return $r;
        }
        $a = DB::connection('duckdb')->table('articles')->where('article_key', $key)->first();
        abort_unless($a, 404);
        return view('admin.article', ['a' => $a, 'cats' => $this->cats()]);
    }
    public function update(Request $request, string $key)
    {
        if ($r = $this->guard()) {
            return $r;
        }
        $db = DB::connection('duckdb');
        abort_unless($db->table('articles')->where('article_key', $key)->exists(), 404);
        $v = $request->validate($this->rules(), self::MSG);
        $cat = ($v['category_key'] ?? '') !== '' ? $v['category_key'] : null;
        abort_if($cat !== null && ! $db->table('categories')->where('category_key', $cat)->exists(), 422);
        $set = ['title' => trim($v['title']), 'category_key' => $cat, 'intro_html' => $v['intro_html'], 'body_html' => $v['body_html'] ?? null, 'published' => $request->boolean('published'), 'on_homepage' => $request->boolean('on_homepage'), 'homepage_position' => $v['homepage_position'] ?? null];
        if (! empty($v['sort_at'])) {
            $set['sort_at'] = \Carbon\Carbon::parse($v['sort_at'])->toDateTimeString();
        }
        $db->table('articles')->where('article_key', $key)->update($set);
        $this->log('Labots raksts', $key.': '.trim($v['title']));
        return redirect()->route('admin.articles.edit', $key)->with('status', 'Raksts saglabāts.');
    }
    public function lift(string $key)
    {
        if ($r = $this->guard()) {
            return $r;
        }
        $db = DB::connection('duckdb');
        abort_unless($db->table('articles')->where('article_key', $key)->exists(), 404);
        $db->table('articles')->where('article_key', $key)->update(['sort_at' => now()->toDateTimeString()]);
        $this->log('Raksts pacelts augšā', $key);
        return back()->with('status', 'Raksts pacelts augšā.');
    }
}
