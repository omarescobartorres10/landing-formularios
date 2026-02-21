<?php

use App\Models\EstadoCuenta;
use App\Http\Controllers\ComprobantePagoController;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\Request;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$codigo = 'EC-TEST001';
$record = EstadoCuenta::where('codigo_seguimiento', $codigo)->first();

if (!$record) {
    echo "Record $codigo not found. Creating DB record...\n";
    $record = EstadoCuenta::create([
        'codigo_seguimiento' => $codigo,
        'tipo_consulta' => 'empresa',
        'distrito' => 'San Rafael Obrajuelo',
        'correo' => 'test@example.com',
        'estado' => 'aprobado',
        'nombre_contribuyente' => 'Test Company',
        'tipo_persona' => 'propietario',
        'direccion' => 'Test Address',
        'denominacion_comercial' => 'Test Corp',
        'nit_dui' => '0000-000000-000-0',
    ]);
}

// Create dummy file
Storage::disk('public')->put('comprobantes/test_delete.txt', 'This is a test');
$record->comprobante_pago = 'comprobantes/test_delete.txt';
$record->save();

echo "Setup: Created dummy file at {$record->comprobante_pago}\n";

$controller = new ComprobantePagoController();

echo "Testing destroy method...\n";
try {
    $response = $controller->destroy('estado-cuenta', $record->id);
    
    // Check DB
    $freshRecord = EstadoCuenta::find($record->id);
    if ($freshRecord->comprobante_pago === null) {
        echo "DB Check: comprobante_pago is NULL (PASS)\n";
    } else {
        echo "DB Check: comprobante_pago is NOT NULL (FAIL)\n";
    }

    // Check File
    if (!Storage::disk('public')->exists('comprobantes/test_delete.txt')) {
        echo "File Check: File deleted (PASS)\n";
    } else {
        echo "File Check: File STILL EXISTS (FAIL)\n";
    }

} catch (\Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
}
