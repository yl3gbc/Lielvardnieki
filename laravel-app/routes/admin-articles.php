<?php
use App\Http\Controllers\Admin\ArticleController;
use Illuminate\Support\Facades\Route;
Route::domain('admin.lielvardnieki.online')->prefix('raksti')->name('admin.articles.')->group(function () {
    Route::get('/', [ArticleController::class, 'index'])->name('index');
    Route::get('/jauns', [ArticleController::class, 'create'])->name('create');
    Route::post('/jauns', [ArticleController::class, 'store'])->name('store');
    Route::get('/{key}', [ArticleController::class, 'edit'])->where('key', '[A-Za-z0-9:_.-]+')->name('edit');
    Route::post('/{key}', [ArticleController::class, 'update'])->where('key', '[A-Za-z0-9:_.-]+')->name('update');
    Route::post('/{key}/pacelt', [ArticleController::class, 'lift'])->where('key', '[A-Za-z0-9:_.-]+')->name('lift');
    Route::post('/{key}/mainit', [ArticleController::class, 'flip'])->where('key', '[A-Za-z0-9:_.-]+')->name('flip');
});
