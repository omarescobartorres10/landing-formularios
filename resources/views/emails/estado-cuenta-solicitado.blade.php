<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #02042a 0%, #191b53 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .codigo {
            background: #195fd3;
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            font-size: 24px;
            font-weight: bold;
            text-align: center;
            margin: 20px 0;
        }
        .info-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #195fd3;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Solicitud de Estado de Cuenta Recibida</h1>
        <p>Alcaldía La Paz Este</p>
    </div>
    
    <div class="content">
        <p>Estimado(a) solicitante,</p>
        
        <p>Hemos recibido su solicitud de estado de cuenta. A continuación encontrará su código de seguimiento:</p>
        
        <div class="codigo">
            {{ $estadoCuenta->codigo_seguimiento }}
        </div>
        
        <div class="info-box">
            <h3>Detalles de la Solicitud</h3>
            <p><strong>Tipo de consulta:</strong> {{ ucfirst($estadoCuenta->tipo_consulta) }}</p>
            <p><strong>Distrito:</strong> {{ $estadoCuenta->distrito }}</p>
            @if($estadoCuenta->tipo_consulta === 'empresa')
                <p><strong>Contribuyente:</strong> {{ $estadoCuenta->nombre_contribuyente }}</p>
                <p><strong>NIT/DUI:</strong> {{ $estadoCuenta->nit_dui }}</p>
            @else
                <p><strong>Propietario:</strong> {{ $estadoCuenta->nombre_propietario }}</p>
                <p><strong>Matrícula:</strong> {{ $estadoCuenta->matricula_inmueble }}</p>
            @endif
            <p><strong>Fecha de solicitud:</strong> {{ $estadoCuenta->created_at->format('d/m/Y H:i') }}</p>
        </div>
        
        <p>Un delegado de su distrito procesará su solicitud a la brevedad. Le notificaremos cuando su estado de cuenta esté listo.</p>
        
        <p>Guarde este código para futuras consultas sobre el estado de su solicitud.</p>
    </div>
    
    <div class="footer">
        <p>Este es un correo automático, por favor no responda a este mensaje.</p>
        <p>© {{ date('Y') }} Alcaldía La Paz Este - Todos los derechos reservados</p>
    </div>
</body>
</html>



