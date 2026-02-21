<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tramites: FIRST migrate existing 'completado' records, THEN alter ENUM
        DB::table('tramites')->where('estado', 'completado')->update(['estado' => 'aprobado']);
        DB::statement("ALTER TABLE tramites MODIFY COLUMN estado ENUM('pendiente','en_proceso','aprobado','rechazado','observado','subsanado','emision_recibos','envio_recibos','finalizado') DEFAULT 'pendiente'");

        // 2. Estados de cuenta: same approach
        DB::table('estados_cuenta')->where('estado', 'completado')->update(['estado' => 'aprobado']);
        DB::statement("ALTER TABLE estados_cuenta MODIFY COLUMN estado ENUM('pendiente','en_proceso','aprobado','rechazado','observado','subsanado','emision_recibos','envio_recibos','finalizado') DEFAULT 'pendiente'");

        // 3. Declaraciones: keep as VARCHAR for flexibility (already has capitalized values)
        DB::statement("ALTER TABLE declaraciones MODIFY COLUMN estado VARCHAR(50) DEFAULT 'Pendiente'");
    }

    public function down(): void
    {
        // Revert tramites
        DB::table('tramites')->where('estado', 'aprobado')->update(['estado' => 'completado']);
        DB::statement("ALTER TABLE tramites MODIFY COLUMN estado ENUM('pendiente','en_proceso','completado','rechazado','observado','subsanado') DEFAULT 'pendiente'");

        // Revert estados_cuenta
        DB::table('estados_cuenta')->where('estado', 'aprobado')->update(['estado' => 'completado']);
        DB::statement("ALTER TABLE estados_cuenta MODIFY COLUMN estado ENUM('pendiente','en_proceso','completado','rechazado','observado','subsanado') DEFAULT 'pendiente'");

        // Revert declaraciones
        DB::statement("ALTER TABLE declaraciones MODIFY COLUMN estado ENUM('Pendiente','Aprobado','Observado','Denegado','En Revisión','Subsanado') DEFAULT 'Pendiente'");
    }
};
