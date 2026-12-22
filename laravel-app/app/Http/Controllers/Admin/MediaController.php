<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
class MediaController extends Controller
{
    private const ROOT = 'MEDIA';
    private const IMG = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    private const VID = ['mp4', 'webm'];
    private function allowed(): bool
    {
        return Auth::check() && in_array(Auth::user()->role, ['super_admin', 'priest'], true);
    }
    public function index(Request $request)
    {
        abort_unless($this->allowed(), 403);
        $kinds = $request->query('tips') === 'video' ? self::VID : self::IMG;
        $out = [];
        try {
            foreach (Storage::disk('s3')->getDriver()->listContents(self::ROOT, true) as $it) {
                $ext = strtolower(pathinfo($it->path(), PATHINFO_EXTENSION));
                if ($it->isFile() && in_array($ext, $kinds, true)) {
                    $rel = substr($it->path(), strlen(self::ROOT) + 1);
                    $out[] = ['url' => '/media/'.$rel, 'name' => basename($rel), 'size' => (int) $it->fileSize(), 'time' => (int) $it->lastModified()];
                }
            }
        } catch (\Throwable $e) {
            return response()->json(['message' => 'S3 saraksts nav pieejams.'], 500);
        }
        usort($out, fn ($a, $b) => $b['time'] - $a['time']);
        return response()->json(['items' => array_slice($out, 0, 200), 'limit' => ini_get('upload_max_filesize')]);
    }
    public function upload(Request $request)
    {
        abort_unless($this->allowed(), 403);
        $request->validate(['file' => 'required|file|mimes:jpg,jpeg,png,gif,webp,mp4,webm|max:307200'], ['required' => 'Izvēlies failu.', 'uploaded' => 'Fails nav augšupielādēts, serverī atļauts līdz '.ini_get('upload_max_filesize').'.', 'mimes' => 'Atļauti attēli (jpg, png, gif, webp) un video (mp4, webm).', 'max' => 'Fails ir pārāk liels (līdz 300 MB).']);
        $f = $request->file('file');
        $ext = strtolower($f->getClientOriginalExtension());
        $sub = in_array($ext, self::VID, true) ? 'video' : 'bildes';
        $base = trim((string) preg_replace('/[^A-Za-z0-9_-]+/', '-', pathinfo(Str::ascii($f->getClientOriginalName()), PATHINFO_FILENAME)), '-');
        $name = ($base !== '' ? $base : 'fails').'.'.$ext;
        $disk = Storage::disk('s3');
        $dir = self::ROOT.'/'.$sub;
        if ($disk->exists($dir.'/'.$name)) {
            $name = pathinfo($name, PATHINFO_FILENAME).'-'.time().'.'.$ext;
        }
        if (! $disk->putFileAs($dir, $f, $name, 'private')) {
            return response()->json(['message' => 'S3 augšupielāde neizdevās.'], 500);
        }
        DB::connection('duckdb')->table('admin_activity')->insert(['user_id' => Auth::id(), 'user_name' => Auth::user()->name, 'action' => 'Augšupielādēts mediju fails', 'details' => $dir.'/'.$name, 'created_at' => now()->toDateTimeString()]);
        return response()->json(['url' => '/media/'.$sub.'/'.$name, 'name' => $name]);
    }
    public function show(string $path)
    {
        abort_if(str_contains($path, '..') || preg_match('#^[A-Za-z0-9][A-Za-z0-9._/-]*$#', $path) !== 1, 404);
        $url = Storage::disk('s3')->temporaryUrl(self::ROOT.'/'.$path, now()->addMinutes(30));
        return redirect()->away($url)->header('Cache-Control', 'public, max-age=600');
    }
}
