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
        Schema::create('estados_cuenta', function (Blueprint $table) {
            $table->id();
            
            // Tipo de consulta y distrito
            $table->enum('tipo_consulta', ['empresa', 'inmueble']);
            $table->string('distrito'); // San Rafael Obrajuelo, San Juan Nonualco, Zacatecoluca
            
            // Campos comunes
            $table->string('correo');
            $table->string('codigo_seguimiento')->unique();
            $table->enum('estado', ['pendiente', 'en_proceso', 'completado', 'rechazado'])->default('pendiente');
            
            // Campos para EMPRESA
            $table->string('nombre_contribuyente')->nullable();
            $table->string('tipo_persona')->nullable(); // propietario, representante, apoderado
            $table->string('direccion')->nullable();
            $table->string('denominacion_comercial')->nullable();
            $table->string('nit_dui')->nullable();
            
            // Campos para INMUEBLE
            $table->string('nombre_propietario')->nullable();
            $table->string('dui_nit_inmueble')->nullable();
            $table->string('direccion_inmueble')->nullable();
            $table->string('matricula_inmueble')->nullable();
            
            // Archivos de apoderado legal
            $table->string('archivo_dui')->nullable();
            $table->string('archivo_poder')->nullable();
            $table->string('archivo_autorizacion')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estados_cuenta');
    }
};
