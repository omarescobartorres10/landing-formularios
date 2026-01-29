<?php

use App\Http\Controllers\DeclaracionController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SeguimientoController;

// Redirigir la raíz a /declaracion
Route::redirect('/', '/declaracion');

// Rutas públicas (usuario externo)
Route::get('/declaracion', [DeclaracionController::class, 'create'])->name('declaracion.create');
Route::post('/declaracion', [DeclaracionController::class, 'store'])->name('declaracion.store');

// Rutas de seguimiento (público)
Route::get('/seguimiento', [SeguimientoController::class, 'index'])->name('seguimiento.index');
Route::post('/seguimiento', [SeguimientoController::class, 'verificar'])->name('seguimiento.verificar');
Route::get('/seguimiento/{codigo}', [SeguimientoController::class, 'detalle'])->name('seguimiento.detalle');
Route::post('/seguimiento/{codigo}/responder', [SeguimientoController::class, 'responder'])->name('seguimiento.responder');
Route::get('/seguimiento/{codigo}/editar', [SeguimientoController::class, 'editar'])->name('seguimiento.editar');
Route::post('/seguimiento/{codigo}/actualizar', [SeguimientoController::class, 'actualizar'])->name('seguimiento.actualizar');
Route::get('/comprobante/{codigo}', [SeguimientoController::class, 'comprobante'])->name('comprobante');

// Rutas de autenticación
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1'); // 5 intentos por minuto
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas administrativas (usuario interno - requiere autenticación)
Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/declaraciones', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/exportar', [AdminController::class, 'exportCsv'])->name('admin.export');
    Route::post('/admin/{id}/status', [AdminController::class, 'updateStatus'])->name('admin.status');
    Route::get('/admin/{id}/download', [AdminController::class, 'download'])->name('admin.download');
    Route::get('/admin/{id}/respuesta', [AdminController::class, 'verRespuesta'])->name('admin.respuesta');
    Route::get('/admin/{id}/correcciones', [AdminController::class, 'verCorrecciones'])->name('admin.correcciones');
});
