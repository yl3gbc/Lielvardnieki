<?php
use App\Http\Controllers\Admin\PdfLinkController;
use Illuminate\Support\Facades\Route;
Route::domain('admin.lielvardnieki.online')->prefix('mediji')->name('admin.pdf.')->group(function () {
    Route::get('/pdf', [PdfLinkController::class, 'index'])->name('index');
    Route::post('/pdf-augsupielade', [PdfLinkController::class, 'upload'])->name('upload');
});
Route::get('/pdf/{path}', [PdfLinkController::class, 'show'])->where('path', '[A-Za-z0-9._ /-]+')->name('pdf.show');
