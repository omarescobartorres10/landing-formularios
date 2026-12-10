<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>Envío de Documentos</title>
</head>
<body style="margin:0; padding:0; background-color:#f1f5f9; font-family:Arial, Helvetica, sans-serif; -webkit-text-size-adjust:none; -ms-text-size-adjust:none;">

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f1f5f9" style="background-color:#f1f5f9; margin:0; padding:0; width:100%;">
    <tr>
        <td align="center" style="padding:20px 10px;">

            <!-- Contenedor principal -->
            <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" bgcolor="#ffffff" style="width:100%; max-width:600px; background-color:#ffffff; border-collapse:collapse; margin:0 auto;">
                
                <!-- Header -->
                <tr>
                    <td align="center" bgcolor="#02042a" style="background:#02042a; background-color:#02042a; padding:30px 25px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#02042a" style="background:#02042a; background-color:#02042a;">
                            <tr>
                                <td align="center" bgcolor="#02042a" style="background:#02042a; background-color:#02042a;">
                                    <div style="margin:0; color:#ffffff !important; font-size:24px; line-height:1.4; font-weight:700; text-align:center;">
                                        <span style="color:#ffffff !important;">Alcaldía La Paz Este</span>
                                    </div>
                                    <div style="margin:10px 0 0 0; color:#ffffff !important; font-size:14px; line-height:1.4; font-weight:500; text-align:center;">
                                        <span style="color:#ffffff !important;">Unidad de Cuentas Corrientes</span>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Content -->
                <tr>
                    <td style="padding:40px 30px; background-color:#ffffff;">

                        <div style="color:#02042a; margin:0 0 20px 0; text-align:center; font-size:22px; line-height:1.4; font-weight:700;">
                            📄 Envío de Documentos
                        </div>

                        <p style="color:#64748b; line-height:1.6; margin:0 0 25px 0; text-align:center; font-size:15px;">
                            Estimado(a) <strong style="color:#02042a;">{{ $estadoCuenta->tipo_consulta === 'empresa' ? $estadoCuenta->nombre_contribuyente : $estadoCuenta->nombre_propietario }}</strong>,<br>
                            Adjunto a este correo encontrará la documentación solicitada (Factura / Recibo / Estado de Cuenta) relacionada con su solicitud <strong>#{{ $estadoCuenta->codigo_seguimiento }}</strong>.
                        </p>

                        <!-- Caja adjuntos -->
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:30px;">
                            <tr>
                                <td align="center">
                                    <table role="presentation" cellpadding="0" cellspacing="0" border="0" bgcolor="#eff6ff" style="background:#eff6ff; border:1px solid #bfdbfe; border-radius:12px;">
                                        <tr>
                                            <td align="center" style="padding:20px 30px;">
                                                <div style="font-size:40px; line-height:1; margin:0 0 10px 0;">📎</div>
                                                <div style="color:#1e40af; font-weight:600; display:block; font-size:15px; line-height:1.5;">
                                                    Revise los archivos adjuntos
                                                </div>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>

                        <p style="color:#64748b; font-size:14px; text-align:center; margin:0 0 20px 0; line-height:1.6;">
                            Si tiene alguna consulta adicional, no dude en responder a este correo o visitar nuestras oficinas.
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