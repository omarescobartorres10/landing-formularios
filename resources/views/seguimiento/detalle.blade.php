<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seguimiento de Declaración - Alcaldía La Paz Este</title>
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
            background: #f1f5f9;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .header {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-navy) 100%);
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 30px;
            color: white;
        }

        .header h1 {
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .header p {
            opacity: 0.9;
            font-size: 0.95rem;
        }

        .codigo-box {
            background: rgba(255, 255, 255, 0.1);
            padding: 15px 20px;
            border-radius: 10px;
            margin-top: 15px;
            display: inline-block;
        }

        .codigo-box strong {
            font-size: 1.2rem;
            letter-spacing: 1px;
        }

        .card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            padding: 30px;
            margin-bottom: 25px;
        }

        .card-title {
            color: var(--primary-dark);
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .status-badge {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 20px;
        }

        .badge-pendiente { background: #fef3c7; color: #92400e; }
        .badge-en_revision { background: #dbeafe; color: #1e40af; }
        .badge-fiscalizacion { background: #ede9fe; color: #5b21b6; }
        .badge-en_proceso { background: #dbeafe; color: #1e40af; }
        .badge-aprobado { background: #dcfce7; color: #166534; }
        .badge-rechazado { background: #fef2f2; color: #991b1b; }
        .badge-observado { background: #fff7ed; color: #9a3412; }
        .badge-subsanado { background: #e0e7ff; color: #3730a3; }
        .badge-emision_recibos { background: #fef3c7; color: #92400e; }
        .badge-envio_recibos { background: #cffafe; color: #155e75; }
        .badge-finalizado { background: #f0fdf4; color: #14532d; border: 1px solid #86efac; }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .info-item {
            background: #f8fafc;
            padding: 15px;
            border-radius: 10px;
        }

        .info-label {
            font-size: 0.8rem;
            color: #64748b;
            margin-bottom: 5px;
        }

        .info-value {
            font-weight: 600;
            color: var(--primary-dark);
        }

        .timeline {
            position: relative;
            padding-left: 40px;
            margin: 30px 0;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e5e7eb;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 30px;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -33px;
            top: 5px;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: var(--primary-blue);
            border: 3px solid white;
            box-shadow: 0 0 0 2px var(--primary-blue);
        }

        .timeline-date {
            font-size: 0.85rem;
            color: #64748b;
            margin-bottom: 5px;
        }

        .timeline-content {
            font-weight: 500;
            color: var(--primary-dark);
        }

        .observaciones-box {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }

        .observaciones-box h4 {
            color: #92400e;
            margin-bottom: 10px;
        }

        .observaciones-box p {
            color: #78350f;
            line-height: 1.6;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: var(--primary-dark);
            font-weight: 500;
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-family: inherit;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-blue);
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            font-family: inherit;
            font-size: 1rem;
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

        .back-link {
            text-align: center;
            margin-top: 30px;
        }

        .back-link a {
            color: var(--primary-blue);
            text-decoration: none;
        }

        .back-link a:hover {
            text-decoration: underline;
        }

        .response-section {
            background: #f8fafc;
            padding: 25px;
            border-radius: 12px;
            margin-top: 25px;
        }

        .respuestas-list {
            margin-top: 20px;
        }

        .respuesta-item {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 15px;
            border-left: 4px solid var(--primary-blue);
        }

        .respuesta-date {
            font-size: 0.85rem;
            color: #64748b;
            margin-bottom: 10px;
        }

        .respuesta-text {
            color: var(--primary-dark);
            line-height: 1.6;
            margin-bottom: 10px;
        }

        .respuesta-file {
            display: inline-block;
            padding: 8px 16px;
            background: #dbeafe;
            color: #1e40af;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .respuesta-file:hover {
            background: #bfdbfe;
        }
    </style>
</head>
<body>
    @php
        $estadoLabel = \App\Enums\EstadoSolicitud::tryFrom($declaracion->estado)?->label()
            ?? ucfirst(str_replace('_', ' ', $declaracion->estado));
    @endphp

    <div class="container">
        <div class="header">
            <h1>Estado de su Declaración</h1>
            <p>{{ $declaracion->nombre_contribuyente }}</p>
            <div class="codigo-box">
                <strong>{{ $declaracion->codigo_seguimiento }}</strong>
            </div>
            {{-- Obs #12 — Estado visible en el header desde el primer momento --}}
            <div style="margin-top:15px;">
                <span class="status-badge badge-{{ $declaracion->estado }}" style="font-size:1rem;">
                    Estado actual: {{ $estadoLabel }}
                </span>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    ✕ {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <div class="card">
            <h2 class="card-title">Estado Actual</h2>
            <span class="status-badge badge-{{ $declaracion->estado }}">
                {{ $estadoLabel }}
            </span>

            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Fecha de Registro</div>
                    <div class="info-value">{{ $declaracion->created_at->format('d/m/Y') }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">NIT/DUI</div>
                    <div class="info-value">{{ $declaracion->nit_dui }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Año Declarado</div>
                    <div class="info-value">{{ $declaracion->anio }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Monto Activo</div>
                    <div class="info-value">${{ number_format($declaracion->monto_activo, 2) }}</div>
                </div>
            </div>

            @if($declaracion->observaciones)
                <div class="observaciones-box">
                    <h4>⚠️ Observaciones del Administrador</h4>
                    <p>{{ $declaracion->observaciones }}</p>
                </div>
            @endif

            <h3 style="margin-top: 30px; margin-bottom: 20px; color: var(--primary-dark);">Línea de Tiempo</h3>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-date">{{ $declaracion->created_at->format('d/m/Y H:i') }}</div>
                    <div class="timeline-content">Declaración registrada</div>
                </div>
                @if($declaracion->updated_at != $declaracion->created_at)
                    <div class="timeline-item">
                        <div class="timeline-date">{{ $declaracion->updated_at->format('d/m/Y H:i') }}</div>
                        <div class="timeline-content">Estado actualizado a: {{ $estadoLabel }}</div>
                    </div>
                @endif
            </div>
        </div>

        @php
            $historialConArchivo = $declaracion->historial->filter(fn($h) => !empty($h->archivo_adjunto));
        @endphp
        @if($historialConArchivo->count() > 0)
            <div class="card">
                <h2 class="card-title">📎 Documentos del Administrador</h2>
                <p style="color: #64748b; margin-bottom: 15px; font-size: 0.9rem;">
                    El equipo administrativo ha adjuntado los siguientes documentos relacionados a su declaración:
                </p>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    @foreach($historialConArchivo as $h)
                        <div style="display: flex; align-items: center; justify-content: space-between; background: #f8fafc; padding: 12px 15px; border-radius: 10px; border: 1px solid #e2e8f0;">
                            <div>
                                <div style="font-size: 0.8rem; color: #64748b;">{{ $h->created_at->format('d/m/Y H:i') }}</div>
                                @if($h->descripcion)
                                    <div style="font-size: 0.85rem; color: #374151; margin-top: 3px;">{{ $h->descripcion }}</div>
                                @endif
                            </div>
                            <a href="{{ route('seguimiento.adjunto', $h->id) }}" target="_blank"
                               class="btn btn-primary" style="text-decoration: none; font-size: 0.85rem; padding: 8px 14px;">
                                📄 Ver Documento
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($respuestas->count() > 0)
            <div class="card">
                <h2 class="card-title">Sus Respuestas</h2>
                <div class="respuestas-list">
                    @foreach($respuestas as $respuesta)
                        <div class="respuesta-item">
                            <div class="respuesta-date">{{ $respuesta->created_at->format('d/m/Y H:i') }}</div>
                            <div class="respuesta-text">{{ $respuesta->respuesta_texto }}</div>
                            @if($respuesta->archivo_adjunto)
                                <a href="{{ asset('storage/' . $respuesta->archivo_adjunto) }}" 
                                   class="respuesta-file" target="_blank">
                                    📄 Ver archivo adjunto
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($declaracion->estado === 'rechazado')
            <div class="card">
                <h2 class="card-title">Declaración Rechazada</h2>
                <div class="observaciones-box" style="background: #fef2f2; border-left-color: #dc2626;">
                    <h4 style="color: #991b1b;">❌ Su declaración ha sido rechazada</h4>
                    <p style="color: #991b1b;">
                        {{ $declaracion->observaciones ?? 'El administrador ha denegado su declaración. Por favor, revise los datos y vuelva a enviarla.' }}
                    </p>
                </div>
                
                <p style="color: #64748b; margin: 20px 0;">
                    Puede editar y reenviar su declaración con las correcciones necesarias. Su código de seguimiento se mantendrá.
                </p>

                <a href="{{ route('seguimiento.editar', $declaracion->codigo_seguimiento) }}" 
                   class="btn btn-primary" style="text-decoration: none; display: inline-block;">
                    ✏️ Editar y Reenviar Declaración
                </a>
            </div>
        @endif




        <div class="back-link">
            <a href="{{ route('seguimiento.index') }}">← Realizar otra consulta</a>
        </div>
    </div>

</body>
</html>
