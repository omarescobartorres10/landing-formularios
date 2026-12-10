<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>Declaración Recibida</title>
</head>
<body style="margin:0; padding:0; background-color:#f1f5f9; font-family:Arial, Helvetica, sans-serif; -webkit-text-size-adjust:none; -ms-text-size-adjust:none;">

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f1f5f9" style="width:100%; margin:0; padding:0; background-color:#f1f5f9;">
    <tr>
        <td align="center" style="padding:20px 10px;">

            <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" bgcolor="#ffffff" style="width:100%; max-width:600px; margin:0 auto; background-color:#ffffff; border-collapse:collapse;">
                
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
                                        <span style="color:#ffffff !important;">Sistema de Declaraciones</span>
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
                                <td align="center">
                                    <div style="color:#02042a; margin:0; text-align:center; font-size:24px; line-height:1.4; font-weight:700; border-bottom:2px solid #10b981; display:inline-block; padding-bottom:10px;">
                                        ¡Declaración Recibida!
                                    </div>
                                </td>
                            </tr>
                        </table>

                        <p style="color:#64748b; line-height:1.6; margin:0 0 25px 0; text-align:center; font-size:15px;">
                            Estimado(a) <strong style="color:#02042a;">{{ $declaracion->nombre_contribuyente }}</strong>,<br>
                            hemos recibido su declaración de activos correctamente.
                        </p>

                        <!-- Details Card -->
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f8fafc" style="background:#f8fafc; border:1px solid #e5e7eb; border-radius:12px; margin-bottom:25px;">
                            <tr>
                                <td style="padding:25px;">
                                    <div style="color:#02042a; margin:0 0 15px 0; font-size:16px; font-weight:700; border-bottom:2px solid #e5e7eb; padding-bottom:10px;">
                                        📋 Detalles de la Declaración
                                    </div>

                                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse;">
                                        <tr>
                                            <td style="padding:8px 0; color:#64748b; font-size:14px;">Número de Referencia:</td>
                                            <td style="padding:8px 0; color:#02042a; font-weight:600; text-align:right; font-size:14px;">
                                                #{{ $declaracion->id }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding:8px 0; color:#64748b; font-size:14px;">NIT/DUI:</td>
                                            <td style="padding:8px 0; color:#02042a; font-weight:600; text-align:right; font-size:14px;">
                                                {{ $declaracion->nit_dui }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding:8px 0; color:#64748b; font-size:14px;">Año Fiscal:</td>
                                            <td style="padding:8px 0; color:#02042a; font-weight:600; text-align:right; font-size:14px;">
                                                {{ $declaracion->anio }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding:8px 0; color:#64748b; font-size:14px;">Monto Declarado:</td>
                                            <td style="padding:8px 0; color:#195fd3; font-weight:700; text-align:right; font-size:16px;">
                                                ${{ number_format($declaracion->monto_activo, 2) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding:8px 0; color:#64748b; font-size:14px;">Estado:</td>
                                            <td style="padding:8px 0; text-align:right;">
                                                <span style="display:inline-block; background:#fef3c7; color:#92400e; padding:4px 12px; border:1px solid #fde68a; border-radius:20px; font-size:12px; font-weight:500;">
                                                    {{ $declaracion->estado }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding:8px 0; color:#64748b; font-size:14px;">Fecha de Recepción:</td>
                                            <td style="padding:8px 0; color:#02042a; font-weight:600; text-align:right; font-size:14px;">
                                                {{ $declaracion->created_at->format('d/m/Y H:i') }}
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>

                        <!-- Código de Seguimiento -->
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#02042a" style="background:#02042a; border-radius:12px; margin-bottom:25px;">
                            <tr>
                                <td align="center" style="padding:25px;">
                                    <p style="color:#ffffff !important; margin:0 0 10px 0; font-size:14px; font-weight:500; line-height:1.5;">
                                        <span style="color:#ffffff !important;">🔍 Su Código de Seguimiento</span>
                                    </p>

                                    <table role="presentation" cellpadding="0" cellspacing="0" border="0" bgcolor="#1f2a44" style="background:rgba(255,255,255,0.15); border-radius:8px; margin:15px auto;">
                                        <tr>
                                            <td align="center" style="padding:15px 20px;">
                                                <p style="color:#ffffff !important; font-size:28px; font-weight:700; margin:0; letter-spacing:2px; font-family:'Courier New', monospace; line-height:1.3;">
                                                    <span style="color:#ffffff !important;">{{ $declaracion->codigo_seguimiento }}</span>
                                                </p>
                                            </td>
                                        </tr>
                                    </table>

                                    <p style="color:#ffffff !important; margin:15px 0 0 0; font-size:13px; line-height:1.5;">
                                        <span style="color:#ffffff !important;"><strong>Guarde este código.</strong> Lo necesitará junto con su NIT/DUI para consultar el estado de su declaración en cualquier momento.</span>
                                    </p>

                                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:15px;">
                                        <tr>
                                            <td align="center">
                                                <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                                    <tr>
                                                        <td align="center" bgcolor="#ffffff" style="background:#ffffff; border-radius:8px;">
                                                            <a href="{{ url('/seguimiento') }}" style="display:inline-block; background:#ffffff; color:#02042a !important; padding:12px 30px; border-radius:8px; text-decoration:none; font-weight:600; font-size:14px;">
                                                                <span style="color:#02042a !important;">Consultar Estado Ahora →</span>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>

                        <!-- Próximos pasos -->
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#dbeafe" style="background:#dbeafe; border:1px solid #bfdbfe; border-left:4px solid #195fd3; border-radius:12px; margin-bottom:25px;">
                            <tr>
                                <td style="padding:20px;">
                                    <p style="color:#1e40af; margin:0; font-size:14px; line-height:1.6;">
                                        <strong>📌 Próximos pasos:</strong><br>
                                        Su declaración será revisada por nuestro equipo. Le notificaremos por este medio cuando haya una actualización en el estado de su trámite.
                                    </p>
                                </td>
                            </tr>
                        </table>

                        <p style="color:#9ca3af; font-size:13px; text-align:center; margin:0; line-height:1.6;">
                            Este es un correo automático, por favor no responda a este mensaje.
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