<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
class ArticleController extends Controller
{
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
    public function index(Request $request)
    {
        if ($r = $this->guard()) {
            return $r;
        }
        $q = trim((string) $request->query('q', ''));
        $cat = (string) $request->query('kat', '');
        $db = DB::connection('duckdb');
        $rows = $db->table('articles as a')->leftJoin('categories as c', 'c.category_key', '=', 'a.category_key')->select('a.article_key', 'a.title', 'a.published', 'a.on_homepage', 'a.homepage_position', 'c.title as cat', DB::raw('length(a.intro_html) as len'));
        if ($q !== '') {
            $rows->whereRaw('a.title ilike ?', ['%'.$q.'%']);
        }
        if ($cat !== '') {
            $rows->where('a.category_key', $cat);
        }
        $cats = $db->table('categories')->orderBy('title')->get(['category_key', 'title']);
        return view('admin.articles', ['rows' => $rows->orderByDesc('a.sort_at')->limit(300)->get(), 'cats' => $cats, 'q' => $q, 'cat' => $cat]);
    }
    public function edit(string $key)
    {
        if ($r = $this->guard()) {
            return $r;
        }
        $a = DB::connection('duckdb')->table('articles')->where('article_key', $key)->first();
        abort_unless($a, 404);
        return view('admin.article', ['a' => $a]);
    }
    public function update(Request $request, string $key)
    {
        if ($r = $this->guard()) {
            return $r;
        }
        $db = DB::connection('duckdb');
        abort_unless($db->table('articles')->where('article_key', $key)->exists(), 404);
        $v = $request->validate(['title' => 'required|string|max:255', 'intro_html' => 'required|string|max:200000', 'sort_at' => 'nullable|date', 'homepage_position' => 'nullable|integer|min:0|max:9999'], ['required' => 'Šis lauks ir obligāts.', 'max' => 'Teksts ir pārāk garš.']);
        $pub = $request->boolean('published') ? 'true' : 'false';
        $home = $request->boolean('on_homepage') ? 'true' : 'false';
        $db->update('update articles set title = ?, intro_html = ?, published = '.$pub.', on_homepage = '.$home.', homepage_position = ? where article_key = ?', [trim($v['title']), $v['intro_html'], $v['homepage_position'] ?? null, $key]);
        if (! empty($v['sort_at'])) {
            $db->update('update articles set sort_at = ? where article_key = ?', [\Carbon\Carbon::parse($v['sort_at'])->toDateTimeString(), $key]);
        }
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
        $db->update('update articles set sort_at = ? where article_key = ?', [now()->toDateTimeString(), $key]);
        $this->log('Raksts pacelts augšā', $key);
        return back()->with('status', 'Raksts pacelts augšā.');
    }
}
