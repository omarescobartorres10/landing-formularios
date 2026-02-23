<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Agrega índice UNIQUE en codigo_seguimiento para las 3 tablas de solicitudes.
     * Esto complementa la protección por DB::transaction+lockForUpdate en el controlador.
     */
    public function up(): void
    {
        Schema::table('declaraciones', function (Blueprint $table) {
            $table->unique('codigo_seguimiento', 'uq_declaraciones_codigo');
            $table->index('nit_dui', 'idx_declaraciones_nit_dui');
            $table->index('estado', 'idx_declaraciones_estado');
        });

        Schema::table('tramites', function (Blueprint $table) {
            $table->unique('codigo_seguimiento', 'uq_tramites_codigo');
            $table->index('nit_dui', 'idx_tramites_nit_dui');
            $table->index('estado', 'idx_tramites_estado');
        });

        Schema::table('estados_cuenta', function (Blueprint $table) {
            $table->unique('codigo_seguimiento', 'uq_ec_codigo');
            $table->index('estado', 'idx_ec_estado');
        });
    }

    public function down(): void
    {
        Schema::table('declaraciones', function (Blueprint $table) {
            $table->dropUnique('uq_declaraciones_codigo');
            $table->dropIndex('idx_declaraciones_nit_dui');
            $table->dropIndex('idx_declaraciones_estado');
        });

        Schema::table('tramites', function (Blueprint $table) {
            $table->dropUnique('uq_tramites_codigo');
            $table->dropIndex('idx_tramites_nit_dui');
            $table->dropIndex('idx_tramites_estado');
        });

        Schema::table('estados_cuenta', function (Blueprint $table) {
            $table->dropUnique('uq_ec_codigo');
            $table->dropIndex('idx_ec_estado');
        });
    }
};
