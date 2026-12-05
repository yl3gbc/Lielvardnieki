<?php

use Illuminate\Support\Facades\Route;

require __DIR__.'/admin.php';
require __DIR__.'/admin-priest.php';
require __DIR__.'/public-gallery.php';
require __DIR__.'/admin-gallery.php';

Route::get('/', function () {
    return view('welcome');
});
