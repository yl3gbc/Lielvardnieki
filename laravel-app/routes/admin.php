<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
Route::domain('admin.lielvardnieki.online')->name('admin.')->group(function () {
  Route::get('/', fn() => Auth::check() ? redirect()->route('admin.panel') : view('admin.login'))->name('login');
  Route::post('/login', function (Request $r) {
    $v = $r->validate(['username'=>'required|string|max:255', 'password'=>'required|string']);
    if (!Auth::attempt(['name'=>$v['username'], 'password'=>$v['password']])) return back()->withErrors(['username'=>'Nepareizs lietotājvārds vai parole.'])->onlyInput('username');
    if (!in_array(Auth::user()->role, ['super_admin','priest'], true)) { Auth::logout(); return back()->withErrors(['username'=>'Nepareizs lietotājvārds vai parole.']); }
    $r->session()->regenerate(); return redirect()->route('admin.panel');
  })->middleware('throttle:5,1')->name('authenticate');
  Route::get('/panelis', fn() => Auth::check() && in_array(Auth::user()->role, ['super_admin','priest'], true) ? view('admin.panel') : redirect()->route('admin.login'))->name('panel');
  Route::post('/logout', function (Request $r) {
    if (!Auth::check()) return redirect()->route('admin.login');
    Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken();
    return redirect()->route('admin.login');
  })->name('logout');
});
