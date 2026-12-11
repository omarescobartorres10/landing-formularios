<?php

/*
 * Script de prueba para diagnosticar problemas de correo
 * 
 * Este script prueba el envío de correos para identificar
 * si el problema es con Gmail o con la configuración de Laravel
 */

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

// Ruta: /admin/test-email
Route::get('/admin/test-email', function () {
    $destinatario = 'omaralbertoescobartorres7@gmail.com';

    try {
        Mail::raw('Este es un correo de prueba.', function ($message) use ($destinatario) {
            $message->to($destinatario)
                ->subject('Correo de prueba - Alcaldía');
        });

        Log::info('Correo de prueba aceptado por el transporte de correo.', [
            'destinatario' => $destinatario,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'El transporte de correo aceptó el mensaje de prueba.',
            'destinatario' => $destinatario,
        ]);

    } catch (\Throwable $e) {
        Log::error('No se pudo enviar el correo de prueba.', [
            'destinatario' => $destinatario,
            'exception' => get_class($e),
            'error' => $e->getMessage(),
        ]);

        return response()->json([
            'status' => 'error',
            'message' => 'No se pudo enviar el correo de prueba. Revisa la configuración SMTP y storage/logs/laravel.log.',
        ], 500);
    }

})->middleware('auth');
