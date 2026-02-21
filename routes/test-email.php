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
    
    // Cambiar estos valores por los correos reales
    $correoUsuario = 'mrprogramador1@gmail.com'; // Correo del usuario que no recibe emails
    $correoAdmin = env('MAIL_JEFES', env('MAIL_USERNAME'));
    
    Log::info('=== INICIANDO TEST DE CORREO ===', [
        'destinatario' => $correoUsuario,
        'admin' => $correoAdmin,
        'mail_from' => env('MAIL_FROM_ADDRESS'),
        'mail_driver' => env('MAIL_MAILER'),
    ]);
    
    try {
        // TEST 1: Enviar solo al usuario (sin BCC)
        Log::info('TEST 1: Enviando solo al usuario (sin BCC)');
        Mail::raw('Este es un correo de prueba SIN BCC. Si recibes esto, el problema es con BCC.', function ($message) use ($correoUsuario) {
            $message->to($correoUsuario)
                    ->subject('TEST 1: Correo sin BCC - Alcaldía');
        });
        
        sleep(2);
        
        // TEST 2: Enviar con BCC al admin
        Log::info('TEST 2: Enviando con BCC al admin');
        $copias = explode(',', $correoAdmin);
        $copias = array_map('trim', $copias);
        
        Mail::raw('Este es un correo de prueba CON BCC al admin. Si el admin lo recibe pero tú no, hay problema con Gmail + BCC.', function ($message) use ($correoUsuario, $copias) {
            $message->to($correoUsuario)
                    ->bcc($copias)
                    ->subject('TEST 2: Correo con BCC - Alcaldía');
        });
        
        sleep(2);
        
        // TEST 3: Enviar usando el Mailable real
        Log::info('TEST 3: Usando el Mailable EstadoCuentaEstadoActualizado');
        
        // Buscar un estado de cuenta de prueba
        $estadoCuenta = \App\Models\EstadoCuenta::latest()->first();
        
        if ($estadoCuenta) {
            // Cambiar temporalmente el correo
            $correoOriginal = $estadoCuenta->correo;
            $estadoCuenta->correo = $correoUsuario;
            
            Mail::to($correoUsuario)
                ->bcc($copias)
                ->send(new \App\Mail\EstadoCuentaEstadoActualizado($estadoCuenta, null));
            
            // Restaurar correo original
            $estadoCuenta->correo = $correoOriginal;
        }
        
        Log::info('=== TESTS COMPLETADOS ===');
        
        return response()->json([
            'status' => 'success',
            'message' => 'Tests de correo completados. Revisa:',
            'instrucciones' => [
                '1. Revisa la bandeja de entrada de: ' . $correoUsuario,
                '2. Revisa storage/logs/laravel.log para ver los resultados',
                '3. Si TEST 1 llega pero TEST 2 no, el problema es Gmail + BCC',
                '4. Si ninguno llega, el problema es con la configuración SMTP',
            ]
        ]);
        
    } catch (\Exception $e) {
        Log::error('ERROR EN TEST DE CORREO: ' . $e->getMessage(), [
            'exception' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);
        
        return response()->json([
            'status' => 'error',
            'message' => 'Error al enviar correos de prueba: ' . $e->getMessage(),
        ], 500);
    }
    
})->middleware('auth');
