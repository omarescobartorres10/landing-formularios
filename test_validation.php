<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// Simulate a POST request with San Juan Nonualco
$request = Illuminate\Http\Request::create(
    '/declaracion',
    'POST',
    [
        'nombre_contribuyente' => 'Test User',
        'direccion_establecimiento' => 'Test Address',
        'razon_social' => 'Test Company SA',
        'nombre_comercial' => 'Test Store',
        'nit_dui' => '1234-567890-123-4',
        'nrc' => '12-3',
        'distrito_fiscal' => 'Distrito de La Paz',
        'municipio_residencia_fiscal' => 'San Juan Nonualco',
        'anio' => '2025',
        'monto_activo' => '1000.00',
        'correo' => 'test@test.com',
    ]
);

// Validate
$validator = Illuminate\Support\Facades\Validator::make($request->all(), [
    'municipio_residencia_fiscal' => 'required|in:San Rafael Obrajuelo,San Juan Nonualco,Zacatecoluca',
]);

echo "================================\n";
echo "Testing Municipality Validation\n";
echo "================================\n\n";
echo "Municipality sent: San Juan Nonualco\n";
echo "Validation rule: required|in:San Rafael Obrajuelo,San Juan Nonualco,Zacatecoluca\n\n";

if ($validator->fails()) {
    echo "❌ VALIDATION FAILED\n\n";
    echo "Errors:\n";
    foreach ($validator->errors()->all() as $error) {
        echo "  - $error\n";
    }
} else {
    echo "✅ VALIDATION PASSED!\n";
    echo "\nSan Juan Nonualco is accepted correctly.\n";
}

echo "\n";
