<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Detalle de Declaración</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color:#111; }
        h2 { margin: 0 0 10px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 8px; border: 1px solid #ddd; vertical-align: top; }
        .label { width: 30%; font-weight: bold; background: #f6f6f6; }
    </style>
</head>
<body>
    <h2>Detalle de Declaración</h2>

    <table>
        <tr><td class="label">Código</td><td>{{ $data['codigo_seguimiento'] }}</td></tr>
        <tr><td class="label">Contribuyente</td><td>{{ $data['nombre_contribuyente'] }}</td></tr>
        <tr><td class="label">Razón Social</td><td>{{ $data['razon_social'] ?? '-' }}</td></tr>
        <tr><td class="label">Nombre Comercial</td><td>{{ $data['nombre_comercial'] ?? '-' }}</td></tr>
        <tr><td class="label">Actividad Económica</td><td>{{ $data['actividad_economica'] ?? '-' }}</td></tr>
        <tr><td class="label">NIT / DUI</td><td>{{ $data['nit_dui'] }}</td></tr>
        <tr><td class="label">NRC</td><td>{{ $data['nrc'] ?? '-' }}</td></tr>
        <tr><td class="label">Municipio</td><td>{{ $data['municipio_residencia_fiscal'] ?? '-' }}</td></tr>
        <tr><td class="label">Distrito</td><td>{{ $data['distrito_fiscal'] ?? '-' }}</td></tr>
        <tr><td class="label">Dirección</td><td>{{ $data['direccion_establecimiento'] ?? '-' }}</td></tr>
        <tr><td class="label">Año Declarado</td><td>{{ $data['anio'] }}</td></tr>
        <tr><td class="label">Monto de Activo</td><td>${{ number_format((float)$data['monto_activo'], 2) }}</td></tr>
        <tr><td class="label">Correo</td><td>{{ $data['correo'] }}</td></tr>
        <tr><td class="label">Estado</td><td>{{ ucfirst(str_replace('_',' ',$data['estado'])) }}</td></tr>
        <tr><td class="label">Tipo Solicitante</td><td>{{ ucfirst($data['tipo_solicitante']) }}</td></tr>
    </table>
</body>
</html>