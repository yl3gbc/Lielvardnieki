<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
class PdfLinkController extends Controller
{
    private function allowed(): bool
    {
        return Auth::check() && in_array(Auth::user()->role, ['super_admin', 'priest'], true);
    }
    private function link(string $rel): string
    {
        return '/pdf/'.implode('/', array_map('rawurlencode', explode('/', $rel)));
    }
    public function index()
    {
        abort_unless($this->allowed(), 403);
        $out = [];
        try {
            foreach (Storage::disk('s3')->getDriver()->listContents('PDF', true) as $it) {
                if ($it->isFile() && strtolower(pathinfo($it->path(), PATHINFO_EXTENSION)) === 'pdf') {
                    $rel = substr($it->path(), 4);
                    $out[] = ['url' => $this->link($rel), 'name' => $rel];
                }
            }
        } catch (\Throwable $e) {
            return response()->json(['message' => 'S3 saraksts nav pieejams.'], 500);
        }
        usort($out, fn ($a, $b) => strnatcasecmp($a['name'], $b['name']));
        return response()->json(['items' => array_slice($out, 0, 500), 'limit' => ini_get('upload_max_filesize')]);
    }
    public function upload(Request $request)
    {
        abort_unless($this->allowed(), 403);
        $request->validate(['file' => 'required|file|mimes:pdf|max:51200'], ['required' => 'Izvēlies failu.', 'uploaded' => 'Fails nav augšupielādēts, serverī atļauts līdz '.ini_get('upload_max_filesize').'.', 'mimes' => 'Atļauts tikai PDF.', 'max' => 'Fails ir pārāk liels (līdz 50 MB).']);
        $f = $request->file('file');
        $base = trim((string) preg_replace('/[^A-Za-z0-9_-]+/', '-', pathinfo(Str::ascii($f->getClientOriginalName()), PATHINFO_FILENAME)), '-');
        $name = ($base !== '' ? $base : 'dokuments').'.pdf';
        $disk = Storage::disk('s3');
        if ($disk->exists('PDF/Raksti/'.$name)) {
            $name = pathinfo($name, PATHINFO_FILENAME).'-'.time().'.pdf';
        }
        if (! $disk->putFileAs('PDF/Raksti', $f, $name, 'private')) {
            return response()->json(['message' => 'S3 augšupielāde neizdevās.'], 500);
        }
        DB::connection('duckdb')->table('admin_activity')->insert(['user_id' => Auth::id(), 'user_name' => Auth::user()->name, 'action' => 'Augšupielādēts PDF no raksta', 'details' => 'PDF/Raksti/'.$name, 'created_at' => now()->toDateTimeString()]);
        return response()->json(['url' => $this->link('Raksti/'.$name), 'name' => $name]);
    }
    public function show(string $path)
    {
        abort_if(str_contains($path, '..') || preg_match('#^[A-Za-z0-9][A-Za-z0-9._ /-]*$#', $path) !== 1, 404);
        $url = Storage::disk('s3')->temporaryUrl('PDF/'.$path, now()->addMinutes(30), ['ResponseContentType' => 'application/pdf', 'ResponseContentDisposition' => 'inline']);
        return redirect()->away($url)->header('Cache-Control', 'public, max-age=600');
    }
}
