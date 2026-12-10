<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('historial_estados_cuenta', 'observaciones')) {
            Schema::table('historial_estados_cuenta', function (Blueprint $table) {
                $table->text('observaciones')->nullable()->after('estado_nuevo');
            });
        }

        if (!Schema::hasColumn('historial_estados_cuenta', 'archivo_adjunto')) {
            Schema::table('historial_estados_cuenta', function (Blueprint $table) {
                $table->string('archivo_adjunto')->nullable()->after('observaciones');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('historial_estados_cuenta', 'archivo_adjunto')) {
            Schema::table('historial_estados_cuenta', function (Blueprint $table) {
                $table->dropColumn('archivo_adjunto');
            });
        }

        if (Schema::hasColumn('historial_estados_cuenta', 'observaciones')) {
            Schema::table('historial_estados_cuenta', function (Blueprint $table) {
                $table->dropColumn('observaciones');
            });
        }
    }
};