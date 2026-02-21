<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprobante Enviado - Alcaldía La Paz Este</title>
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
            max-width: 520px;
            width: 100%;
            text-align: center;
        }

        .card-header {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            padding: 40px 30px;
        }

        .card-header .check-icon {
            width: 70px;
            height: 70px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 2rem;
        }

        .card-header h1 { color: white; font-size: 1.6rem; font-weight: 700; margin-bottom: 8px; }
        .card-header p { color: rgba(255,255,255,0.85); font-size: 0.9rem; }

        .card-body { padding: 35px 30px; }

        .info-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 25px;
            text-align: left;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .info-row:last-child { border-bottom: none; }
        .info-label { color: #64748b; font-size: 0.85rem; }
        .info-value { color: var(--primary-dark); font-weight: 600; font-size: 0.85rem; }

        .message {
            color: #475569;
            font-size: 0.9rem;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .btn-group { display: flex; gap: 12px; }

        .btn {
            flex: 1;
            padding: 14px;
            border: none;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: inherit;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-navy) 100%);
            color: white;
        }

        .btn-primary:hover { transform: translateY(-2px); }

        .btn-outline {
            background: white;
            color: var(--primary-dark);
            border: 2px solid #e2e8f0;
        }

        .btn-outline:hover { background: #f8fafc; }

        @media (max-width: 500px) {
            .btn-group { flex-direction: column; }
        }
    </style>
</head>

<body>
    <div class="success-card">
        <div class="card-header">
            <div class="check-icon">✅</div>
            <h1>¡Comprobante Enviado!</h1>
            <p>Su comprobante de pago ha sido recibido exitosamente</p>
        </div>

        <div class="card-body">
            <div class="info-box">
                <div class="info-row">
                    <span class="info-label">Código</span>
                    <span class="info-value">{{ $codigo }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tipo</span>
                    <span class="info-value">{{ $tipo }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Solicitante</span>
                    <span class="info-value">{{ $nombre }}</span>
                </div>
            </div>

            <p class="message">
                El equipo administrativo verificará su comprobante de pago y le notificará por correo electrónico
                cuando sea confirmado. Este proceso puede tomar hasta <strong>3 días hábiles</strong>.
            </p>

            <div class="btn-group">
                <a href="{{ route('seguimiento.index') }}" class="btn btn-primary">
                    Consultar Seguimiento
                </a>
                <a href="/" class="btn btn-outline">
                    Página Principal
                </a>
            </div>
        </div>
    </div>
</body>
</html>
