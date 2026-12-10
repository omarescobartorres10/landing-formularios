<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>Solicitud de Estado de Cuenta Recibida</title>
</head>
<body style="margin:0; padding:0; background-color:#f1f5f9; font-family:Arial, Helvetica, sans-serif; -webkit-text-size-adjust:none; -ms-text-size-adjust:none;">

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f1f5f9" style="width:100%; margin:0; padding:0; background-color:#f1f5f9;">
    <tr>
        <td align="center" style="padding:20px 10px;">

            <!-- Contenedor principal -->
            <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" bgcolor="#ffffff" style="width:100%; max-width:600px; margin:0 auto; background-color:#ffffff; border-collapse:collapse;">
                
                <!-- Header -->
                <tr>
                    <td align="center" bgcolor="#02042a" style="background:#02042a; background-color:#02042a; padding:32px 25px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#02042a" style="background:#02042a; background-color:#02042a;">
                            <tr>
                                <td align="center" bgcolor="#02042a" style="background:#02042a; background-color:#02042a;">
                                    <div style="margin:0; color:#ffffff !important; font-size:24px; line-height:1.4; font-weight:700; text-align:center;">
                                        <span style="color:#ffffff !important;">Solicitud de Estado de Cuenta Recibida</span>
                                    </div>
                                    <div style="margin:10px 0 0 0; color:#ffffff !important; font-size:14px; line-height:1.4; font-weight:500; text-align:center;">
                                        <span style="color:#ffffff !important;">Alcaldía La Paz Este</span>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Content -->
                <tr>
                    <td style="background-color:#f8f9fa; padding:30px;">
                        <p style="margin:0 0 16px 0; color:#333333; font-size:15px; line-height:1.6;">
                            Estimado(a) solicitante,
                        </p>

                        <p style="margin:0 0 20px 0; color:#333333; font-size:15px; line-height:1.6;">
                            Hemos recibido su solicitud de estado de cuenta. A continuación encontrará su código de seguimiento:
                        </p>

                        <!-- Código -->
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:20px 0;">
                            <tr>
                                <td align="center">
                                    <table role="presentation" cellpadding="0" cellspacing="0" border="0" bgcolor="#195fd3" style="background:#195fd3; background-color:#195fd3; border-radius:8px;">
                                        <tr>
                                            <td align="center" style="padding:15px 25px; color:#ffffff !important; font-size:24px; line-height:1.3; font-weight:700;">
                                                <span style="color:#ffffff !important;">{{ $estadoCuenta->codigo_seguimiento }}</span>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>

                        <!-- Info Box -->
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#ffffff" style="background:#ffffff; border-left:4px solid #195fd3; border-radius:8px; margin:20px 0;">
                            <tr>
                                <td style="padding:20px;">
                                    <div style="margin:0 0 16px 0; color:#111827; font-size:18px; line-height:1.4; font-weight:700;">
                                        Detalles de la Solicitud
                                    </div>

                                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                        <tr>
                                            <td style="padding:6px 0; color:#111827; font-size:14px; font-weight:700; width:40%; vertical-align:top;">Tipo de consulta:</td>
                                            <td style="padding:6px 0; color:#333333; font-size:14px;">{{ ucfirst($estadoCuenta->tipo_consulta) }}</td>
                                        </tr>

                                        <tr>
                                            <td style="padding:6px 0; color:#111827; font-size:14px; font-weight:700; vertical-align:top;">Distrito:</td>
                                            <td style="padding:6px 0; color:#333333; font-size:14px;">{{ $estadoCuenta->distrito }}</td>
                                        </tr>

                                        @if($estadoCuenta->tipo_consulta === 'empresa')
                                        <tr>
                                            <td style="padding:6px 0; color:#111827; font-size:14px; font-weight:700; vertical-align:top;">Contribuyente:</td>
                                            <td style="padding:6px 0; color:#333333; font-size:14px;">{{ $estadoCuenta->nombre_contribuyente }}</td>
                                        </tr>
                                        <tr>
                                            <td style="padding:6px 0; color:#111827; font-size:14px; font-weight:700; vertical-align:top;">NIT/DUI:</td>
                                            <td style="padding:6px 0; color:#333333; font-size:14px;">{{ $estadoCuenta->nit_dui }}</td>
                                        </tr>
                                        @else
                                        <tr>
                                            <td style="padding:6px 0; color:#111827; font-size:14px; font-weight:700; vertical-align:top;">Propietario:</td>
                                            <td style="padding:6px 0; color:#333333; font-size:14px;">{{ $estadoCuenta->nombre_propietario }}</td>
                                        </tr>
                                        <tr>
                                            <td style="padding:6px 0; color:#111827; font-size:14px; font-weight:700; vertical-align:top;">Matrícula:</td>
                                            <td style="padding:6px 0; color:#333333; font-size:14px;">{{ $estadoCuenta->matricula_inmueble }}</td>
                                        </tr>
                                        @endif

                                        <tr>
                                            <td style="padding:6px 0; color:#111827; font-size:14px; font-weight:700; vertical-align:top;">Fecha de solicitud:</td>
                                            <td style="padding:6px 0; color:#333333; font-size:14px;">{{ $estadoCuenta->created_at->format('d/m/Y H:i') }}</td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>

                        <p style="margin:0 0 16px 0; color:#333333; font-size:15px; line-height:1.6;">
                            Un delegado de su distrito procesará su solicitud a la brevedad. Le notificaremos cuando su estado de cuenta esté listo.
                        </p>

                        <p style="margin:0; color:#333333; font-size:15px; line-height:1.6;">
                            Guarde este código para futuras consultas sobre el estado de su solicitud.
                        </p>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td align="center" bgcolor="#ffffff" style="background-color:#ffffff; padding:24px 20px; border-top:1px solid #e5e7eb;">
                        <p style="margin:0 0 8px 0; color:#666666; font-size:14px; line-height:1.6;">
                            Este es un correo automático, por favor no responda a este mensaje.
                        </p>
                        <p style="margin:0; color:#666666; font-size:14px; line-height:1.6;">
                            © {{ date('Y') }} Alcaldía La Paz Este - Todos los derechos reservados
                        </p>
                    </td>
                </tr>

            </table>

        </td>
    </tr>
</table>
</body>
</html>