<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>Solicitud Recibida</title>
</head>
<body style="margin:0; padding:0; background-color:#f3f4f6; font-family:Arial, Helvetica, sans-serif; -webkit-text-size-adjust:none; -ms-text-size-adjust:none;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f3f4f6" style="background-color:#f3f4f6; margin:0; padding:0; width:100%;">
        <tr>
            <td align="center" style="padding:30px 15px;">

                <!-- Contenedor principal -->
                <table role="presentation" width="720" cellpadding="0" cellspacing="0" border="0" bgcolor="#ffffff" style="width:100%; max-width:720px; background-color:#ffffff; border-collapse:collapse; margin:0 auto;">
                    
                    <!-- Header -->
                    <tr>
                        <td align="center" bgcolor="#0b0f4f" style="background:#0b0f4f; background-color:#0b0f4f; padding:42px 25px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#0b0f4f" style="background:#0b0f4f; background-color:#0b0f4f;">
                                <tr>
                                    <td align="center" bgcolor="#0b0f4f" style="background:#0b0f4f; background-color:#0b0f4f;">
                                        <div style="font-size:30px; line-height:30px;">&nbsp;</div>

                                        <div style="margin:0; color:#ffffff !important; font-size:18px; line-height:1.4; font-weight:700; text-align:center;">
                                            <span style="color:#ffffff !important;">Solicitud de Estado de Cuenta Recibida</span>
                                        </div>

                                        <div style="margin:14px 0 0 0; color:#ffffff !important; font-size:12px; line-height:1.4; font-weight:600; text-align:center;">
                                            <span style="color:#ffffff !important;">Alcaldía La Paz Este</span>
                                        </div>

                                        <div style="font-size:10px; line-height:10px;">&nbsp;</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Espacio -->
                    <tr>
                        <td style="height:20px; line-height:20px; font-size:0;">&nbsp;</td>
                    </tr>

                    <!-- Cuerpo -->
                    <tr>
                        <td style="padding:0 24px 10px 24px; color:#1f2937; font-size:14px; line-height:1.7;">
                            <p style="margin:0 0 12px 0; color:#1f2937;">Estimado(a) solicitante,</p>
                            <p style="margin:0; color:#1f2937;">
                                Hemos recibido su solicitud de estado de cuenta. A continuación encontrará su código de seguimiento:
                            </p>
                        </td>
                    </tr>

                    <!-- Código -->
                    <tr>
                        <td style="padding:14px 24px 16px 24px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#2563eb" style="border-collapse:separate; background-color:#2563eb; border-radius:6px;">
                                <tr>
                                    <td align="center" bgcolor="#2563eb" style="background-color:#2563eb; color:#ffffff !important; font-size:20px; font-weight:700; padding:16px 20px; border-radius:6px;">
                                        <span style="color:#ffffff !important;">{{ $tramite->codigo_seguimiento }}</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Caja detalles -->
                    <tr>
                        <td style="padding:0 24px 18px 24px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f8fafc" style="background-color:#f8fafc; border-left:4px solid #2563eb; border-radius:6px;">
                                <tr>
                                    <td style="padding:24px 18px;">
                                        <div style="margin:0 0 18px 0; color:#111827; font-size:20px; line-height:1.4; font-weight:700;">
                                            Detalles de la Solicitud
                                        </div>

                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="font-size:14px; line-height:1.7; color:#374151;">
                                            <tr>
                                                <td style="padding:0 0 10px 0; font-weight:700; color:#111827; width:180px; vertical-align:top;">Tipo de consulta:</td>
                                                <td style="padding:0 0 10px 0; color:#374151;">
                                                    {{ \App\Models\Tramite::TIPOS[$tramite->tipo] ?? $tramite->tipo }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td style="padding:0 0 10px 0; font-weight:700; color:#111827; vertical-align:top;">Distrito:</td>
                                                <td style="padding:0 0 10px 0; color:#374151;">{{ $tramite->distrito }}</td>
                                            </tr>

                                            <tr>
                                                <td style="padding:0 0 10px 0; font-weight:700; color:#111827; vertical-align:top;">Contribuyente:</td>
                                                <td style="padding:0 0 10px 0; color:#374151;">{{ $tramite->nombre_solicitante }}</td>
                                            </tr>

                                            @if($tramite->nit_dui)
                                            <tr>
                                                <td style="padding:0 0 10px 0; font-weight:700; color:#111827; vertical-align:top;">NIT/DUI:</td>
                                                <td style="padding:0 0 10px 0; color:#374151;">{{ $tramite->nit_dui }}</td>
                                            </tr>
                                            @endif

                                            @if($tramite->direccion)
                                            <tr>
                                                <td style="padding:0 0 10px 0; font-weight:700; color:#111827; vertical-align:top;">Dirección:</td>
                                                <td style="padding:0 0 10px 0; color:#374151;">{{ $tramite->direccion }}</td>
                                            </tr>
                                            @endif

                                            <tr>
                                                <td style="padding:0; font-weight:700; color:#111827; vertical-align:top;">Fecha de solicitud:</td>
                                                <td style="padding:0; color:#374151;">{{ $tramite->created_at->format('d/m/Y H:i') }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Texto inferior -->
                    <tr>
                        <td style="padding:0 24px 4px 24px; color:#374151; font-size:14px; line-height:1.7;">
                            <p style="margin:0 0 10px 0; color:#374151;">
                                Un delegado de su distrito procesará su solicitud a la brevedad. Le notificaremos cuando su estado de cuenta esté listo.
                            </p>
                            <p style="margin:0 0 24px 0; color:#374151;">
                                Guarde este código para futuras consultas sobre el estado de su solicitud.
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center" bgcolor="#ffffff" style="padding:18px 24px 26px 24px; background-color:#ffffff; border-top:1px solid #e5e7eb; color:#9ca3af; font-size:12px; line-height:1.6;">
                            © {{ date('Y') }} Alcaldía La Paz Este<br>
                            Este es un correo automático. No responda a este mensaje.
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>