<?php

use App\Http\Controllers\Ajax\AuthController;
use App\Http\Controllers\Ajax\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| AJAX Routes (Data & Action Endpoints)
|--------------------------------------------------------------------------
| Semua endpoint pengambilan data dan aksi mutasi (GET/POST/PUT/DELETE)
| berada di sini dengan prefix /ajax.
*/

Route::prefix('ajax')->name('ajax.')->group(function () {
    Route::get('/test', function () {
        return response()->json([
            'message' => 'ajax test success',
        ]);
    })->name('test');

    Route::middleware('guest')->group(function () {
        Route::post('/login', [AuthController::class, 'login'])->name('login');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::post('/', [UserController::class, 'store'])->name('store');
            Route::get('/{user}', [UserController::class, 'show'])->whereNumber('user')->name('show');
            Route::put('/{user}', [UserController::class, 'update'])->whereNumber('user')->name('update');
            Route::delete('/{user}', [UserController::class, 'destroy'])->whereNumber('user')->name('destroy');
        });
    });

});
