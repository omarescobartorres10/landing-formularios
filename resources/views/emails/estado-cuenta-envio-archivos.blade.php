<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f1f5f9;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <!-- Header -->
        <div style="background: linear-gradient(135deg, #02042a 0%, #191b53 100%); padding: 30px; text-align: center; border-radius: 16px 16px 0 0;">
            <h1 style="color: #ffffff; margin: 0; font-size: 24px;">Alcaldía La Paz Este</h1>
            <p style="color: rgba(255, 255, 255, 0.8); margin: 10px 0 0 0; font-size: 14px;">Unidad de Cuentas Corrientes</p>
        </div>

        <!-- Content -->
        <div style="background: #ffffff; padding: 40px 30px; border-radius: 0 0 16px 16px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);">
            <h2 style="color: #02042a; margin: 0 0 20px 0; text-align: center; font-size: 22px;">
                📄 Envío de Documentos
            </h2>

            <p style="color: #64748b; line-height: 1.6; margin-bottom: 25px; text-align: center;">
                Estimado(a) <strong style="color: #02042a;">{{ $estadoCuenta->tipo_consulta === 'empresa' ? $estadoCuenta->nombre_contribuyente : $estadoCuenta->nombre_propietario }}</strong>,<br>
                Adjunto a este correo encontrará la documentación solicitada (Factura / Recibo / Estado de Cuenta) relacionada con su solicitud <strong>#{{ $estadoCuenta->codigo_seguimiento }}</strong>.
            </p>

            <div style="text-align: center; margin-bottom: 30px;">
                <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 12px; padding: 20px; display: inline-block;">
                    <span style="font-size: 40px; display: block; margin-bottom: 10px;">📎</span>
                    <span style="color: #1e40af; font-weight: 600; display: block;">Revise los archivos adjuntos</span>
                </div>
            </div>

            <p style="color: #64748b; font-size: 14px; text-align: center; margin-bottom: 20px; line-height: 1.6;">
                Si tiene alguna consulta adicional, no dude en responder a este correo o visitar nuestras oficinas.
            </p>

            <p style="color: #9ca3af; font-size: 13px; text-align: center; margin: 0;">
                Este es un correo automático de notificación.
            </p>
        </div>

        <!-- Footer -->
        <div style="text-align: center; padding: 25px; color: #9ca3af; font-size: 12px;">
            <p style="margin: 0;">© {{ date('Y') }} Alcaldía La Paz Este</p>
            <p style="margin: 5px 0 0 0;">Todos los derechos reservados</p>
        </div>
    </div>
</body>
</html>
