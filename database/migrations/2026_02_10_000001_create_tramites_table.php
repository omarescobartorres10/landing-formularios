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
        Schema::create('tramites', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_seguimiento')->unique();

            // Tipo de trámite
            $table->enum('tipo', [
                'acta_catastral',
                'constancia_no_jurisdiccion',
                'licencia_funcionamiento',
                'licencia_bebidas',
                'licencia_tragamonedas',
                'permiso_vallas',
                'permiso_postes'
            ]);

            // Estado del trámite
            $table->enum('estado', ['pendiente', 'en_proceso', 'completado', 'rechazado'])->default('pendiente');

            // --- Campos comunes ---
            $table->string('nombre_solicitante');
            $table->string('correo');
            $table->string('distrito');
            $table->string('direccion')->nullable();

            // --- Campos base "lógica declaraciones" (licencias/permisos) ---
            $table->string('razon_social')->nullable();
            $table->string('nombre_comercial')->nullable();
            $table->string('nit_dui')->nullable();
            $table->string('nrc')->nullable();
            $table->string('actividad_economica')->nullable();

            // --- Campos catastro ---
            $table->string('matricula_inmueble')->nullable();

            // --- Campos numéricos (vallas publicitarias) ---
            $table->decimal('alto', 8, 2)->nullable();
            $table->decimal('ancho', 8, 2)->nullable();
            $table->decimal('metros_cuadrados', 10, 2)->nullable();
            $table->integer('cantidad_caras')->nullable();

            // --- Campos numéricos (postes/fibra óptica) ---
            $table->integer('cantidad_postes')->nullable();
            $table->decimal('metros_lineales_cable', 10, 2)->nullable();

            // --- Archivos PDF ---
            $table->string('archivo_dui')->nullable();
            $table->string('archivo_escritura')->nullable();
            $table->string('archivo_solvencia_municipal')->nullable();
            $table->string('archivo_solvencia_policial')->nullable();
            $table->string('archivo_antecedentes_penales')->nullable();
            $table->string('archivo_solicitud_consejo')->nullable();
            $table->string('archivo_fotomontaje')->nullable();
            $table->string('archivo_plano')->nullable();
            $table->string('archivo_nrc')->nullable();

            // Observaciones admin
            $table->text('observaciones')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tramites');
    }
};
