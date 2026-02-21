<?php

use App\Models\Declaracion;
use App\Models\Tramite;
use App\Models\EstadoCuenta;
use App\Models\RespuestaDeclaracion;
use App\Models\HistorialDeclaracion;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Iniciando corrección de fechas (restando 6 horas)...\n";

function fixTimestamps($modelClass, $name) {
    echo "Procesando $name...\n";
    $records = $modelClass::all();
    $count = 0;
    foreach ($records as $record) {
        if ($record->created_at) {
            $record->created_at = Carbon::parse($record->created_at)->subHours(6);
        }
        if ($record->updated_at) {
            $record->updated_at = Carbon::parse($record->updated_at)->subHours(6);
        }
        $record->saveQuietly(); // Don't trigger events/updated_at refresh
        $count++;
    }
    echo "  - $count registros actualizados en $name.\n";
}

// 1. Declaraciones
fixTimestamps(Declaracion::class, 'Declaraciones');

// 2. Tramites
fixTimestamps(Tramite::class, 'Trámites');

// 3. Estados de Cuenta
fixTimestamps(EstadoCuenta::class, 'Estados de Cuenta');

// 4. Respuestas Declaraciones (si existen)
if (class_exists(RespuestaDeclaracion::class)) {
    fixTimestamps(RespuestaDeclaracion::class, 'Respuestas Declaraciones');
}

// 5. Historial Declaraciones (si existen)
if (class_exists(HistorialDeclaracion::class)) {
    fixTimestamps(HistorialDeclaracion::class, 'Historial Declaraciones');
}

// 6. Historial Trámites (tabla pivote o relacionada, verificar modelo)
// Asumiendo que Tramite tiene relación de historial, pero si es json o tabla separada.
// Revisando historial_tramites si existe modelo
if (class_exists('\App\Models\HistorialTramite')) {
    fixTimestamps('\App\Models\HistorialTramite', 'Historial Trámites');
} else {
    // Si es tabla 'historial_tramites' sin modelo, usar DB
    $historiales = DB::table('historial_tramites')->get();
    $count = 0;
    foreach($historiales as $h) {
        DB::table('historial_tramites')->where('id', $h->id)->update([
            'created_at' => Carbon::parse($h->created_at)->subHours(6),
            'updated_at' => Carbon::parse($h->updated_at)->subHours(6)
        ]);
        $count++;
    }
    echo "  - $count registros actualizados en Historial Trámites (DB).\n";
}

echo "Corrección completada.\n";
