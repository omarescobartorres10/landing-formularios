<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('declaraciones', function (Blueprint $table) {
            // "representante" es lo mismo que "propietario", pero lo diferenciamos en BD por si acaso
            $table->enum('tipo_solicitante', ['propietario', 'representante', 'apoderado'])
                  ->default('propietario')
                  ->after('estado');

            $table->string('archivo_dui_apoderado')->nullable()->after('tipo_solicitante');
            $table->string('archivo_poder')->nullable()->after('archivo_dui_apoderado');
            $table->string('archivo_autorizacion')->nullable()->after('archivo_poder');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('declaraciones', function (Blueprint $table) {
            $table->dropColumn([
                'tipo_solicitante',
                'archivo_dui_apoderado',
                'archivo_poder',
                'archivo_autorizacion',
            ]);
        });
    }
};
