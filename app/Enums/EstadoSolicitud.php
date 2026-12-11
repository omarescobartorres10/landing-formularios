<?php

namespace App\Enums;

enum EstadoSolicitud: string
{
    case Pendiente      = 'pendiente';
    case EnRevision     = 'en_revision';
    case Fiscalizacion  = 'fiscalizacion';
    case EnProceso      = 'en_proceso';
    case Observado      = 'observado';
    case Subsanado      = 'subsanado';
    case Aprobado       = 'aprobado';
    case EmisionRecibos = 'emision_recibos';
    case EnvioRecibos   = 'envio_recibos';
    case Finalizado     = 'finalizado';
    case Rechazado      = 'rechazado';

    /**
     * Transiciones de estado permitidas para cada estado.
     * Los estados terminales (Finalizado, Rechazado) no tienen transiciones.
     */
    public function transicionesPermitidas(): array
    {
        return match ($this) {
            self::Pendiente      => [self::EnRevision, self::EnProceso, self::Observado, self::Rechazado],
            self::EnRevision     => [self::Fiscalizacion, self::Observado, self::Rechazado],
            self::Fiscalizacion  => [self::EnProceso, self::Observado, self::Rechazado],
            self::EnProceso      => [self::Observado, self::Aprobado, self::Rechazado],
            self::Observado      => [self::Subsanado, self::EnProceso, self::Rechazado],
            self::Subsanado      => [self::EnProceso, self::Aprobado, self::Observado],
            self::Aprobado       => [self::EmisionRecibos, self::Rechazado],
            self::EmisionRecibos => [self::EnvioRecibos, self::Aprobado],
            self::EnvioRecibos   => [self::Finalizado],
            self::Finalizado     => [],  // Estado terminal
            self::Rechazado      => [],  // Estado terminal
        };
    }

    /**
     * Verifica si se puede transicionar al estado dado.
     */
    public function puedeTransicionarA(self $nuevoEstado): bool
    {
        return in_array($nuevoEstado, $this->transicionesPermitidas(), true);
    }

    /**
     * Etiqueta legible en español.
     */
    public function label(): string
    {
        return match ($this) {
            self::Pendiente      => 'Pendiente',
            self::EnRevision     => 'En Revisión',
            self::Fiscalizacion  => 'Fiscalización',
            self::EnProceso      => 'En Proceso',
            self::Observado      => 'Observado',
            self::Subsanado      => 'Subsanado',
            self::Aprobado       => 'Aprobado',
            self::EmisionRecibos => 'Emisión de Recibos',
            self::EnvioRecibos   => 'Envío de Recibos',
            self::Finalizado     => 'Finalizado',
            self::Rechazado      => 'Rechazado',
        };
    }

    /**
     * Color CSS asociado al estado (para badges, etc.)
     */
    public function color(): string
    {
        return match ($this) {
            self::Pendiente      => '#f59e0b',
            self::EnRevision     => '#3b82f6',
            self::Fiscalizacion  => '#7c3aed',
            self::EnProceso      => '#3b82f6',
            self::Observado      => '#8b5cf6',
            self::Subsanado      => '#06b6d4',
            self::Aprobado       => '#10b981',
            self::EmisionRecibos => '#f97316',
            self::EnvioRecibos   => '#84cc16',
            self::Finalizado     => '#6b7280',
            self::Rechazado      => '#ef4444',
        };
    }

    /**
     * Estados que permiten que el ciudadano suba comprobante de pago.
     */
    public static function estadosConPago(): array
    {
        return [self::Aprobado];
    }

    /**
     * Estados que requieren atención del administrador (para badges).
     */
    public static function estadosPendientesAdmin(): array
    {
        return [self::Pendiente, self::Subsanado, self::EmisionRecibos];
    }
}
