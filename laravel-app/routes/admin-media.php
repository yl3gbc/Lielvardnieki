<?php
use App\Http\Controllers\Admin\MediaController;
use Illuminate\Support\Facades\Route;
Route::domain('admin.lielvardnieki.online')->prefix('mediji')->name('admin.media.')->group(function () {
    Route::get('/saraksts', [MediaController::class, 'index'])->name('index');
    Route::post('/augsupielade', [MediaController::class, 'upload'])->name('upload');
});
Route::get('/media/{path}', [MediaController::class, 'show'])->where('path', '[A-Za-z0-9._/-]+')->name('media.show');
