<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB, Route, Storage};
use Illuminate\Support\Str;
Route::domain('admin.lielvardnieki.online')->group(function () {
    Route::get('/foto-galerijas', function () {
        if (!Auth::check()) return redirect()->route('admin.login');
        abort_unless(in_array(Auth::user()->role, ['super_admin','priest'], true), 403);
        $galleries = DB::connection('duckdb')->table('photo_galleries')->orderByDesc('id')->get();
        return view('admin.galleries', compact('galleries'));
    })->name('admin.galleries.index');
    Route::post('/foto-galerijas', function (Request $r) {
        if (!Auth::check()) return redirect()->route('admin.login');
        abort_unless(in_array(Auth::user()->role, ['super_admin','priest'], true), 403);
        $v = $r->validate(['title'=>'required|string|max:120','photos'=>'required|array|min:1|max:12','photos.*'=>'required|image|mimes:jpg,jpeg,png,webp,gif|max:10240']);
        $db = DB::connection('duckdb'); $now = now();
        $id = $db->table('photo_galleries')->insertGetId(['title'=>$v['title'],'slug'=>Str::slug($v['title']).'-'.Str::lower(Str::random(8)),'is_published'=>false,'created_by'=>Auth::id(),'created_at'=>$now,'updated_at'=>$now]);
        foreach ($r->file('photos') as $i => $photo) {
            $key = Storage::disk('s3')->putFile('galerijas/'.$id, $photo, 'private');
            if (!$key) throw new RuntimeException('S3 augšupielāde neizdevās.');
            $db->table('photo_gallery_items')->insert(['gallery_id'=>$id,'s3_key'=>$key,'sort_order'=>$i,'is_cover'=>$i===0,'created_at'=>$now,'updated_at'=>$now]);
        }
        return redirect()->route('admin.galleries.index')->with('status','Galerija saglabāta kā melnraksts.');
    })->middleware('throttle:5,1')->name('admin.galleries.store');
});