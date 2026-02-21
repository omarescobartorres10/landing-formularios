<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Estandarizar estados de declaraciones: Sentence Case → snake_case
     * Para unificar con Trámites y Estados de Cuenta.
     */
    public function up(): void
    {
        // 1. Temporarily change to VARCHAR to allow any value and avoid ENUM collisions
        DB::statement("ALTER TABLE declaraciones MODIFY COLUMN estado VARCHAR(50) DEFAULT 'pendiente'");

        $mappings = [
            'Pendiente'           => 'pendiente',
            'Aprobado'            => 'aprobado',
            'Observado'           => 'observado',
            'Denegado'            => 'rechazado',
            'En Revisión'         => 'en_proceso',
            'Subsanado'           => 'subsanado',
            'Emisión de Recibos'  => 'emision_recibos',
            'Envío de Recibos'    => 'envio_recibos',
            'Finalizado'          => 'finalizado',
        ];

        foreach ($mappings as $old => $new) {
            DB::table('declaraciones')
                ->where('estado', $old)
                ->update(['estado' => $new]);
        }

        // 2. Restrict ENUM to only new values
        DB::statement("ALTER TABLE declaraciones MODIFY COLUMN estado ENUM('pendiente','aprobado','observado','rechazado','en_proceso','subsanado','emision_recibos','envio_recibos','finalizado') DEFAULT 'pendiente'");

        // Also update historial_declaraciones table (text column, no ENUM change needed)
        foreach ($mappings as $old => $new) {
            DB::table('historial_declaraciones')
                ->where('estado_anterior', $old)
                ->update(['estado_anterior' => $new]);

            DB::table('historial_declaraciones')
                ->where('estado_nuevo', $old)
                ->update(['estado_nuevo' => $new]);
        }
    }

    /**
     * Revertir: snake_case → Sentence Case
     */
    public function down(): void
    {
        // 1. Temporarily change to VARCHAR
        DB::statement("ALTER TABLE declaraciones MODIFY COLUMN estado VARCHAR(50) DEFAULT 'pendiente'");

        $mappings = [
            'pendiente'       => 'Pendiente',
            'aprobado'        => 'Aprobado',
            'observado'       => 'Observado',
            'rechazado'       => 'Denegado',
            'en_proceso'      => 'En Revisión',
            'subsanado'       => 'Subsanado',
            'emision_recibos' => 'Emisión de Recibos',
            'envio_recibos'   => 'Envío de Recibos',
            'finalizado'      => 'Finalizado',
        ];

        foreach ($mappings as $old => $new) {
            DB::table('declaraciones')
                ->where('estado', $old)
                ->update(['estado' => $new]);
        }
        
        // 2. Restrict ENUM to old values
        DB::statement("ALTER TABLE declaraciones MODIFY COLUMN estado ENUM('Pendiente','Aprobado','Observado','Denegado','En Revisión','Subsanado','Emisión de Recibos','Envío de Recibos','Finalizado') DEFAULT 'Pendiente'");

        foreach ($mappings as $old => $new) {
            DB::table('historial_declaraciones')
                ->where('estado_anterior', $old)
                ->update(['estado_anterior' => $new]);

            DB::table('historial_declaraciones')
                ->where('estado_nuevo', $old)
                ->update(['estado_nuevo' => $new]);
        }
    }
};
