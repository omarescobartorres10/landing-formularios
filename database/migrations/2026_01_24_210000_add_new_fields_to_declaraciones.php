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
            // Nuevos campos empresariales
            $table->string('razon_social', 200)->after('direccion_establecimiento');
            $table->string('nombre_comercial', 150)->nullable()->after('razon_social');
            
            // Nuevos campos de ubicación geográfica
            $table->string('distrito_fiscal', 100)->default('Distrito de La Paz')->after('nrc');
            $table->string('municipio_residencia_fiscal', 50)->after('distrito_fiscal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('declaraciones', function (Blueprint $table) {
            $table->dropColumn([
                'razon_social',
                'nombre_comercial',
                'distrito_fiscal',
                'municipio_residencia_fiscal'
            ]);
        });
    }
};
