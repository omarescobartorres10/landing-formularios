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
        Schema::create('respuestas_declaraciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('declaracion_id')->constrained('declaraciones')->onDelete('cascade');
            $table->text('respuesta_texto');
            $table->string('archivo_adjunto')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('respuestas_declaraciones');
    }
};
