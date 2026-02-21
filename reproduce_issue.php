<?php

use App\Models\EstadoCuenta;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\ComprobantePagoController;
use Illuminate\Http\Request;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

// Create a dummy EstadoCuenta if not exists
$codigo = 'EC-TEST001';
$estadoCuenta = EstadoCuenta::where('codigo_seguimiento', $codigo)->first();

if (!$estadoCuenta) {
    $estadoCuenta = EstadoCuenta::create([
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
    echo "Created dummy EstadoCuenta: $codigo\n";
} else {
    // Ensure it is approved and not paid
    $estadoCuenta->estado = 'aprobado';
    $estadoCuenta->comprobante_pago = null;
    $estadoCuenta->save();
    echo "Reset dummy EstadoCuenta: $codigo\n";
}

// Simulate Request
$file = UploadedFile::fake()->create('comprobante.pdf', 100);

$request = Request::create('/comprobante-pago', 'POST', [
    'nit_dui' => '0000-000000-000-0',
    'codigo_seguimiento' => $codigo,
], [], [
    'comprobante' => $file
]);

// Run controller directly to see if logic works (bypassing route matching for a moment)
$controller = new ComprobantePagoController();

try {
    $response = $controller->upload($request);
    
    if ($response instanceof \Illuminate\Http\RedirectResponse) {
        $errors = $response->getSession()->get('errors');
        echo "Response is Redirect (Error?): " . ($errors ? print_r($errors->all(), true) : 'No errors') . "\n";
    } elseif ($response instanceof \Illuminate\View\View) {
        echo "Response View: " . $response->name() . "\n";
        // Check if file exists
        $freshRecord = EstadoCuenta::where('codigo_seguimiento', $codigo)->first();
        if ($freshRecord->comprobante_pago) {
            echo "File uploaded: " . $freshRecord->comprobante_pago . "\n";
            // Check if file physically exists
            if (Storage::disk('public')->exists($freshRecord->comprobante_pago)) {
                 echo "File physically exists.\n";
            } else {
                 echo "File physically MISSING.\n";
            }
        } else {
            echo "File NOT uploaded (DB record empty).\n";
        }
    } else {
        echo "Unknown response type: " . get_class($response) . "\n";
    }
} catch (\Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
