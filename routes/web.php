<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Portada pública de Café BLCK CO.
Route::get('/', [HomeController::class, 'index'])->name('inicio');

// Acceso para visitantes que aún no han iniciado sesión.
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

// Secciones disponibles únicamente para usuarios autenticados.
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/acerca', [DashboardController::class, 'acerca'])->name('acerca');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
