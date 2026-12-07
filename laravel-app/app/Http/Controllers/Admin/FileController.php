<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
class FileController extends Controller
{
private const DIR = 'PDF';
private function guard()
{
if (! Auth::check()) {
return redirect()->route('admin.login');
        }
        abort_unless(in_array(Auth::user()->role, ['super_admin', 'priest'], true), 403);
        return null;
    }
    private function dir(Request $request): string
    {
        $parts = array_values(array_filter(explode('/', (string) $request->input('dir', '')), fn ($p) => $p !== ''));
        abort_if(count($parts) > 5, 404);
        foreach ($parts as $p) {
            abort_unless(preg_match('/^[A-Za-z0-9][A-Za-z0-9._ -]*$/', $p) === 1, 404);
        }
        return implode('/', array_merge([self::DIR], $parts));
    }
    private function rel(string $dir): string
    {
        return trim(substr($dir, strlen(self::DIR)), '/');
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
        $dir = $this->dir($request);
        $dirs = [];
        $files = [];
        $error = null;
        try {
            foreach (Storage::disk('s3')->getDriver()->listContents($dir, false) as $it) {
                $name = basename(rtrim($it->path(), '/'));
                if ($name === '' || rtrim($it->path(), '/') === $dir) {
                    continue;
                }
                if ($it->isDir()) {
                    $dirs[] = $name;
                } else {
                    $files[] = ['key' => $it->path(), 'name' => $name, 'size' => (int) $it->fileSize()];
                }
            }
        } catch (\Throwable $e) {
            $error = 'S3 saraksts nav pieejams: '.$e->getMessage();
        }
        sort($dirs, SORT_NATURAL | SORT_FLAG_CASE);
        usort($files, fn ($a, $b) => strnatcasecmp($a['name'], $b['name']));
        $used = DB::connection('duckdb')->table('menu_items')->whereNotNull('s3_key')->pluck('title', 's3_key');
        return view('admin.files', ['rel' => $this->rel($dir), 'dirs' => $dirs, 'files' => $files, 'used' => $used, 'error' => $error]);
    }
    public function makeDir(Request $request)
    {
        if ($r = $this->guard()) {
            return $r;
        }
        $dir = $this->dir($request);
        $v = $request->validate(['name' => ['required', 'regex:/^[A-Za-z0-9][A-Za-z0-9._ -]{0,60}$/']], ['required' => 'Ieraksti mapes nosaukumu.', 'regex' => 'Nosaukumā atļauti burti bez garumzīmēm, cipari, atstarpe, punkts, mīnuss un apakšsvītra.']);
        if (! Storage::disk('s3')->makeDirectory($dir.'/'.$v['name'])) {
            return back()->withErrors(['name' => 'Mapi neizdevās izveidot.']);
        }
        $this->log('Izveidota S3 mape', $dir.'/'.$v['name']);
        return redirect()->route('admin.files.index', ['dir' => $this->rel($dir.'/'.$v['name'])])->with('status', 'Mape izveidota.');
    }
    public function upload(Request $request)
    {
        if ($r = $this->guard()) {
            return $r;
        }
        $dir = $this->dir($request);
        $request->validate(['files' => 'required|array|min:1|max:30', 'files.*' => 'file|mimes:pdf|max:51200'], ['required' => 'Izvēlies failus.', 'mimes' => 'Atļauts tikai PDF.', 'max' => 'Fails ir pārāk liels (līdz 50 MB).']);
        $disk = Storage::disk('s3');
        $saved = [];
        foreach ($request->file('files') as $f) {
            $name = ltrim(preg_replace('/[^A-Za-z0-9._ -]/', '_', Str::ascii($f->getClientOriginalName())), '.');
            if ($disk->exists($dir.'/'.$name)) {
                $name = pathinfo($name, PATHINFO_FILENAME).'-'.time().'.pdf';
            }
            if (! $disk->putFileAs($dir, $f, $name, 'private')) {
                return back()->withErrors(['files' => 'S3 augšupielāde neizdevās: '.$name]);
            }
            $saved[] = $name;
        }
        $this->log('Augšupielādēti PDF faili', $dir.': '.implode(', ', $saved));
        return redirect()->route('admin.files.index', ['dir' => $this->rel($dir)])->with('status', 'Augšupielādēti faili: '.count($saved));
    }
    public function deleteDir(Request $request)
    {
        if ($r = $this->guard()) { return $r; }
        $dir = $this->dir($request);
        abort_if($dir === self::DIR, 404);
        $disk = Storage::disk('s3');
        foreach ($disk->getDriver()->listContents($dir, false) as $it) {
            if (rtrim($it->path(), '/') !== $dir) {
                return back()->withErrors(['dir' => 'Mape nav tukša, dzēšana atcelta.']);
            }
        }
        $disk->deleteDirectory($dir);
        $this->log('Dzēsta S3 mape', $dir);
        return redirect()->route('admin.files.index', ['dir' => $this->rel(dirname($dir))])->with('status', 'Mape dzēsta.');
    }
}
