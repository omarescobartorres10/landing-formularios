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
                    <td style="background:linear-gradient(135deg,#02042a 0%,#191b53 50%,#195fd3 100%);padding:40px 30px;text-align:center;">
                        <h1 style="color:white;margin:0;font-size:22px;font-weight:700;">Actualización de Trámite</h1>
                        <p style="color:rgba(255,255,255,0.8);margin:10px 0 0;font-size:14px;">Alcaldía Municipal La Paz Este</p>
                    </td>
                </tr>

                <!-- Content -->
                <tr>
                    <td style="padding:35px 30px;">
                        <p style="color:#1e293b;font-size:16px;margin:0 0 20px;">
                            Estimado(a) <strong>{{ $tramite->nombre_solicitante }}</strong>,
                        </p>
                        <p style="color:#475569;font-size:15px;line-height:1.6;margin:0 0 25px;">
                            Le informamos que el estado de su trámite ha sido actualizado.
                        </p>

                        <!-- Status Badge -->
                        <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:25px;">
                            <tr>
                                <td align="center">
                                    @php
                                        $statusConfig = [
                                            'completado' => ['bg' => '#dcfce7', 'color' => '#166534', 'border' => '#86efac', 'label' => 'Completado'],
                                            'aprobado' => ['bg' => '#dcfce7', 'color' => '#166534', 'border' => '#86efac', 'label' => 'Aprobado'],
                                            'observado' => ['bg' => '#fef3c7', 'color' => '#92400e', 'border' => '#fcd34d', 'label' => 'Observado'],
                                            'rechazado' => ['bg' => '#fee2e2', 'color' => '#991b1b', 'border' => '#fca5a5', 'label' => 'Rechazado'],
                                            'en_proceso' => ['bg' => '#dbeafe', 'color' => '#1e40af', 'border' => '#93c5fd', 'label' => 'En Proceso'],
                                            'pendiente' => ['bg' => '#f3f4f6', 'color' => '#374151', 'border' => '#d1d5db', 'label' => 'Pendiente'],
                                            'subsanado' => ['bg' => '#e0e7ff', 'color' => '#3730a3', 'border' => '#a5b4fc', 'label' => 'Subsanado'],
                                            'emision_recibos' => ['bg' => '#fef3c7', 'color' => '#92400e', 'border' => '#fde68a', 'label' => 'Emisión de Recibos'],
                                            'envio_recibos' => ['bg' => '#e0e7ff', 'color' => '#3730a3', 'border' => '#a5b4fc', 'label' => 'Envío de Recibos'],
                                            'finalizado' => ['bg' => '#f0fdf4', 'color' => '#14532d', 'border' => '#86efac', 'label' => 'Finalizado'],
                                        ];
                                        $sc = $statusConfig[$tramite->estado] ?? $statusConfig['pendiente'];
                                    @endphp
                                    <span style="display:inline-block;padding:10px 30px;background:{{ $sc['bg'] }};color:{{ $sc['color'] }};border:2px solid {{ $sc['border'] }};border-radius:25px;font-weight:700;font-size:16px;">
                                        {{ $sc['label'] }}
                                    </span>
                                </td>
                            </tr>
                        </table>

                        <!-- Info Box -->
                        <table width="100%" cellpadding="0" cellspacing="0" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;margin-bottom:25px;">
                            <tr><td style="padding:20px;">
                                <table width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td style="padding:6px 0;color:#64748b;font-size:13px;width:40%;">Código de Seguimiento</td>
                                        <td style="padding:6px 0;color:#1e293b;font-size:13px;font-weight:600;">{{ $tramite->codigo_seguimiento }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding:6px 0;color:#64748b;font-size:13px;">Tipo de Trámite</td>
                                        <td style="padding:6px 0;color:#1e293b;font-size:13px;">{{ $tramite->nombre_tipo }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding:6px 0;color:#64748b;font-size:13px;">Distrito</td>
                                        <td style="padding:6px 0;color:#1e293b;font-size:13px;">{{ $tramite->distrito }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding:6px 0;color:#64748b;font-size:13px;">NIT/DUI</td>
                                        <td style="padding:6px 0;color:#1e293b;font-size:13px;">{{ $tramite->nit_dui ?? 'N/A' }}</td>
                                    </tr>
                                </table>
                            </td></tr>
                        </table>

                        <!-- Observaciones (if observed/rejected) -->
                        @if($tramite->observaciones && in_array($tramite->estado, ['observado', 'rechazado']))
                        <table width="100%" cellpadding="0" cellspacing="0" style="background:#fffbeb;border:1px solid #fcd34d;border-radius:12px;margin-bottom:25px;">
                            <tr><td style="padding:20px;">
                                <p style="margin:0 0 8px;font-weight:700;color:#92400e;font-size:14px;">📝 Observaciones:</p>
                                <p style="margin:0;color:#78350f;font-size:14px;line-height:1.5;">{{ $tramite->observaciones }}</p>
                            </td></tr>
                        </table>
                        @endif

                        <!-- Action Button (if observed) -->
                        @if($tramite->estado === 'observado')
                        <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:25px;">
                            <tr>
                                <td align="center">
                                    <a href="{{ route('seguimiento.editar', $tramite->codigo_seguimiento) }}" style="display:inline-block;padding:14px 35px;background:linear-gradient(135deg,#195fd3 0%,#191b53 100%);color:white;text-decoration:none;border-radius:10px;font-weight:600;font-size:14px;">
                                        Editar Trámite →
                                    </a>
                                </td>
                            </tr>
                        </table>
                        <p style="color:#64748b;font-size:13px;text-align:center;margin:0;">
                            Haga clic en el botón para corregir las observaciones indicadas.
                        </p>
                        @endif

                        <!-- Completed notice -->
                        @if(in_array($tramite->estado, ['completado', 'aprobado', 'finalizado']))
                        <table width="100%" cellpadding="0" cellspacing="0" style="background:#f0fdf4;border:1px solid #86efac;border-radius:12px;margin-bottom:25px;">
                            <tr><td style="padding:20px;">
                                <p style="margin:0;color:#166534;font-size:14px;line-height:1.5;">
                                    ✅ Su trámite ha sido completado exitosamente. Si se adjuntó algún documento, lo encontrará adjunto a este correo.
                                </p>
                            </td></tr>
                        </table>

                        <!-- Payment Info -->
                        <table width="100%" cellpadding="0" cellspacing="0" style="background:#fefce8;border:1px solid #fde047;border-radius:12px;margin-bottom:25px;">
                            <tr><td style="padding:20px;">
                                <p style="margin:0 0 12px;font-weight:700;color:#854d0e;font-size:15px;">💳 Información de Pago</p>
                                <p style="margin:0 0 10px;color:#713f12;font-size:13px;line-height:1.6;">
                                    <strong>Si desea pagar en efectivo puede pagar en la Alcaldía.</strong><br>
                                    Los siguientes métodos de pago son: transferencia, depósito y cheque.
                                </p>
                                <table width="100%" cellpadding="0" cellspacing="0" style="background:white;border-radius:8px;border:1px solid #fef08a;">
                                    <tr><td style="padding:15px;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            {{-- <tr>
                                                <td style="padding:4px 0;color:#92400e;font-size:12px;">Banco</td>
                                                <td style="padding:4px 0;color:#1e293b;font-size:12px;font-weight:600;">Solicitar a Tesorería</td>
                                            </tr> --}}
                                            {{-- <tr>
                                                <td style="padding:4px 0;color:#92400e;font-size:12px;">Número de Cuenta</td>
                                                <td style="padding:4px 0;color:#1e293b;font-size:12px;font-weight:600;">Solicitar a Tesorería</td>
                                            </tr> --}}
                                            <tr>
                                <td style="padding: 4px 0; color: #92400e; font-size: 12px;">Correo a consultar</td>
                                            <td style="padding: 4px 0; color: #1e293b; font-size: 12px; font-weight: 600; text-align: right;">Escribir a este correo: tributaria@lapazeste.gob.sv</td>
                                           
                                            <tr>
                                                <td style="padding:4px 0;color:#92400e;font-size:12px;">Referencia</td>
                                                <td style="padding:4px 0;color:#1e293b;font-size:12px;font-weight:600;">{{ $tramite->codigo_seguimiento }}</td>
                                            </tr>
                                        </table>
                                    </td></tr>
                                </table>
                                <p style="margin:12px 0 0;color:#713f12;font-size:13px;line-height:1.6;">
                                    Una vez realizado el pago, suba su comprobante ingresando a nuestro sitio web en la sección <strong>"Subir Comprobante de Pago"</strong> con su código de seguimiento.
                                </p>
                            </td></tr>
                        </table>
                        @endif

                        <!-- 10 días hábiles note -->
                        <table width="100%" cellpadding="0" cellspacing="0" style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:12px;margin-top:20px;">
                            <tr><td style="padding:15px 20px;">
                                <p style="margin:0;color:#1e40af;font-size:13px;line-height:1.5;">
                                    ℹ️ El tiempo estimado de respuesta es de <strong>10 días hábiles</strong> a partir de la recepción de su solicitud.
                                </p>
                            </td></tr>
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
