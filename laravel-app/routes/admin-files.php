<?php
use App\Http\Controllers\Admin\FileController;
use Illuminate\Support\Facades\Route;
Route::domain('admin.lielvardnieki.online')->prefix('faili')->name('admin.files.')->group(function () {
    Route::get('/', [FileController::class, 'index'])->name('index');
    Route::post('/mape', [FileController::class, 'makeDir'])->name('mkdir');
    Route::post('/augsupielade', [FileController::class, 'upload'])->name('upload');
    Route::post('/mape/dzest', [FileController::class, 'deleteDir'])->name('rmdir');
});
