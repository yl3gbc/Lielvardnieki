<?php
use App\Http\Controllers\Admin\CategoryController;
use Illuminate\Support\Facades\Route;
Route::domain('admin.lielvardnieki.online')->prefix('kategorijas')->name('admin.categories.')->group(function () {
    Route::get('/', [CategoryController::class, 'index'])->name('index');
    Route::post('/', [CategoryController::class, 'store'])->name('store');
    Route::post('/{key}', [CategoryController::class, 'update'])->where('key', '[A-Za-z0-9:_.-]+')->name('update');
    Route::post('/{key}/dzest', [CategoryController::class, 'destroy'])->where('key', '[A-Za-z0-9:_.-]+')->name('destroy');
});
