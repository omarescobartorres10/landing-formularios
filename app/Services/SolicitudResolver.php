<?php

namespace App\Services;

use App\Models\Declaracion;
use App\Models\Tramite;
use App\Models\EstadoCuenta;

/**
 * Servicio para resolver el modelo correcto dado un código de seguimiento.
 *
 * Elimina el patrón triplicado de búsqueda por prefijo en:
 * - SeguimientoController
 * - ComprobantePagoController
 *
 * Uso:
 *   $solicitud = SolicitudResolver::findByCodigo('DECL-2024-00001');
 *   $solicitud = SolicitudResolver::findByCodigoYDocumento('TR-AB12CD34', '01234567-8');
 */
class SolicitudResolver
{
    /**
     * Busca el registro correspondiente por código de seguimiento.
     * Retorna null si el código no corresponde a ningún tipo conocido.
     *
     * @return Declaracion|Tramite|EstadoCuenta|null
     */
    public static function findByCodigo(string $codigo): Declaracion|Tramite|EstadoCuenta|null
    {
        return match (true) {
            str_starts_with($codigo, 'DECL-') => Declaracion::where('codigo_seguimiento', $codigo)->first(),
            str_starts_with($codigo, 'TR-')   => Tramite::where('codigo_seguimiento', $codigo)->first(),
            str_starts_with($codigo, 'EC-')   => EstadoCuenta::where('codigo_seguimiento', $codigo)->first(),
            default                            => null,
        };
    }

    /**
     * Busca el registro verificando también el documento de identidad del solicitante.
     * Usado en seguimiento y subida de comprobantes para validar propiedad.
     *
     * @return Declaracion|Tramite|EstadoCuenta|null
     */
    public static function findByCodigoYDocumento(
        string $codigo,
        string $documento
    ): Declaracion|Tramite|EstadoCuenta|null {
        if (str_starts_with($codigo, 'DECL-')) {
            return Declaracion::where('codigo_seguimiento', $codigo)
                ->where('nit_dui', $documento)
                ->first();
        }

        if (str_starts_with($codigo, 'TR-')) {
            return Tramite::where('codigo_seguimiento', $codigo)
                ->where('nit_dui', $documento)
                ->first();
        }

        if (str_starts_with($codigo, 'EC-')) {
            return EstadoCuenta::where('codigo_seguimiento', $codigo)
                ->where(function ($q) use ($documento) {
                    $q->where('nit_dui', $documento)
                      ->orWhere('dui_nit_inmueble', $documento);
                })
                ->first();
        }

        return null;
    }

    /**
     * Retorna el tipo legible del modelo.
     *
     * @param Declaracion|Tramite|EstadoCuenta $solicitud
     */
    public static function tipoLegible(object $solicitud): string
    {
        return match (true) {
            $solicitud instanceof Declaracion  => 'Declaración de Impuestos',
            $solicitud instanceof Tramite      => 'Trámite Municipal',
            $solicitud instanceof EstadoCuenta => 'Estado de Cuenta',
            default                            => 'Solicitud',
        };
    }

    /**
     * Retorna el nombre del solicitante de forma normalizada.
     *
     * @param Declaracion|Tramite|EstadoCuenta $solicitud
     */
    public static function nombreSolicitante(object $solicitud): string
    {
        if ($solicitud instanceof Declaracion) {
            return $solicitud->nombre_contribuyente;
        }

        if ($solicitud instanceof Tramite) {
            return $solicitud->nombre_solicitante;
        }

        if ($solicitud instanceof EstadoCuenta) {
            return $solicitud->tipo_consulta === 'empresa'
                ? ($solicitud->nombre_contribuyente ?? $solicitud->denominacion_comercial ?? '')
                : ($solicitud->nombre_propietario ?? '');
        }

        return '';
    }

    /**
     * Retorna el correo del solicitante de forma normalizada.
     *
     * @param Declaracion|Tramite|EstadoCuenta $solicitud
     */
    public static function correo(object $solicitud): string
    {
        return $solicitud->correo ?? '';
    }
}
