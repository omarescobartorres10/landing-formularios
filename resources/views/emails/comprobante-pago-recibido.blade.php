<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin:0;padding:0;background-color:#f0f4f8;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f0f4f8;padding:40px 20px;">
    <tr>
        <td align="center">
            <table width="600" cellpadding="0" cellspacing="0" style="background:white;border-radius:16px;overflow:hidden;box-shadow:0 10px 40px rgba(0,0,0,0.1);">
                <!-- Header -->
                <tr>
                    <td style="background:linear-gradient(135deg,#059669 0%,#047857 50%,#065f46 100%);padding:40px 30px;text-align:center;">
                        <h1 style="color:white;margin:0;font-size:22px;font-weight:700;">Comprobante de Pago Recibido</h1>
                        <p style="color:rgba(255,255,255,0.8);margin:10px 0 0;font-size:14px;">Alcaldía Municipal La Paz Este</p>
                    </td>
                </tr>

                <!-- Content -->
                <tr>
                    <td style="padding:35px 30px;">
                        <p style="color:#1e293b;font-size:16px;margin:0 0 20px;">
                            Se ha recibido un nuevo comprobante de pago que requiere verificación.
                        </p>

                        <!-- Info Box -->
                        <table width="100%" cellpadding="0" cellspacing="0" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;margin-bottom:25px;">
                            <tr><td style="padding:20px;">
                                <table width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td style="padding:6px 0;color:#64748b;font-size:13px;width:40%;">Código de Seguimiento</td>
                                        <td style="padding:6px 0;color:#1e293b;font-size:13px;font-weight:600;">{{ $record->codigo_seguimiento }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding:6px 0;color:#64748b;font-size:13px;">Tipo de Solicitud</td>
                                        <td style="padding:6px 0;color:#1e293b;font-size:13px;">{{ $tipoSolicitud }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding:6px 0;color:#64748b;font-size:13px;">Solicitante</td>
                                        <td style="padding:6px 0;color:#1e293b;font-size:13px;">{{ $nombreSolicitante }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding:6px 0;color:#64748b;font-size:13px;">Fecha de Recepción</td>
                                        <td style="padding:6px 0;color:#1e293b;font-size:13px;">{{ now()->format('d/m/Y H:i') }}</td>
                                    </tr>
                                </table>
                            </td></tr>
                        </table>

                        <!-- Action -->
                        <table width="100%" cellpadding="0" cellspacing="0" style="background:#fffbeb;border:1px solid #fcd34d;border-radius:12px;margin-bottom:25px;">
                            <tr><td style="padding:20px;">
                                <p style="margin:0;color:#92400e;font-size:14px;line-height:1.5;">
                                    ⚠️ <strong>Acción requerida:</strong> Verifique el comprobante de pago en el panel de administración y actualice el estado de pago de esta solicitud.
                                </p>
                            </td></tr>
                        </table>

                        <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:20px;">
                            <tr>
                                <td align="center">
                                    <a href="{{ url('/admin') }}" style="display:inline-block;padding:14px 35px;background:linear-gradient(135deg,#059669 0%,#047857 100%);color:white;text-decoration:none;border-radius:10px;font-weight:600;font-size:14px;">
                                        Ir al Panel de Administración →
                                    </a>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td style="background:#f8fafc;padding:25px 30px;text-align:center;border-top:1px solid #e2e8f0;">
                        <p style="margin:0;color:#94a3b8;font-size:12px;">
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
