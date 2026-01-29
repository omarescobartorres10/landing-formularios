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
            if (!Schema::hasColumn('declaraciones', 'codigo_seguimiento')) {
                $table->string('codigo_seguimiento', 20)->unique()->after('id');
                $table->index('codigo_seguimiento');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('declaraciones', function (Blueprint $table) {
            if (Schema::hasColumn('declaraciones', 'codigo_seguimiento')) {
                $table->dropIndex(['codigo_seguimiento']);
                $table->dropColumn('codigo_seguimiento');
            }
        });
    }
};
