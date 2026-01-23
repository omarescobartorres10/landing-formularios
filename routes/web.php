<?php

use App\Http\Controllers\DeclaracionController;

// Redirigir la raíz a /declaracion
Route::redirect('/', '/declaracion');

Route::get('/declaracion', [DeclaracionController::class, 'create']);
Route::post('/declaracion', [DeclaracionController::class, 'store']);
