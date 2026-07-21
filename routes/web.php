<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/caboverde', function () {
    return view('caboverde');
})->name('caboverde');
