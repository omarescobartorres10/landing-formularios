<?php

use App\Http\Controllers\DeclaracionController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SeguimientoController;
use App\Http\Controllers\EstadoCuentaController;
use App\Http\Controllers\TramiteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ComprobantePagoController;

// Landing page - Servicios en Línea
Route::get('/', function () {
    return view('declaracion.landing');
})->name('landing');

// Rutas públicas (usuario externo)
Route::get('/declaracion', [DeclaracionController::class, 'create'])->name('declaracion.create');
Route::post('/declaracion', [DeclaracionController::class, 'store'])->name('declaracion.store');
Route::get('/declaracion/enviada/{token}', [DeclaracionController::class, 'success'])->name('declaracion.success');
Route::get('/declaracion/correccion', [SeguimientoController::class, 'formularioCorreccion'])->name('declaracion.correccion');
Route::post('/declaracion/correccion', [SeguimientoController::class, 'verificarCorreccion'])
    ->middleware('throttle:5,1')
    ->name('declaracion.correccion.verificar');

// Estados de Cuenta en Línea (público)
Route::get('/estados-cuenta', [EstadoCuentaController::class, 'create'])->name('estados-cuenta.create');
Route::post('/estados-cuenta', [EstadoCuentaController::class, 'store'])->name('estados-cuenta.store');

// Trámites Municipales (público)
Route::get('/tramites', [TramiteController::class, 'create'])->name('tramites.create');
Route::post('/tramites', [TramiteController::class, 'store'])->name('tramites.store');

// Comprobante de Pago (público)
Route::get('/comprobante-pago', [ComprobantePagoController::class, 'index'])->name('comprobante-pago.index');
Route::post('/comprobante-pago', [ComprobantePagoController::class, 'upload'])->name('comprobante-pago.upload');

// Rutas de seguimiento (público)
Route::get('/seguimiento', [SeguimientoController::class, 'index'])->name('seguimiento.index');
Route::post('/seguimiento', [SeguimientoController::class, 'verificar'])->name('seguimiento.verificar');
Route::get('/seguimiento/{codigo}', [SeguimientoController::class, 'detalle'])->name('seguimiento.detalle');
Route::post('/seguimiento/{codigo}/responder', [SeguimientoController::class, 'responder'])->name('seguimiento.responder');
Route::get('/seguimiento/{codigo}/editar', [SeguimientoController::class, 'editar'])->name('seguimiento.editar');
Route::post('/seguimiento/{codigo}/actualizar', [SeguimientoController::class, 'actualizar'])->name('seguimiento.actualizar');
Route::get('/comprobante/{codigo}', [SeguimientoController::class, 'comprobante'])->name('comprobante');
Route::get('/seguimiento/adjunto/{id}', [SeguimientoController::class, 'verAdjuntoAdmin'])->name('seguimiento.adjunto');
Route::get('/seguimiento/adjunto-ec/{id}', [EstadoCuentaController::class, 'verAdjuntoAdminEC'])->name('seguimiento.adjunto-ec');
Route::get('/seguimiento/adjunto-tramite/{id}', [TramiteController::class, 'verAdjuntoAdminTramite'])->name('seguimiento.adjunto-tramite');

// Rutas de autenticación
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1'); // 5 intentos por minuto
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas administrativas (usuario interno - requiere autenticación)
Route::middleware(['auth', \App\Http\Middleware\NoCacheAuth::class])->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/declaraciones', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/reportes', [AdminController::class, 'reportes'])->name('admin.reportes');
    Route::get('/admin/exportar', [AdminController::class, 'exportExcel'])->name('admin.export');
    Route::patch('/admin/{id}/status', [AdminController::class, 'updateStatus'])->name('admin.status');
    Route::get('/admin/{id}/download', [AdminController::class, 'download'])->name('admin.download');
    Route::get('/admin/{id}/respuesta', [AdminController::class, 'verRespuesta'])->name('admin.respuesta');
    Route::get('/admin/{id}/correcciones', [AdminController::class, 'verCorrecciones'])->name('admin.correcciones');
    Route::get('/admin/adjuntos/{id}/ver', [AdminController::class, 'verAdjunto'])->name('admin.adjunto.ver');
    Route::get('/admin/ec-adjuntos/{id}/ver', [EstadoCuentaController::class, 'verAdjuntoAdminEC'])->name('admin.ec-adjunto.ver');
    Route::get('/admin/tramite-adjuntos/{id}/ver', [TramiteController::class, 'verAdjuntoAdminTramite'])->name('admin.tramite-adjunto.ver');
    
    // Estados de Cuenta - Panel Admin
    Route::get('/admin/estados-cuenta', [EstadoCuentaController::class, 'adminIndex'])->name('admin.estados-cuenta');
    Route::get('/admin/estados-cuenta/exportar', [EstadoCuentaController::class, 'exportExcel'])->name('admin.estados-cuenta.export');
    Route::patch('/admin/estados-cuenta/{id}/status', [EstadoCuentaController::class, 'updateStatus'])->name('admin.estados-cuenta.update-status');
    Route::get('/admin/estados-cuenta/{id}/download/{tipo}', [EstadoCuentaController::class, 'download'])->name('admin.estados-cuenta.download');

    // Trámites Municipales - Panel Admin
    Route::get('/admin/tramites/dashboard', [TramiteController::class, 'dashboard'])->name('admin.tramites.dashboard');
    Route::get('/admin/tramites', [TramiteController::class, 'adminIndex'])->name('admin.tramites');
    Route::get('/admin/tramites/exportar', [TramiteController::class, 'exportExcel'])->name('admin.tramites.export');
    Route::patch('/admin/tramites/{id}/status', [TramiteController::class, 'updateStatus'])->name('admin.tramites.update-status');
    Route::get('/admin/tramites/{id}/download/{tipo}', [TramiteController::class, 'download'])->name('admin.tramites.download');
    Route::post('/admin/tramites/{id}/reenviar-recibo', [TramiteController::class, 'reenviarRecibo'])->name('admin.tramites.reenviar-recibo');

    // Gestión de Usuarios (solo admin)
    Route::get('/admin/usuarios', [UserController::class, 'index'])->name('admin.usuarios');
    Route::post('/admin/usuarios', [UserController::class, 'store'])->name('admin.usuarios.store');
    Route::put('/admin/usuarios/{id}', [UserController::class, 'update'])->name('admin.usuarios.update');
    Route::delete('/admin/usuarios/{id}', [UserController::class, 'destroy'])->name('admin.usuarios.destroy');
    
    // Ver comprobantes de pago (solo admin)
    Route::get('/admin/comprobante/{tipo}/{id}', [ComprobantePagoController::class, 'viewComprobante'])->name('admin.comprobante.view');
    Route::delete('/admin/comprobante/{tipo}/{id}', [ComprobantePagoController::class, 'destroy'])->name('admin.comprobante.destroy');
});

// Test de correos (solo en entornos no productivos)
if (app()->environment('local', 'staging', 'testing')) {
    require __DIR__ . '/test-email.php';
}
