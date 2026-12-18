<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes (Khusus Render View)
|--------------------------------------------------------------------------
| Semua action data (GET data, POST, PUT, DELETE) wajib ditempatkan di
| routes/ajax.php dengan prefix /ajax. Halaman dirender terlebih dahulu,
| lalu data dimuat melalui AJAX.
*/

require __DIR__.'/ajax.php';

Route::redirect('/', '/dashboard');
Route::view('/maintenance', 'errors.503')->name('maintenance');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
});

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'app.dashboard')->name('dashboard');

    Route::prefix('users')->name('users.')->group(function () {
        Route::view('/', 'app.users.index')->name('index');
        Route::view('/create', 'app.users.create')->name('create');
        Route::get('/{id}/edit', fn (int $id) => view('app.users.edit', ['userId' => $id]))
            ->whereNumber('id')
            ->name('edit');
    });
});
