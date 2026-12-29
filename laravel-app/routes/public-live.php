<?php

use Illuminate\Support\Facades\Route;

Route::get('/tiesraide', function () {
    return view('welcome', ['livePage' => true]);
});
