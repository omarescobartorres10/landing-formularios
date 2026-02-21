<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body
    style="margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f1f5f9;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <!-- Header -->
        <div
            style="background: linear-gradient(135deg, #02042a 0%, #191b53 100%); padding: 30px; text-align: center; border-radius: 16px 16px 0 0;">
            <h1 style="color: #ffffff; margin: 0; font-size: 24px;">Alcaldía La Paz Este</h1>
            <p style="color: rgba(255, 255, 255, 0.8); margin: 10px 0 0 0; font-size: 14px;">Sistema de Declaraciones
            </p>
        </div>

        <!-- Content -->
        <div
            style="background: #ffffff; padding: 40px 30px; border-radius: 0 0 16px 16px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);">
            <h2 style="color: #02042a; margin: 0 0 20px 0; text-align: center; font-size: 22px;">
                Actualización de Estado
            </h2>

            <p style="color: #64748b; line-height: 1.6; margin-bottom: 25px; text-align: center;">
                Estimado(a) <strong style="color: #02042a;">{{ $declaracion->nombre_contribuyente }}</strong>,<br>
                le informamos que el estado de su declaración ha sido actualizado.
            </p>

            <!-- Status Badge -->
            <div style="text-align: center; margin-bottom: 25px;">
                @if($declaracion->estado === 'aprobado')
                    <span
                        style="background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%); color: #166534; padding: 12px 30px; border-radius: 30px; font-size: 18px; font-weight: 700; display: inline-block;">
                        ✓ APROBADO
                    </span>
                @elseif($declaracion->estado === 'observado')
                    <span
                        style="background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); color: #1e40af; padding: 12px 30px; border-radius: 30px; font-size: 18px; font-weight: 700; display: inline-block;">
                        ! OBSERVADO
                    </span>
                @elseif($declaracion->estado === 'rechazado')
                    <span
                        style="background: linear-gradient(135deg, #fef2f2 0%, #fecaca 100%); color: #991b1b; padding: 12px 30px; border-radius: 30px; font-size: 18px; font-weight: 700; display: inline-block;">
                        ✕ RECHAZADO
                    </span>
                @else
                    <span
                        style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); color: #92400e; padding: 12px 30px; border-radius: 30px; font-size: 18px; font-weight: 700; display: inline-block; text-transform: uppercase;">
                        ⏳ {{ str_replace('_', ' ', $declaracion->estado) }}
                    </span>
                @endif
            </div>

            <!-- Details Card -->
            <div style="background: #f8fafc; border-radius: 12px; padding: 25px; margin-bottom: 25px;">
                <h3
                    style="color: #02042a; margin: 0 0 15px 0; font-size: 16px; border-bottom: 2px solid #e5e7eb; padding-bottom: 10px;">
                    📋 Detalles de la Declaración
                </h3>
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 8px 0; color: #64748b; font-size: 14px;">Número de Referencia:</td>
                        <td style="padding: 8px 0; color: #02042a; font-weight: 600; text-align: right;">
                            #{{ $declaracion->id }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; color: #64748b; font-size: 14px;">NIT/DUI:</td>
                        <td style="padding: 8px 0; color: #02042a; font-weight: 600; text-align: right;">
                            {{ $declaracion->nit_dui }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; color: #64748b; font-size: 14px;">Año Fiscal:</td>
                        <td style="padding: 8px 0; color: #02042a; font-weight: 600; text-align: right;">
                            {{ $declaracion->anio }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; color: #64748b; font-size: 14px;">Monto Declarado:</td>
                        <td
                            style="padding: 8px 0; color: #195fd3; font-weight: 700; text-align: right; font-size: 16px;">
                            ${{ number_format($declaracion->monto_activo, 2) }}</td>
                    </tr>
                </table>
            </div>

            @if($declaracion->observaciones)
                <!-- Observations -->
                <div
                    style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); border-radius: 12px; padding: 20px; margin-bottom: 25px; border-left: 4px solid #f59e0b;">
                    <h4 style="color: #92400e; margin: 0 0 10px 0; font-size: 14px;">
                        💬 Observaciones:
                    </h4>
                    <p style="color: #78350f; margin: 0; font-size: 14px; line-height: 1.6;">
                        {{ $declaracion->observaciones }}
                    </p>
                </div>
            @endif

            @if($declaracion->estado === 'aprobado')
                <div
                    style="background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%); border-radius: 12px; padding: 20px; margin-bottom: 25px; border-left: 4px solid #10b981;">
                    <p style="color: #166534; margin: 0; font-size: 14px; line-height: 1.6;">
                        <strong>🎉 ¡Felicidades!</strong><br>
                        Su declaración ha sido aprobada exitosamente. Gracias por cumplir con sus obligaciones tributarias.
                    </p>
                </div>

                <!-- Payment Info -->
                <div style="background: linear-gradient(135deg, #fefce8 0%, #fef3c7 100%); border-radius: 12px; padding: 20px; margin-bottom: 25px; border-left: 4px solid #f59e0b;">
                    <h4 style="color: #854d0e; margin: 0 0 12px 0; font-size: 15px; font-weight: 700;">💳 Información de Pago</h4>
                    <p style="color: #713f12; margin: 0 0 10px 0; font-size: 13px; line-height: 1.6;">
                        <strong>Si desea pagar en efectivo puede pagar en la Alcaldía.</strong><br>
                        Los siguientes métodos de pago son: transferencia, depósito y cheque.
                    </p>
                    <div style="background: white; border-radius: 8px; padding: 15px; border: 1px solid #fef08a; margin-bottom: 12px;">
                        <table style="width: 100%; border-collapse: collapse;">
                            {{-- <tr>
                                <td style="padding: 4px 0; color: #92400e; font-size: 12px;">Banco</td>
                                <td style="padding: 4px 0; color: #1e293b; font-size: 12px; font-weight: 600; text-align: right;">Solicitar a Tesorería</td>
                            </tr> --}}
                            <tr>
                                <td style="padding: 4px 0; color: #92400e; font-size: 12px;">Correo a consultar</td>
                                <td style="padding: 4px 0; color: #1e293b; font-size: 12px; font-weight: 600; text-align: right;">Escribir a este correo: tributaria@lapazeste.gob.sv</td>
                            </tr>
                            {{-- <tr>
                                <td style="padding: 4px 0; color: #92400e; font-size: 12px;">Referencia</td>
                                <td style="padding: 4px 0; color: #1e293b; font-size: 12px; font-weight: 600; text-align: right;">{{ $declaracion->codigo_seguimiento }}</td>
                            </tr> --}}
                        </table>
                    </div>
                    <p style="color: #713f12; margin: 12px 0 0 0; font-size: 13px; line-height: 1.6;">
                        Una vez realizado el pago, suba su comprobante ingresando a nuestro sitio web en la sección <strong>"Subir Comprobante de Pago"</strong> con su código de seguimiento.
                    </p>
                </div>
            @elseif($declaracion->estado === 'observado')
                <div
                    style="background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); border-radius: 12px; padding: 20px; margin-bottom: 25px; border-left: 4px solid #3b82f6;">
                    <p style="color: #1e40af; margin: 0; font-size: 14px; line-height: 1.6;">
                        <strong>📌 Acción requerida:</strong><br>
                        Su declaración ha sido observada. Por favor, revise las observaciones y realice las correcciones necesarias.
                    </p>
                </div>

                <!-- Sección de código de seguimiento para observados -->
                <div style="background: #f8fafc; border-radius: 12px; padding: 25px; margin-bottom: 25px; border: 2px solid #e5e7eb;">
                    <h3 style="color: #02042a; margin: 0 0 15px 0; font-size: 16px; text-align: center;">
                        🔍 Su Código de Seguimiento
                    </h3>
                    <p style="font-size: 32px; font-weight: 700; color: #195fd3; text-align: center; margin: 15px 0; letter-spacing: 2px;">
                        {{ $declaracion->codigo_seguimiento }}
                    </p>
                    <p style="color: #64748b; font-size: 14px; text-align: center; margin: 10px 0 15px 0; line-height: 1.6;">
                        Guarde este código. Lo necesitará junto con su NIT/DUI para editar su declaración.
                    </p>
                    <div style="text-align: center;">
                        <a href="{{ route('seguimiento.editar', $declaracion->codigo_seguimiento) }}"
                           style="background: linear-gradient(135deg, #195fd3 0%, #02042a 100%); color: white; padding: 14px 28px; border-radius: 10px; text-decoration: none; display: inline-block; font-weight: 600; box-shadow: 0 4px 10px rgba(25, 95, 211, 0.3);">
                            Editar Declaración →
                        </a>
                    </div>
                </div>
            @elseif($declaracion->estado === 'rechazado')
                <div
                    style="background: linear-gradient(135deg, #fef2f2 0%, #fecaca 100%); border-radius: 12px; padding: 20px; margin-bottom: 25px; border-left: 4px solid #ef4444;">
                    <p style="color: #991b1b; margin: 0; font-size: 14px; line-height: 1.6;">
                        <strong>⚠️ Importante:</strong><br>
                        Su declaración ha sido denegada. El proceso de esta declaración ha finalizado.
                    </p>
                </div>
            @endif

            <p style="color: #9ca3af; font-size: 13px; text-align: center; margin: 0;">
                Este es un correo automático, por favor no responda a este mensaje.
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