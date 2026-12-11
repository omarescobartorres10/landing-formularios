<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>Actualización de Estado</title>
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

                        <div style="color:#02042a; margin:0 0 20px 0; text-align:center; font-size:22px; line-height:1.4; font-weight:700;">
                            Actualización de Estado
                        </div>

                        <p style="color:#64748b; line-height:1.6; margin:0 0 25px 0; text-align:center; font-size:15px;">
                            Estimado(a) <strong style="color:#02042a;">{{ $declaracion->nombre_contribuyente }}</strong>,<br>
                            le informamos que el estado de su declaración ha sido actualizado.
                        </p>

                        <!-- Status Badge -->
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:25px;">
                            <tr>
                                <td align="center">
                                    @if($declaracion->estado === 'aprobado')
                                        <span style="display:inline-block; background:#dcfce7; color:#166534; padding:12px 30px; border:1px solid #86efac; border-radius:30px; font-size:18px; font-weight:700;">
                                            ✓ APROBADO
                                        </span>
                                    @elseif($declaracion->estado === 'observado')
                                        <span style="display:inline-block; background:#dbeafe; color:#1e40af; padding:12px 30px; border:1px solid #93c5fd; border-radius:30px; font-size:18px; font-weight:700;">
                                            ! OBSERVADO
                                        </span>
                                    @elseif($declaracion->estado === 'fiscalizacion')
                                        <span style="display:inline-block; background:#ede9fe; color:#5b21b6; padding:12px 30px; border:1px solid #c4b5fd; border-radius:30px; font-size:18px; font-weight:700;">
                                            ⏳ FISCALIZACIÓN
                                        </span>
                                    @elseif($declaracion->estado === 'rechazado')
                                        <span style="display:inline-block; background:#fef2f2; color:#991b1b; padding:12px 30px; border:1px solid #fca5a5; border-radius:30px; font-size:18px; font-weight:700;">
                                            ✕ RECHAZADO
                                        </span>
                                    @else
                                        <span style="display:inline-block; background:#fef3c7; color:#92400e; padding:12px 30px; border:1px solid #fde68a; border-radius:30px; font-size:18px; font-weight:700; text-transform:uppercase;">
                                            ⏳ {{ str_replace('_', ' ', $declaracion->estado) }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        </table>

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
                                    </table>
                                </td>
                            </tr>
                        </table>

                        @if($declaracion->observaciones)
                        <!-- Observations -->
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#fef3c7" style="background:#fef3c7; border:1px solid #fde68a; border-left:4px solid #f59e0b; border-radius:12px; margin-bottom:25px;">
                            <tr>
                                <td style="padding:20px;">
                                    <div style="color:#92400e; margin:0 0 10px 0; font-size:14px; font-weight:700;">
                                        💬 Observaciones:
                                    </div>
                                    <p style="color:#78350f; margin:0; font-size:14px; line-height:1.6;">
                                        {{ $declaracion->observaciones }}
                                    </p>
                                </td>
                            </tr>
                        </table>
                        @endif

                        @if($declaracion->estado === 'aprobado')
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#dcfce7" style="background:#dcfce7; border:1px solid #86efac; border-left:4px solid #10b981; border-radius:12px; margin-bottom:25px;">
                            <tr>
                                <td style="padding:20px;">
                                    <p style="color:#166534; margin:0; font-size:14px; line-height:1.6;">
                                        <strong>🎉 ¡Felicidades!</strong><br>
                                        Su declaración ha sido aprobada exitosamente. Gracias por cumplir con sus obligaciones tributarias.
                                    </p>
                                </td>
                            </tr>
                        </table>

                        <!-- Payment Info -->
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#fefce8" style="background:#fefce8; border:1px solid #fde68a; border-left:4px solid #f59e0b; border-radius:12px; margin-bottom:25px;">
                            <tr>
                                <td style="padding:20px;">
                                    <div style="color:#854d0e; margin:0 0 12px 0; font-size:15px; font-weight:700;">
                                        💳 Información de Pago
                                    </div>

                                    <p style="color:#713f12; margin:0 0 10px 0; font-size:13px; line-height:1.6;">
                                        <strong>Si desea pagar en efectivo puede pagar en la Alcaldía.</strong><br>
                                        Los siguientes métodos de pago son: transferencia, depósito y cheque.
                                    </p>

                                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#ffffff" style="background:#ffffff; border:1px solid #fef08a; border-radius:8px; margin-bottom:12px;">
                                        <tr>
                                            <td style="padding:15px;">
                                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                                    <tr>
                                                        <td style="padding:4px 0; color:#92400e; font-size:12px;">Correo a consultar</td>
                                                        <td style="padding:4px 0; color:#1e293b; font-size:12px; font-weight:600; text-align:right;">
                                                            Escribir a este correo: tributaria@lapazeste.gob.sv
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </table>

                                    <p style="color:#713f12; margin:12px 0 0 0; font-size:13px; line-height:1.6;">
                                        Una vez realizado el pago, suba su comprobante ingresando a nuestro sitio web en la sección <strong>"Subir Comprobante de Pago"</strong> con su código de seguimiento.
                                    </p>
                                </td>
                            </tr>
                        </table>

                        @elseif($declaracion->estado === 'observado')
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#dbeafe" style="background:#dbeafe; border:1px solid #93c5fd; border-left:4px solid #3b82f6; border-radius:12px; margin-bottom:25px;">
                            <tr>
                                <td style="padding:20px;">
                                    <p style="color:#1e40af; margin:0; font-size:14px; line-height:1.6;">
                                        <strong>📌 Acción requerida:</strong><br>
                                        Su declaración ha sido observada. Por favor, revise las observaciones y realice las correcciones necesarias.
                                    </p>
                                </td>
                            </tr>
                        </table>

                        <!-- Código seguimiento -->
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f8fafc" style="background:#f8fafc; border:2px solid #e5e7eb; border-radius:12px; margin-bottom:25px;">
                            <tr>
                                <td style="padding:25px;">
                                    <div style="color:#02042a; margin:0 0 15px 0; font-size:16px; font-weight:700; text-align:center;">
                                        🔍 Su Código de Seguimiento
                                    </div>

                                    <div style="font-size:32px; line-height:1.3; font-weight:700; color:#195fd3; text-align:center; margin:15px 0; letter-spacing:2px;">
                                        {{ $declaracion->codigo_seguimiento }}
                                    </div>

                                    <p style="color:#64748b; font-size:14px; text-align:center; margin:10px 0 15px 0; line-height:1.6;">
                                        Guarde este código. Lo necesitará junto con su NIT/DUI para editar su declaración.
                                    </p>

                                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                        <tr>
                                            <td align="center">
                                                <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                                    <tr>
                                                        <td align="center" bgcolor="#195fd3" style="background:#195fd3; border-radius:10px;">
                                                            <a href="{{ route('seguimiento.editar', $declaracion->codigo_seguimiento) }}" style="display:inline-block; background:#195fd3; color:#ffffff !important; padding:14px 28px; border-radius:10px; text-decoration:none; font-weight:600; font-size:14px;">
                                                                <span style="color:#ffffff !important;">Editar Declaración →</span>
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

                        @elseif($declaracion->estado === 'rechazado')
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#fef2f2" style="background:#fef2f2; border:1px solid #fca5a5; border-left:4px solid #ef4444; border-radius:12px; margin-bottom:25px;">
                            <tr>
                                <td style="padding:20px;">
                                    <p style="color:#991b1b; margin:0; font-size:14px; line-height:1.6;">
                                        <strong>⚠️ Importante:</strong><br>
                                        Su declaración ha sido denegada. El proceso de esta declaración ha finalizado.
                                    </p>
                                </td>
                            </tr>
                        </table>
                        @endif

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