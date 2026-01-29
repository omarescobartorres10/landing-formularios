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
            <div style="text-align: center; margin-bottom: 20px;">
                <h2
                    style="color: #02042a; margin: 0; text-align: center; font-size: 24px; border-bottom: 2px solid #10b981; display: inline-block; padding-bottom: 10px;">
                    ¡Declaración Recibida!
                </h2>
            </div>

            <p style="color: #64748b; line-height: 1.6; margin-bottom: 25px; text-align: center;">
                Estimado(a) <strong style="color: #02042a;">{{ $declaracion->nombre_contribuyente }}</strong>,<br>
                hemos recibido su declaración de activos correctamente.
            </p>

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
                    <tr>
                        <td style="padding: 8px 0; color: #64748b; font-size: 14px;">Estado:</td>
                        <td style="padding: 8px 0; text-align: right;">
                            <span
                                style="background: #fef3c7; color: #92400e; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 500;">
                                {{ $declaracion->estado }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; color: #64748b; font-size: 14px;">Fecha de Recepción:</td>
                        <td style="padding: 8px 0; color: #02042a; font-weight: 600; text-align: right;">
                            {{ $declaracion->created_at->format('d/m/Y H:i') }}
                        </td>
                    </tr>
                </table>
            </div>

            {{-- Código de Seguimiento --}}
            <div style="background: linear-gradient(135deg, #02042a 0%, #191b53 100%); border-radius: 12px; padding: 25px; margin-bottom: 25px; text-align: center;">
                <p style="color: rgba(255, 255, 255, 0.9); margin: 0 0 10px 0; font-size: 14px; font-weight: 500;">
                    🔍 Su Código de Seguimiento
                </p>
                <div style="background: rgba(255, 255, 255, 0.15); border-radius: 8px; padding: 15px; margin: 15px 0;">
                    <p style="color: #ffffff; font-size: 28px; font-weight: 700; margin: 0; letter-spacing: 2px; font-family: 'Courier New', monospace;">
                        {{ $declaracion->codigo_seguimiento }}
                    </p>
                </div>
                <p style="color: rgba(255, 255, 255, 0.8); margin: 15px 0 0 0; font-size: 13px; line-height: 1.5;">
                    <strong>Guarde este código.</strong> Lo necesitará junto con su NIT/DUI para consultar el estado de su declaración en cualquier momento.
                </p>
                <a href="{{ url('/seguimiento') }}" 
                   style="display: inline-block; background: #ffffff; color: #02042a; padding: 12px 30px; border-radius: 8px; text-decoration: none; font-weight: 600; margin-top: 15px; font-size: 14px;">
                    Consultar Estado Ahora →
                </a>
            </div>

            <div
                style="background: linear-gradient(135deg, #dbeafe 0%, #e0e7ff 100%); border-radius: 12px; padding: 20px; margin-bottom: 25px; border-left: 4px solid #195fd3;">
                <p style="color: #1e40af; margin: 0; font-size: 14px; line-height: 1.6;">
                    <strong>📌 Próximos pasos:</strong><br>
                    Su declaración será revisada por nuestro equipo. Le notificaremos por este medio cuando haya una
                    actualización en el estado de su trámite.
                </p>
            </div>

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