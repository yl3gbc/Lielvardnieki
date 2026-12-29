<?php

use Illuminate\Support\Facades\Route;

require __DIR__.'/admin.php';
require __DIR__.'/admin-priest.php';
require __DIR__.'/public-gallery.php';
require __DIR__.'/admin-gallery.php';

Route::get('/', function () {
    return view('welcome');
});

require __DIR__.'/public-live.php';
require __DIR__.'/admin-menu.php';
require __DIR__.'/admin-calendar.php';
require __DIR__.'/admin-files.php';
require __DIR__.'/public-menu.php';
require __DIR__.'/admin-articles.php';

require __DIR__.'/admin-categories.php';

require __DIR__.'/admin-media.php';

require __DIR__.'/admin-pdf.php';
require __DIR__.'/admin-system.php';
