<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Declaración Enviada - Alcaldía La Paz Este</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-dark: #02042a;
            --primary-navy: #191b53;
            --primary-blue: #195fd3;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            padding: 20px;
        }

        .success-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            max-width: 600px;
            width: 100%;
            text-align: center;
        }

        .success-icon {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            padding: 40px;
        }

        .success-icon svg {
            width: 80px;
            height: 80px;
            color: #166534;
        }

        .success-body {
            padding: 40px 30px;
        }

        .success-body h1 {
            color: var(--primary-dark);
            font-size: 2rem;
            margin-bottom: 15px;
        }

        .success-body p {
            color: #64748b;
            font-size: 1.1rem;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .codigo-box {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-navy) 100%);
            padding: 30px;
            border-radius: 16px;
            margin: 30px 0;
        }

        .codigo-label {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
            margin-bottom: 10px;
        }

        .codigo-value {
            color: white;
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: 2px;
            font-family: 'Courier New', monospace;
        }

        .info-box {
            background: #f8fafc;
            padding: 25px;
            border-radius: 12px;
            margin: 25px 0;
            text-align: left;
        }

        .info-box h3 {
            color: var(--primary-dark);
            font-size: 1.1rem;
            margin-bottom: 15px;
        }

        .info-box ul {
            list-style: none;
            padding: 0;
        }

        .info-box li {
            color: #64748b;
            padding: 8px 0;
            padding-left: 25px;
            position: relative;
        }

        .info-box li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: #166534;
            font-weight: bold;
        }

        .btn {
            display: inline-block;
            padding: 14px 28px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            margin: 10px;
        }

        .btn-primary {
            background: var(--primary-blue);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-navy);
            transform: translateY(-2px);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid #e5e7eb;
            color: var(--primary-dark);
        }

        .btn-outline:hover {
            background: #f1f5f9;
        }

        .actions {
            margin-top: 30px;
        }
    </style>
</head>
<body>

    <div class="success-card">
        <div class="success-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>

        <div class="success-body">
            <h1>¡Declaración Enviada!</h1>
            <p>Su declaración ha sido registrada exitosamente. Hemos enviado un correo de confirmación a <strong>{{ $declaracion->correo }}</strong></p>

            <div class="codigo-box">
                <div class="codigo-label">Su código de seguimiento es:</div>
                <div class="codigo-value">{{ $declaracion->codigo_seguimiento }}</div>
            </div>

            <div class="info-box">
                <h3>📋 Información Importante</h3>
                <ul>
                    <li>Guarde este código para consultar el estado de su declaración</li>
                    <li>Recibirá notificaciones por correo sobre cambios de estado</li>
                    <li>Puede consultar el seguimiento en cualquier momento</li>
                    <li>El tiempo de revisión es de 3-5 días hábiles</li>
                </ul>
            </div>

            <div class="actions">
                <a href="{{ route('comprobante', $declaracion->codigo_seguimiento) }}" class="btn btn-primary">
                    🖨️ Imprimir Comprobante
                </a>
                <a href="{{ route('seguimiento.detalle', $declaracion->codigo_seguimiento) }}" class="btn btn-outline">
                    Ver Estado de mi Declaración
                </a>
                <a href="{{ route('declaracion.create') }}" class="btn btn-outline">
                    Realizar Otra Declaración
                </a>
            </div>
        </div>
    </div>

</body>
</html>
