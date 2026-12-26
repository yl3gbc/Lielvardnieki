<?php
use App\Http\Controllers\Admin\SystemController;
use Illuminate\Support\Facades\Route;
Route::group(['domain' => 'admin.lielvardnieki.online', 'prefix' => 'sistema', 'as' => 'admin.system.'], function () {
    Route::get('/duckdb', [SystemController::class, 'duckdb'])->name('duckdb');
    Route::get('/konfiguracija', [SystemController::class, 'config'])->name('config');
});
