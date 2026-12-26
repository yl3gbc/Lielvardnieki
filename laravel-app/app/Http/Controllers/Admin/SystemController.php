<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
class SystemController extends Controller
{
    private function guard()
    {
        if (! Auth::check()) {
            return redirect()->route('admin.login');
        }
        abort_unless(Auth::user()->role === 'super_admin', 403);
        return null;
    }
    public function duckdb()
    {
        if ($r = $this->guard()) {
            return $r;
        }
        $db = DB::connection('duckdb');
        $file = (string) config('database.connections.duckdb.database');
        $tables = [];
        foreach ($db->select("select table_name from information_schema.tables where table_schema = 'main' order by table_name") as $t) {
            $tables[$t->table_name] = (int) $db->selectOne('select count(*) as n from "'.$t->table_name.'"')->n;
        }
        $ext = $db->select('select extension_name, loaded, installed from duckdb_extensions() where loaded or installed order by extension_name');
        $ver = $db->selectOne('select version() as v')->v;
        return view('admin.system-duckdb', ['version' => $ver, 'file' => $file, 'size' => is_file($file) ? filesize($file) : null, 'tables' => $tables, 'ext' => $ext]);
    }
    public function config(Request $request)
    {
        if ($r = $this->guard()) {
            return $r;
        }
        $s3 = null;
        if ($request->boolean('s3')) {
            $dirs = 0;
            $files = 0;
            $bytes = 0;
            try {
                foreach (Storage::disk('s3')->getDriver()->listContents('', true) as $it) {
                    if ($it->isDir()) {
                        $dirs++;
                    } else {
                        $files++;
                        $bytes += (int) $it->fileSize();
                    }
                }
                $s3 = compact('dirs', 'files', 'bytes');
            } catch (\Throwable $e) {
                $s3 = ['error' => 'S3 saraksts nav pieejams.'];
            }
        }
        $ini = [];
        foreach (['upload_max_filesize', 'post_max_size', 'memory_limit', 'max_execution_time', 'max_file_uploads'] as $k) {
            $ini[$k] = ini_get($k);
        }
        $data = ['php' => PHP_VERSION, 'sapi' => PHP_SAPI, 'laravel' => app()->version(), 'env' => app()->environment(), 'os' => php_uname('s').' '.php_uname('r'), 'tz' => config('app.timezone')];
        $data += ['free' => (float) disk_free_space('/'), 'total' => (float) disk_total_space('/'), 'ini' => $ini, 'ext' => get_loaded_extensions(), 's3' => $s3];
        $data += ['bucket' => config('filesystems.disks.s3.bucket'), 'region' => config('filesystems.disks.s3.region')];
        return view('admin.system-config', $data);
    }
}
