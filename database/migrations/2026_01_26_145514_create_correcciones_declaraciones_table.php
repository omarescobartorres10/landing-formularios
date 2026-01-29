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
        Schema::create('correcciones_declaraciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('declaracion_id')->constrained('declaraciones')->onDelete('cascade');
            $table->string('campo'); // Nombre del campo modificado
            $table->text('valor_anterior')->nullable(); // Valor antes de la corrección
            $table->text('valor_nuevo')->nullable(); // Valor después de la corrección
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('correcciones_declaraciones');
    }
};
