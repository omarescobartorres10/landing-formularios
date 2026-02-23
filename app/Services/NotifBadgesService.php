<?php

namespace App\Services;

use App\Models\Declaracion;
use App\Models\Tramite;
use App\Models\EstadoCuenta;
use App\Enums\EstadoSolicitud;

/**
 * Servicio centralizado para los conteos de badges de notificación.
 *
 * Elimina la duplicación del bloque notifDeclaraciones / notifTramites / notifEstadosCuenta
 * que aparecía en 5+ métodos de controladores distintos.
 *
 * Uso:
 *   $badges = NotifBadgesService::get();
 *   // Devuelve ['notifDeclaraciones' => int, 'notifTramites' => int, 'notifEstadosCuenta' => int]
 */
class NotifBadgesService
{
    /** Estados del admin que generan badge (requieren atención) */
    private static function estadosBadge(): array
    {
        return array_column(EstadoSolicitud::estadosPendientesAdmin(), 'value');
    }

    /**
     * Retorna los tres conteos para los badges del panel admin.
     */
    public static function get(): array
    {
        $estados = self::estadosBadge();

        return [
            'notifDeclaraciones'  => Declaracion::whereIn('estado', $estados)->count(),
            'notifTramites'       => Tramite::whereIn('estado', $estados)->count(),
            'notifEstadosCuenta'  => EstadoCuenta::whereIn('estado', $estados)->count(),
        ];
    }
}
