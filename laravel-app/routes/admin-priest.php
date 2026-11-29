<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB, Hash, Route};
Route::domain('admin.lielvardnieki.online')->group(function () {
    Route::get('/priestera-konts', function () {
        if (!Auth::check()) return redirect()->route('admin.login');
        abort_unless(Auth::user()->role === 'super_admin', 403);
        return view('admin.priest', ['exists' => DB::table('users')->count() !== 1]);
    })->name('admin.priest');
    Route::post('/priestera-konts', function (Request $r) {
        if (!Auth::check()) return redirect()->route('admin.login');
        abort_unless(Auth::user()->role === 'super_admin', 403);
        $v = $r->validate(['name'=>'required|string|max:255|unique:users,name','email'=>'required|email|max:255|unique:users,email','password'=>'required|string|min:12|confirmed'], ['required'=>'Šis lauks ir obligāts.','email'=>'Nepareizs e-pasts.','unique'=>'Šī vērtība jau ir izmantota.','min'=>'Parolei jābūt vismaz 12 rakstzīmēm.','confirmed'=>'Paroles nesakrīt.']);
        $created = DB::transaction(function () use ($v) {
            DB::table('users')->where('id', Auth::id())->lockForUpdate()->first();
            if (DB::table('users')->count() !== 1) return false;
            DB::table('users')->insert(['name'=>$v['name'],'email'=>$v['email'],'password'=>Hash::make($v['password']),'role'=>'priest','created_at'=>now(),'updated_at'=>now()]);
            return true;
        });
        return $created ? redirect()->route('admin.priest')->with('status', 'Priestera konts izveidots.') : back()->withErrors(['name'=>'Otrais konts jau pastāv.']);
    })->middleware('throttle:5,1')->name('admin.priest.store');
});
