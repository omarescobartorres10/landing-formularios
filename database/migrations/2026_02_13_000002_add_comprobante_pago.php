<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add comprobante_pago and estado_pago to declaraciones
        Schema::table('declaraciones', function (Blueprint $table) {
            $table->string('comprobante_pago')->nullable()->after('observaciones');
            $table->enum('estado_pago', ['pendiente', 'recibido', 'verificado'])->default('pendiente')->after('comprobante_pago');
        });

        // Add comprobante_pago and estado_pago to tramites
        Schema::table('tramites', function (Blueprint $table) {
            $table->string('comprobante_pago')->nullable()->after('observaciones');
            $table->enum('estado_pago', ['pendiente', 'recibido', 'verificado'])->default('pendiente')->after('comprobante_pago');
        });

        // Add comprobante_pago and estado_pago to estados_cuenta
        Schema::table('estados_cuenta', function (Blueprint $table) {
            $table->string('comprobante_pago')->nullable()->after('observaciones');
            $table->enum('estado_pago', ['pendiente', 'recibido', 'verificado'])->default('pendiente')->after('comprobante_pago');
        });
    }

    public function down(): void
    {
        Schema::table('declaraciones', function (Blueprint $table) {
            $table->dropColumn(['comprobante_pago', 'estado_pago']);
        });

        Schema::table('tramites', function (Blueprint $table) {
            $table->dropColumn(['comprobante_pago', 'estado_pago']);
        });

        Schema::table('estados_cuenta', function (Blueprint $table) {
            $table->dropColumn(['comprobante_pago', 'estado_pago']);
        });
    }
};
