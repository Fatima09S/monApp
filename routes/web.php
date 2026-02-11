<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/login.html', function () {
    return view('login');
});

Route::get('/tables.html', function () {
    return view('tables');
});