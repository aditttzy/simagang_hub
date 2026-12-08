<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return redirect()->route('siswa.index');
    })->name('dashboard');

    Route::get('/siswa', [SiswaController::class, 'index'])
        ->name('siswa.index');

    Route::get('/siswa/data', [SiswaController::class, 'data'])
        ->name('siswa.data');

    Route::post('/siswa', [SiswaController::class, 'store'])
        ->name('siswa.store');

    Route::get('/siswa/{siswa}', [SiswaController::class, 'show'])
        ->name('siswa.show');

    Route::put('/siswa/{siswa}', [SiswaController::class, 'update'])
        ->name('siswa.update');

    Route::delete('/siswa/{siswa}', [SiswaController::class, 'destroy'])
        ->name('siswa.destroy');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
