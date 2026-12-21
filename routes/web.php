<?php

use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalificacionController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\TutorController;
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

    // ── Alumnos ──
    Route::get('/alumnos', [AlumnoController::class, 'index'])->name('alumnos.index');
    Route::get('/alumnos/create', [AlumnoController::class, 'create'])->name('alumnos.create');
    Route::post('/alumnos', [AlumnoController::class, 'store'])->name('alumnos.store');
    Route::get('/alumnos/{alumno}/edit', [AlumnoController::class, 'edit'])->name('alumnos.edit');
    Route::put('/alumnos/{alumno}', [AlumnoController::class, 'update'])->name('alumnos.update');
    Route::delete('/alumnos/{alumno}', [AlumnoController::class, 'destroy'])->name('alumnos.destroy');

    // ── Tutores ──
    Route::get('/tutores', [TutorController::class, 'index'])->name('tutores.index');
    Route::get('/tutores/create', [TutorController::class, 'create'])->name('tutores.create');
    Route::post('/tutores', [TutorController::class, 'store'])->name('tutores.store');
    Route::get('/tutores/{tutor}/edit', [TutorController::class, 'edit'])->name('tutores.edit');
    Route::put('/tutores/{tutor}', [TutorController::class, 'update'])->name('tutores.update');
    Route::delete('/tutores/{tutor}', [TutorController::class, 'destroy'])->name('tutores.destroy');

    // Rutas placeholder — se implementarán en la Fase 1
    Route::get('/grupos', fn () => view('panel'))->name('grupos');
    Route::get('/asistencia', fn () => view('panel'))->name('asistencia');
    Route::get('/tramites', fn () => view('panel'))->name('tramites');
    Route::get('/reportes', fn () => view('panel'))->name('reportes');
    Route::get('/usuarios', fn () => view('panel'))->name('usuarios');
});
