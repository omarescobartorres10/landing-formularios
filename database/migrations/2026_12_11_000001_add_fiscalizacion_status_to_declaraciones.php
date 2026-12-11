<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE declaraciones MODIFY COLUMN estado ENUM('pendiente','en_revision','fiscalizacion','en_proceso','aprobado','observado','subsanado','rechazado','emision_recibos','envio_recibos','finalizado') DEFAULT 'pendiente'");
    }

    public function down(): void
    {
        DB::table('declaraciones')
            ->whereIn('estado', ['en_revision', 'fiscalizacion'])
            ->update(['estado' => 'en_proceso']);

        DB::statement("ALTER TABLE declaraciones MODIFY COLUMN estado ENUM('pendiente','en_proceso','aprobado','observado','subsanado','rechazado','emision_recibos','envio_recibos','finalizado') DEFAULT 'pendiente'");
    }
};