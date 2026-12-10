<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>Comprobante de Pago Recibido</title>
</head>
<body style="margin:0; padding:0; background-color:#f0f4f8; font-family:Arial, Helvetica, sans-serif; -webkit-text-size-adjust:none; -ms-text-size-adjust:none;">

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f0f4f8" style="background-color:#f0f4f8; padding:40px 20px; margin:0;">
    <tr>
        <td align="center">

            <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" bgcolor="#ffffff" style="width:100%; max-width:600px; background-color:#ffffff; border-collapse:collapse; margin:0 auto;">
                
                <!-- Header -->
                <tr>
                    <td align="center" bgcolor="#059669" style="background:#059669; background-color:#059669; padding:40px 30px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#059669" style="background:#059669; background-color:#059669;">
                            <tr>
                                <td align="center" bgcolor="#059669" style="background:#059669; background-color:#059669;">
                                    <div style="margin:0; color:#ffffff !important; font-size:22px; line-height:1.4; font-weight:700; text-align:center;">
                                        <span style="color:#ffffff !important;">Comprobante de Pago Recibido</span>
                                    </div>
                                    <div style="margin:10px 0 0 0; color:#ffffff !important; font-size:14px; line-height:1.4; font-weight:500; text-align:center;">
                                        <span style="color:#ffffff !important;">Alcaldía Municipal La Paz Este</span>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Content -->
                <tr>
                    <td style="padding:35px 30px; background-color:#ffffff;">
                        <p style="color:#1e293b; font-size:16px; margin:0 0 20px 0; line-height:1.6;">
                            Se ha recibido un nuevo comprobante de pago que requiere verificación.
                        </p>

                        <!-- Info Box -->
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f8fafc" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; margin-bottom:25px;">
                            <tr>
                                <td style="padding:20px;">
                                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                        <tr>
                                            <td style="padding:6px 0; color:#64748b; font-size:13px; width:40%;">Código de Seguimiento</td>
                                            <td style="padding:6px 0; color:#1e293b; font-size:13px; font-weight:600;">{{ $record->codigo_seguimiento }}</td>
                                        </tr>
                                        <tr>
                                            <td style="padding:6px 0; color:#64748b; font-size:13px;">Tipo de Solicitud</td>
                                            <td style="padding:6px 0; color:#1e293b; font-size:13px;">{{ $tipoSolicitud }}</td>
                                        </tr>
                                        <tr>
                                            <td style="padding:6px 0; color:#64748b; font-size:13px;">Solicitante</td>
                                            <td style="padding:6px 0; color:#1e293b; font-size:13px;">{{ $nombreSolicitante }}</td>
                                        </tr>
                                        <tr>
                                            <td style="padding:6px 0; color:#64748b; font-size:13px;">Fecha de Recepción</td>
                                            <td style="padding:6px 0; color:#1e293b; font-size:13px;">{{ now()->format('d/m/Y H:i') }}</td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>

                        <!-- Action -->
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#fffbeb" style="background:#fffbeb; border:1px solid #fcd34d; border-radius:12px; margin-bottom:25px;">
                            <tr>
                                <td style="padding:20px;">
                                    <p style="margin:0; color:#92400e; font-size:14px; line-height:1.5;">
                                        ⚠️ <strong>Acción requerida:</strong> Verifique el comprobante de pago en el panel de administración y actualice el estado de pago de esta solicitud.
                                    </p>
                                </td>
                            </tr>
                        </table>

                        <!-- Button -->
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:20px;">
                            <tr>
                                <td align="center">
                                    <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                        <tr>
                                            <td align="center" bgcolor="#059669" style="background:#059669; border-radius:10px;">
                                                <a href="{{ url('/admin') }}"
                                                   style="display:inline-block; padding:14px 35px; background:#059669; color:#ffffff !important; text-decoration:none; border-radius:10px; font-weight:600; font-size:14px;">
                                                    <span style="color:#ffffff !important;">Ir al Panel de Administración →</span>
                                                </a>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td align="center" bgcolor="#f8fafc" style="background:#f8fafc; padding:25px 30px; text-align:center; border-top:1px solid #e2e8f0;">
                        <p style="margin:0; color:#94a3b8; font-size:12px; line-height:1.6;">
                            © {{ date('Y') }} Alcaldía Municipal La Paz Este<br>
                            Este es un correo generado automáticamente.
                        </p>
                    </td>
                </tr>

            </table>

        </td>
    </tr>
</table>
</body>
</html>