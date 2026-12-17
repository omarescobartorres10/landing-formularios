<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $redundantIndexes = [
        'declaraciones' => 'uq_declaraciones_codigo',
        'estados_cuenta' => 'uq_ec_codigo',
        'tramites' => 'uq_tramites_codigo',
    ];

    public function up(): void
    {
        foreach ($this->redundantIndexes as $tableName => $indexName) {
            if (Schema::hasIndex($tableName, $indexName, 'unique')) {
                Schema::table($tableName, function (Blueprint $table) use ($indexName) {
                    $table->dropUnique($indexName);
                });
            }
        }
    }

    public function down(): void
    {
        foreach ($this->redundantIndexes as $tableName => $indexName) {
            if (!Schema::hasIndex($tableName, $indexName, 'unique')) {
                Schema::table($tableName, function (Blueprint $table) use ($indexName) {
                    $table->unique('codigo_seguimiento', $indexName);
                });
            }
        }
    }
};