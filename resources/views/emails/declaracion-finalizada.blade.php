<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f1f5f9;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <!-- Header -->
        <div style="background: linear-gradient(135deg, #059669 0%, #047857 100%); padding: 30px; text-align: center; border-radius: 16px 16px 0 0;">
            <h1 style="color: #ffffff; margin: 0; font-size: 24px;">Alcaldía La Paz Este</h1>
            <p style="color: rgba(255, 255, 255, 0.8); margin: 10px 0 0 0; font-size: 14px;">Trámite Finalizado</p>
        </div>

        <!-- Content -->
        <div style="background: #ffffff; padding: 40px 30px; border-radius: 0 0 16px 16px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);">
            <div style="text-align: center; margin-bottom: 20px;">
                <span style="font-size: 48px;">✅</span>
            </div>

            <h2 style="color: #065f46; margin: 0 0 20px 0; text-align: center; font-size: 22px;">
                ¡Proceso Finalizado con Éxito!
            </h2>

            <p style="color: #64748b; line-height: 1.6; margin-bottom: 25px; text-align: center;">
                Estimado(a) <strong style="color: #02042a;">{{ $declaracion->nombre_contribuyente }}</strong>,<br>
                Le informamos que el proceso de su declaración <strong>#{{ $declaracion->id }}</strong> ha sido completado y finalizado satisfactoriamente en nuestro sistema.
            </p>

            <div style="background: #f0fdf4; border-left: 4px solid #22c55e; padding: 20px; border-radius: 8px; margin-bottom: 25px;">
                <h4 style="color: #15803d; margin: 0 0 8px 0; font-size: 16px;">Estado: Finalizado</h4>
                <p style="color: #166534; margin: 0; font-size: 14px;">
                    Su expediente ha sido cerrado. Gracias por utilizar nuestros servicios en línea.
                </p>
            </div>

            <p style="color: #64748b; font-size: 14px; text-align: center; margin-bottom: 20px; line-height: 1.6;">
                Si requiere realizar otro trámite, no dude en visitar nuevamente nuestra plataforma.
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
