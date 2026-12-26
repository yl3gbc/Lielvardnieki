<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Support\ImageVersions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
class GalleryController extends Controller
{
    private const ROOT = 'MEDIA/galerijas';
    private function db()
    {
        return DB::connection('duckdb');
    }
    private function items(int $id)
    {
        return $this->db()->table('photo_gallery_items')->where('gallery_id', $id);
    }
    private function album(int $id)
    {
        $g = $this->db()->table('photo_galleries')->where('id', $id)->first();
        abort_unless($g, 404);
        return $g;
    }
    private function nextId(string $seq): int
    {
        return (int) $this->db()->selectOne("SELECT nextval('$seq') AS id")->id;
    }
    private function log(string $action, string $details): void
    {
        $this->db()->table('admin_activity')->insert(['user_id' => Auth::id(), 'user_name' => Auth::user()->name, 'action' => $action, 'details' => $details, 'created_at' => now()->toDateTimeString()]);
    }
    private function rules(): array
    {
        return ['title' => 'required|string|max:120', 'event_date' => 'nullable|date', 'description' => 'nullable|string|max:2000'];
    }
    public function index()
    {
        $c = '(SELECT id FROM photo_gallery_items i WHERE i.gallery_id = g.id AND i.is_hidden = false ORDER BY i.is_cover DESC, i.sort_order, i.id LIMIT 1)';
        $q = "SELECT g.*, $c AS cover_id, (SELECT count(*) FROM photo_gallery_items i WHERE i.gallery_id = g.id) AS n FROM photo_galleries g ORDER BY coalesce(g.event_date, CAST(g.created_at AS DATE)) DESC, g.id DESC";
        return view('admin.galleries', ['galleries' => $this->db()->select($q)]);
    }
    public function store(Request $r)
    {
        $v = $r->validate($this->rules());
        $id = $this->nextId('photo_galleries_seq');
        $now = now()->toDateTimeString();
        $this->db()->table('photo_galleries')->insert(['id' => $id, 'title' => trim($v['title']), 'slug' => Str::slug($v['title']).'-'.$id, 'description' => $v['description'] ?? null, 'event_date' => ($v['event_date'] ?? null) ?: now()->toDateString(), 'is_published' => false, 'sort_order' => 0, 'created_by' => Auth::id(), 'created_at' => $now, 'updated_at' => $now]);
        $this->log('Izveidots foto albums', trim($v['title']));
        return redirect()->route('admin.galleries.edit', $id)->with('status', 'Albums izveidots. Pievieno fotogrāfijas.');
    }
    public function edit(int $id)
    {
        $items = $this->items($id)->orderBy('sort_order')->orderBy('id')->get();
        return view('admin.gallery-edit', ['g' => $this->album($id), 'items' => $items]);
    }
    public function update(Request $r, int $id)
    {
        $this->album($id);
        $v = $r->validate($this->rules());
        $this->db()->table('photo_galleries')->where('id', $id)->update(['title' => trim($v['title']), 'description' => $v['description'] ?? null, 'event_date' => ($v['event_date'] ?? null) ?: now()->toDateString(), 'is_published' => $r->boolean('is_published'), 'updated_at' => now()->toDateTimeString()]);
        $this->log('Labots foto albums', $id.' '.trim($v['title']));
        return back()->with('status', 'Albums saglabāts.');
    }
    public function upload(Request $r, int $id)
    {
        $this->album($id);
        $r->validate(['photo' => 'required|file|mimes:jpg,jpeg,png,webp|max:30720'], ['mimes' => 'Atļauti jpg, png un webp attēli.', 'max' => 'Fails ir lielāks par 30 MB.', 'uploaded' => 'Fails nav augšupielādēts, serverī atļauts līdz '.ini_get('upload_max_filesize').'.']);
        $f = $r->file('photo');
        $uid = Str::lower(Str::random(12));
        $dir = self::ROOT.'/'.$id;
        $keys = ['s3_key' => "$dir/$uid.".$f->guessExtension(), 'medium_key' => "$dir/$uid-m.jpg", 'thumb_key' => "$dir/$uid-t.jpg"];
        try {
            $disk = Storage::disk('s3');
            $disk->putFileAs($dir, $f, basename($keys['s3_key']), 'private');
            $disk->put($keys['medium_key'], ImageVersions::make($f->getRealPath(), 1600), 'private');
            $disk->put($keys['thumb_key'], ImageVersions::make($f->getRealPath(), 400, 80), 'private');
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Apstrāde neizdevās: '.$e->getMessage()], 500);
        }
        $first = ! $this->items($id)->exists();
        $pid = $this->nextId('photo_gallery_items_seq');
        $now = now()->toDateTimeString();
        $this->db()->table('photo_gallery_items')->insert($keys + ['id' => $pid, 'gallery_id' => $id, 'is_cover' => $first, 'is_hidden' => false, 'sort_order' => (int) $this->items($id)->max('sort_order') + 1, 'created_at' => $now, 'updated_at' => $now]);
        return response()->json(['id' => $pid]);
    }
    public function reorder(Request $r, int $id)
    {
        foreach ((array) $r->input('ids', []) as $i => $pid) {
            $this->items($id)->where('id', (int) $pid)->update(['sort_order' => $i]);
        }
        return response()->json(['ok' => true]);
    }
    public function photoUpdate(Request $r, int $id, int $pid)
    {
        abort_unless($this->items($id)->where('id', $pid)->exists(), 404);
        $set = ['updated_at' => now()->toDateTimeString()];
        if ($r->has('title')) {
            $set['title'] = mb_substr(trim((string) $r->input('title')), 0, 200) ?: null;
        }
        if ($r->has('is_hidden')) {
            $set['is_hidden'] = $r->boolean('is_hidden');
        }
        if ($r->boolean('cover')) {
            $this->items($id)->update(['is_cover' => false]);
            $set += ['is_cover' => true, 'is_hidden' => false];
        }
        $this->items($id)->where('id', $pid)->update($set);
        return response()->json(['ok' => true]);
    }
    public function photoDelete(int $id, int $pid)
    {
        $p = $this->items($id)->where('id', $pid)->first();
        abort_unless($p, 404);
        Storage::disk('s3')->delete(array_values(array_filter([$p->s3_key, $p->medium_key, $p->thumb_key])));
        $this->items($id)->where('id', $pid)->delete();
        if ($p->is_cover && ($n = $this->items($id)->orderBy('sort_order')->first())) {
            $this->items($id)->where('id', $n->id)->update(['is_cover' => true]);
        }
        $this->log('Dzēsta foto no albuma', $id.'/'.$pid);
        return back()->with('status', 'Fotogrāfija dzēsta.');
    }
    public function destroy(int $id)
    {
        $g = $this->album($id);
        Storage::disk('s3')->deleteDirectory(self::ROOT.'/'.$id);
        $this->items($id)->delete();
        $this->db()->table('photo_galleries')->where('id', $id)->delete();
        $this->log('Dzēsts foto albums', $id.' '.$g->title);
        return redirect()->route('admin.galleries.index')->with('status', 'Albums dzēsts.');
    }
    public function image(int $pid, string $size)
    {
        $p = $this->db()->table('photo_gallery_items')->where('id', $pid)->first();
        abort_unless($p && in_array($size, ['t', 'm', 'o'], true), 404);
        $key = ['t' => $p->thumb_key, 'm' => $p->medium_key, 'o' => $p->s3_key][$size] ?: $p->s3_key;
        return redirect()->away(Storage::disk('s3')->temporaryUrl($key, now()->addMinutes(30)))->header('Cache-Control', 'private, max-age=600');
    }
}
