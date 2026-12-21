<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalificacionController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\PanelController;
use Illuminate\Support\Facades\Route;

// ── Autenticación ──
Route::get('/', fn () => redirect()->route('login'))->name('home');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ── Recuperación de contraseña ──
Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
});

// ── Panel (requiere sesión) ──
Route::middleware('auth')->group(function () {
    Route::get('/panel', [PanelController::class, 'index'])->name('panel');
    Route::get('/calificaciones', [CalificacionController::class, 'index'])->name('calificaciones');

    // Rutas placeholder — se implementarán en la Fase 1
    Route::get('/alumnos', fn () => view('panel'))->name('alumnos');
    Route::get('/grupos', fn () => view('panel'))->name('grupos');
    Route::get('/asistencia', fn () => view('panel'))->name('asistencia');
    Route::get('/tramites', fn () => view('panel'))->name('tramites');
    Route::get('/reportes', fn () => view('panel'))->name('reportes');
    Route::get('/usuarios', fn () => view('panel'))->name('usuarios');
});
