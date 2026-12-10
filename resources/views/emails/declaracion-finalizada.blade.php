<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>Trámite Finalizado</title>
</head>
<body style="margin:0; padding:0; background-color:#f1f5f9; font-family:Arial, Helvetica, sans-serif; -webkit-text-size-adjust:none; -ms-text-size-adjust:none;">

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f1f5f9" style="width:100%; margin:0; padding:0; background-color:#f1f5f9;">
    <tr>
        <td align="center" style="padding:20px 10px;">

            <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" bgcolor="#ffffff" style="width:100%; max-width:600px; margin:0 auto; background-color:#ffffff; border-collapse:collapse;">
                
                <!-- Header -->
                <tr>
                    <td align="center" bgcolor="#059669" style="background:#059669; background-color:#059669; padding:30px 25px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#059669" style="background:#059669; background-color:#059669;">
                            <tr>
                                <td align="center" bgcolor="#059669" style="background:#059669; background-color:#059669;">
                                    <div style="margin:0; color:#ffffff !important; font-size:24px; line-height:1.4; font-weight:700; text-align:center;">
                                        <span style="color:#ffffff !important;">Alcaldía La Paz Este</span>
                                    </div>
                                    <div style="margin:10px 0 0 0; color:#ffffff !important; font-size:14px; line-height:1.4; font-weight:500; text-align:center;">
                                        <span style="color:#ffffff !important;">Trámite Finalizado</span>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Content -->
                <tr>
                    <td style="padding:40px 30px; background-color:#ffffff;">

                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:20px;">
                            <tr>
                                <td align="center" style="font-size:48px; line-height:1;">✅</td>
                            </tr>
                        </table>

                        <div style="color:#065f46; margin:0 0 20px 0; text-align:center; font-size:22px; line-height:1.4; font-weight:700;">
                            ¡Proceso Finalizado con Éxito!
                        </div>

                        <p style="color:#64748b; line-height:1.6; margin:0 0 25px 0; text-align:center; font-size:15px;">
                            Estimado(a) <strong style="color:#02042a;">{{ $declaracion->nombre_contribuyente }}</strong>,<br>
                            Le informamos que el proceso de su declaración <strong>#{{ $declaracion->id }}</strong> ha sido completado y finalizado satisfactoriamente en nuestro sistema.
                        </p>

                        <!-- Estado -->
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f0fdf4" style="background:#f0fdf4; border:1px solid #bbf7d0; border-left:4px solid #22c55e; border-radius:8px; margin-bottom:25px;">
                            <tr>
                                <td style="padding:20px;">
                                    <div style="color:#15803d; margin:0 0 8px 0; font-size:16px; line-height:1.4; font-weight:700;">
                                        Estado: Finalizado
                                    </div>
                                    <p style="color:#166534; margin:0; font-size:14px; line-height:1.6;">
                                        Su expediente ha sido cerrado. Gracias por utilizar nuestros servicios en línea.
                                    </p>
                                </td>
                            </tr>
                        </table>

                        <p style="color:#64748b; font-size:14px; text-align:center; margin:0 0 20px 0; line-height:1.6;">
                            Si requiere realizar otro trámite, no dude en visitar nuevamente nuestra plataforma.
                        </p>

                        <p style="color:#9ca3af; font-size:13px; text-align:center; margin:0; line-height:1.6;">
                            Este es un correo automático de notificación.
                        </p>

                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td align="center" bgcolor="#ffffff" style="padding:25px; color:#9ca3af; font-size:12px; line-height:1.6; border-top:1px solid #e5e7eb; background-color:#ffffff;">
                        <p style="margin:0;">© {{ date('Y') }} Alcaldía La Paz Este</p>
                        <p style="margin:5px 0 0 0;">Todos los derechos reservados</p>
                    </td>
                </tr>

            </table>

        </td>
    </tr>
</table>
</body>
</html>