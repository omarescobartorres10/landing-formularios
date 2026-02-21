<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * NoCacheAuth — Obs #13
 * Evita que el navegador almacene en caché páginas protegidas.
 * Al cerrar sesión y pulsar "Atrás", el usuario será redirigido al login.
 */
class NoCacheAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');

        return $response;
    }
}
