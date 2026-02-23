<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('historial_estados_cuenta', function (Blueprint $table) {
            $table->string('archivo_adjunto')->nullable()->after('observaciones');
        });
    }

    public function down(): void
    {
        Schema::table('historial_estados_cuenta', function (Blueprint $table) {
            $table->dropColumn('archivo_adjunto');
        });
    }
};
