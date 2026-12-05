<?php

use App\Http\Controllers\Admin\MenuController;
use Illuminate\Support\Facades\Route;

Route::domain('admin.lielvardnieki.online')->prefix('izvelnes')->name('admin.menus.')->group(function () {
    Route::get('/', [MenuController::class, 'index'])->name('index');
    Route::post('/', [MenuController::class, 'storeMenu'])->name('store');
    Route::get('/{key}', [MenuController::class, 'show'])->name('show');
    Route::post('/{key}/punkti', [MenuController::class, 'storeItem'])->name('items.store');
    Route::post('/{key}/punkti/{id}', [MenuController::class, 'updateItem'])->name('items.update');
    Route::post('/{key}/punkti/{id}/kustinat', [MenuController::class, 'moveItem'])->name('items.move');
});
