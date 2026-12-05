<?php
use App\Http\Controllers\Admin\CalendarController;
use Illuminate\Support\Facades\Route;

Route::domain('admin.lielvardnieki.online')->prefix('kalendars')->name('admin.calendar.')->group(function () {
    Route::get('/', [CalendarController::class, 'index'])->name('index');
    Route::post('/', [CalendarController::class, 'update'])->name('update');
});
