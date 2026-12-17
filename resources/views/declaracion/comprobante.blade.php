<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprobante de Declaración - {{ $declaracion->codigo_seguimiento }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }

        .comprobante {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #02042a;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #02042a;
            font-size: 24px;
            margin-bottom: 5px;
        }

        .header p {
            color: #666;
            font-size: 14px;
        }

        .codigo-box {
            background: linear-gradient(135deg, #02042a, #191b53);
            color: white;
            text-align: center;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        .codigo-box label {
            display: block;
            font-size: 12px;
            opacity: 0.8;
            margin-bottom: 10px;
        }

        .codigo-box .codigo {
            font-size: 28px;
            font-weight: bold;
            letter-spacing: 2px;
            font-family: 'Courier New', monospace;
        }

        .section {
            margin-bottom: 25px;
        }

        .section-title {
            color: #02042a;
            font-size: 16px;
            font-weight: 600;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .info-item {
            background: #f8fafc;
            padding: 12px;
            border-radius: 8px;
        }

        .info-item label {
            display: block;
            font-size: 11px;
            color: #64748b;
            margin-bottom: 4px;
        }

        .info-item span {
            font-weight: 600;
            color: #02042a;
        }

        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
        }

        .badge-pendiente { background: #fef3c7; color: #92400e; }
        .badge-aprobado { background: #dcfce7; color: #166534; }
        .badge-observado { background: #dbeafe; color: #1e40af; }
        .badge-denegado { background: #fef2f2; color: #991b1b; }

        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #64748b;
            font-size: 12px;
        }

        .qr-placeholder {
            text-align: center;
            margin: 20px 0;
            padding: 20px;
            background: #f8fafc;
            border-radius: 8px;
        }

        .actions {
            text-align: center;
            margin-top: 30px;
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #195fd3;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin: 5px;
            cursor: pointer;
            border: none;
            font-size: 14px;
        }

        .btn-outline {
            background: white;
            color: #02042a;
            border: 2px solid #e5e7eb;
        }

        @media print {
            body { background: white; padding: 0; }
            .comprobante { box-shadow: none; }
            .actions { display: none; }
        }
    </style>
</head>
<body>
    <div class="comprobante">
        <div class="header">
            <h1>Alcaldía La Paz Este</h1>
            <p>Comprobante de Declaración de Activos</p>
        </div>

        <div class="codigo-box">
            <label>CÓDIGO DE SEGUIMIENTO</label>
            <div class="codigo">{{ $declaracion->codigo_seguimiento }}</div>
        </div>

        <div class="section">
            <h3 class="section-title">📋 Datos del Contribuyente</h3>
            <div class="info-grid">
                <div class="info-item">
                    <label>Nombre Contribuyente</label>
                    <span>{{ $declaracion->nombre_contribuyente }}</span>
                </div>
                <div class="info-item">
                    <label>Razón Social</label>
                    <span>{{ $declaracion->razon_social ?? 'N/A' }}</span>
                </div>
                <div class="info-item">
                    <label>NIT/DUI</label>
                    <span>{{ $declaracion->nit_dui }}</span>
                </div>
                <div class="info-item">
                    <label>NRC</label>
                    <span>{{ $declaracion->nrc ?: 'N/A' }}</span>
                </div>
                <div class="info-item">
                    <label>Municipio</label>
                    <span>{{ $declaracion->municipio_residencia_fiscal }}</span>
                </div>
                <div class="info-item">
                    <label>Dirección</label>
                    <span>{{ $declaracion->direccion_establecimiento }}</span>
                </div>
            </div>
        </div>

        <div class="section">
            <h3 class="section-title">💰 Información de Declaración</h3>
            <div class="info-grid">
                <div class="info-item">
                    <label>Año Declarado</label>
                    <span>{{ $declaracion->anio }}</span>
                </div>
                <div class="info-item">
                    <label>Monto del Activo</label>
                    <span style="color: #195fd3; font-size: 18px;">${{ number_format($declaracion->monto_activo, 2) }}</span>
                </div>
                <div class="info-item">
                    <label>Fecha de Registro</label>
                    <span>{{ $declaracion->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <div class="info-item">
                    <label>Estado Actual</label>
                    <span class="status-badge badge-{{ strtolower($declaracion->estado) }}">
                        {{ $declaracion->estado }}
                    </span>
                </div>
            </div>
        </div>

        <div class="qr-placeholder">
            <p style="color: #64748b;">
                🔍 Para consultar el estado de su declaración visite:<br>
                <strong style="color: #02042a;">{{ url('/seguimiento') }}</strong>
            </p>
        </div>

        <div class="footer">
            <p>Este documento es un comprobante de su declaración de activos.</p>
            <p>Generado el {{ now()->format('d/m/Y H:i:s') }}</p>
            <p>© {{ date('Y') }} Alcaldía La Paz Este - Todos los derechos reservados</p>
        </div>

        <div class="actions">
            <button onclick="window.print()" class="btn">🖨️ Imprimir</button>
            <a href="{{ route('seguimiento.detalle', $declaracion->codigo_seguimiento) }}" class="btn btn-outline">← Volver</a>
        </div>
    </div>
</body>
</html>
