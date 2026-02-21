<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Agrega los nuevos estados al flujo de trabajo:
     * aprobado, observado, subsanado, emision_recibos, envio_recibos, finalizado
     */
    public function up(): void
    {
        // Tramites: agregar nuevos estados al ENUM
        DB::statement("ALTER TABLE tramites MODIFY COLUMN estado ENUM(
            'pendiente', 'en_proceso', 'completado', 'rechazado',
            'aprobado', 'observado', 'subsanado',
            'emision_recibos', 'envio_recibos', 'finalizado'
        ) DEFAULT 'pendiente'");

        // Estados de cuenta: agregar nuevos estados al ENUM
        DB::statement("ALTER TABLE estados_cuenta MODIFY COLUMN estado ENUM(
            'pendiente', 'en_proceso', 'completado', 'rechazado',
            'aprobado', 'observado', 'subsanado',
            'emision_recibos', 'envio_recibos', 'finalizado'
        ) DEFAULT 'pendiente'");

        // Declaraciones: agregar nuevos estados al ENUM (usa mayúsculas)
        DB::statement("ALTER TABLE declaraciones MODIFY COLUMN estado ENUM(
            'Pendiente', 'Aprobado', 'Observado', 'Denegado', 'En Revisión', 'Subsanado',
            'Emisión de Recibos', 'Envío de Recibos', 'Finalizado'
        ) DEFAULT 'Pendiente'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE tramites MODIFY COLUMN estado ENUM(
            'pendiente', 'en_proceso', 'completado', 'rechazado'
        ) DEFAULT 'pendiente'");

        DB::statement("ALTER TABLE estados_cuenta MODIFY COLUMN estado ENUM(
            'pendiente', 'en_proceso', 'completado', 'rechazado'
        ) DEFAULT 'pendiente'");

        DB::statement("ALTER TABLE declaraciones MODIFY COLUMN estado ENUM(
            'Pendiente', 'Aprobado', 'Observado', 'Denegado', 'En Revisión', 'Subsanado'
        ) DEFAULT 'Pendiente'");
    }
};
