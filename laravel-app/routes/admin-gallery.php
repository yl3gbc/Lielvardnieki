<?php
use App\Http\Controllers\Admin\GalleryController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
$guard = function ($request, $next) {
    if (! Auth::check()) {
        return redirect()->route('admin.login');
    }
    abort_unless(in_array(Auth::user()->role, ['super_admin', 'priest'], true), 403);
    return $next($request);
};
Route::group(['domain' => 'admin.lielvardnieki.online', 'middleware' => [$guard], 'prefix' => 'foto-galerijas', 'as' => 'admin.galleries.'], function () {
    Route::get('/', [GalleryController::class, 'index'])->name('index');
    Route::post('/', [GalleryController::class, 'store'])->name('store');
    Route::get('/foto/{pid}/{size}', [GalleryController::class, 'image'])->whereNumber('pid')->name('image');
    Route::get('/{id}', [GalleryController::class, 'edit'])->whereNumber('id')->name('edit');
    Route::post('/{id}', [GalleryController::class, 'update'])->whereNumber('id')->name('update');
    Route::post('/{id}/augsupielade', [GalleryController::class, 'upload'])->whereNumber('id')->name('upload');
    Route::post('/{id}/seciba', [GalleryController::class, 'reorder'])->whereNumber('id')->name('reorder');
    Route::post('/{id}/foto/{pid}', [GalleryController::class, 'photoUpdate'])->whereNumber(['id', 'pid'])->name('photo');
    Route::post('/{id}/foto/{pid}/dzest', [GalleryController::class, 'photoDelete'])->whereNumber(['id', 'pid'])->name('photo.delete');
    Route::post('/{id}/dzest', [GalleryController::class, 'destroy'])->whereNumber('id')->name('destroy');
});
