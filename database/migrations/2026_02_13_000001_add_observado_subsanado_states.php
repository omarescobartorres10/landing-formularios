<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add observado/subsanado states to tramites
        DB::statement("ALTER TABLE tramites MODIFY COLUMN estado ENUM('pendiente','en_proceso','completado','rechazado','observado','subsanado') DEFAULT 'pendiente'");

        // 2. Add observado/subsanado states to estados_cuenta
        DB::statement("ALTER TABLE estados_cuenta MODIFY COLUMN estado ENUM('pendiente','en_proceso','completado','rechazado','observado','subsanado') DEFAULT 'pendiente'");

        // 3. Add observaciones to estados_cuenta (tramites already has it)
        if (!Schema::hasColumn('estados_cuenta', 'observaciones')) {
            Schema::table('estados_cuenta', function (Blueprint $table) {
                $table->text('observaciones')->nullable()->after('estado');
            });
        }

        // 4. Create corrections table for tramites
        Schema::create('correcciones_tramites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tramite_id')->constrained('tramites')->onDelete('cascade');
            $table->string('campo');
            $table->text('valor_anterior')->nullable();
            $table->text('valor_nuevo')->nullable();
            $table->timestamps();
        });

        // 5. Create corrections table for estados_cuenta
        Schema::create('correcciones_estados_cuenta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estado_cuenta_id')->constrained('estados_cuenta')->onDelete('cascade');
            $table->string('campo');
            $table->text('valor_anterior')->nullable();
            $table->text('valor_nuevo')->nullable();
            $table->timestamps();
        });

        // 6. Create responses table for tramites
        Schema::create('respuestas_tramites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tramite_id')->constrained('tramites')->onDelete('cascade');
            $table->text('respuesta_texto');
            $table->string('archivo_adjunto')->nullable();
            $table->timestamps();
        });

        // 7. Create responses table for estados_cuenta
        Schema::create('respuestas_estados_cuenta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estado_cuenta_id')->constrained('estados_cuenta')->onDelete('cascade');
            $table->text('respuesta_texto');
            $table->string('archivo_adjunto')->nullable();
            $table->timestamps();
        });

        // 8. Add historial table for estados_cuenta (if not exists)
        if (!Schema::hasTable('historial_estados_cuenta')) {
            Schema::create('historial_estados_cuenta', function (Blueprint $table) {
                $table->id();
                $table->foreignId('estado_cuenta_id')->constrained('estados_cuenta')->onDelete('cascade');
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('estado_anterior')->nullable();
                $table->string('estado_nuevo');
                $table->text('observaciones')->nullable();
                $table->timestamps();

                $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('respuestas_estados_cuenta');
        Schema::dropIfExists('respuestas_tramites');
        Schema::dropIfExists('correcciones_estados_cuenta');
        Schema::dropIfExists('correcciones_tramites');
        Schema::dropIfExists('historial_estados_cuenta');

        // Revert enum changes
        DB::statement("ALTER TABLE tramites MODIFY COLUMN estado ENUM('pendiente','en_proceso','completado','rechazado') DEFAULT 'pendiente'");
        DB::statement("ALTER TABLE estados_cuenta MODIFY COLUMN estado ENUM('pendiente','en_proceso','completado','rechazado') DEFAULT 'pendiente'");

        if (Schema::hasColumn('estados_cuenta', 'observaciones')) {
            Schema::table('estados_cuenta', function (Blueprint $table) {
                $table->dropColumn('observaciones');
            });
        }
    }
};
