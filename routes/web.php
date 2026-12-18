<?php

use Illuminate\Support\Facades\Route;

require __DIR__.'/ajax.php';

Route::get('/', function () {
    return view('welcome');
});

Route::view('/dashboard', 'app.dashboard');
Route::view('/login', 'auth.login')->name('login');

