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
        Schema::dropIfExists('declaraciones');
        Schema::create('declaraciones', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_contribuyente');
            $table->string('direccion_establecimiento');
            $table->string('nit_dui');
            $table->string('nrc');
            $table->year('anio');
            $table->decimal('monto_activo', 12, 2);
            $table->string('correo');
            $table->string('archivo_pdf');
            $table->enum('estado', ['Pendiente', 'Aprobado', 'Observado', 'Denegado', 'En Revisión', 'Subsanado'])
                  ->default('Pendiente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('declaraciones');
    }
};
