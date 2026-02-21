<?php

use App\Models\EstadoCuenta;
use App\Http\Controllers\ComprobantePagoController;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$codigo = 'EC-TEST001';
$record = EstadoCuenta::where('codigo_seguimiento', $codigo)->first();

if (!$record) {
    echo "Record $codigo not found. Run reproduce_issue.php first.\n";
    exit(1);
}

if (!$record->comprobante_pago) {
    echo "Record has no payment proof.\n";
    exit(1);
}

echo "Testing viewComprobante for ID: " . $record->id . " with type: estado-cuenta\n";

$controller = new ComprobantePagoController();

try {
    $response = $controller->viewComprobante('estado-cuenta', $record->id);
    
    if ($response instanceof BinaryFileResponse) {
        echo "Success! Response is BinaryFileResponse.\n";
        echo "File: " . $response->getFile()->getPathname() . "\n";
    } else {
        echo "Response type: " . get_class($response) . "\n";
    }

} catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
    echo "HTTP Exception: " . $e->getStatusCode() . " - " . $e->getMessage() . "\n";
} catch (\Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
}
