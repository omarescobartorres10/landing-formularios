<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trámite Recibido</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f0f2f5;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 30px auto; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
        <!-- Header -->
        <tr>
            <td style="background: linear-gradient(135deg, #02042a 0%, #191b53 50%, #195fd3 100%); padding: 35px 30px; text-align: center;">
                <h1 style="color: #ffffff; font-size: 22px; margin: 0; font-weight: 600;">
                    Alcaldía La Paz Este
                </h1>
                <p style="color: rgba(255,255,255,0.85); font-size: 14px; margin: 8px 0 0 0;">
                    Trámite Municipal Recibido
                </p>
            </td>
        </tr>

        <!-- Body -->
        <tr>
            <td style="padding: 35px 30px;">
                <h2 style="color: #02042a; font-size: 18px; margin: 0 0 15px 0;">
                    ¡Su trámite ha sido recibido!
                </h2>
                
                <p style="color: #4a5568; font-size: 14px; line-height: 1.6; margin: 0 0 20px 0;">
                    Hemos recibido su solicitud de <strong>{{ \App\Models\Tramite::TIPOS[$tramite->tipo] ?? $tramite->tipo }}</strong>. 
                    A continuación encontrará los detalles de su trámite:
                </p>

                <!-- Código de Seguimiento -->
                <table width="100%" cellpadding="0" cellspacing="0" style="background: linear-gradient(135deg, #195fd3, #191b53); border-radius: 10px; margin: 0 0 25px 0;">
                    <tr>
                        <td style="padding: 20px; text-align: center;">
                            <p style="color: rgba(255,255,255,0.8); font-size: 12px; margin: 0 0 5px 0; text-transform: uppercase; letter-spacing: 1px;">
                                Código de Seguimiento
                            </p>
                            <p style="color: #ffffff; font-size: 24px; font-weight: 700; margin: 0; letter-spacing: 2px;">
                                {{ $tramite->codigo_seguimiento }}
                            </p>
                        </td>
                    </tr>
                </table>

                <!-- Detalles -->
                <table width="100%" cellpadding="0" cellspacing="0" style="background: #f8fafc; border-radius: 10px; margin: 0 0 25px 0;">
                    <tr>
                        <td style="padding: 20px;">
                            <h3 style="color: #02042a; font-size: 14px; margin: 0 0 15px 0; text-transform: uppercase; letter-spacing: 0.5px;">
                                Detalles del Trámite
                            </h3>
                            
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="padding: 8px 0; color: #718096; font-size: 13px; width: 40%; vertical-align: top;">Tipo:</td>
                                    <td style="padding: 8px 0; color: #2d3748; font-size: 13px; font-weight: 500;">{{ \App\Models\Tramite::TIPOS[$tramite->tipo] ?? $tramite->tipo }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0; color: #718096; font-size: 13px; vertical-align: top;">Solicitante:</td>
                                    <td style="padding: 8px 0; color: #2d3748; font-size: 13px; font-weight: 500;">{{ $tramite->nombre_solicitante }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0; color: #718096; font-size: 13px; vertical-align: top;">Distrito:</td>
                                    <td style="padding: 8px 0; color: #2d3748; font-size: 13px; font-weight: 500;">{{ $tramite->distrito }}</td>
                                </tr>
                                @if($tramite->direccion)
                                <tr>
                                    <td style="padding: 8px 0; color: #718096; font-size: 13px; vertical-align: top;">Dirección:</td>
                                    <td style="padding: 8px 0; color: #2d3748; font-size: 13px; font-weight: 500;">{{ $tramite->direccion }}</td>
                                </tr>
                                @endif
                                @if($tramite->nit_dui)
                                <tr>
                                    <td style="padding: 8px 0; color: #718096; font-size: 13px; vertical-align: top;">NIT/DUI:</td>
                                    <td style="padding: 8px 0; color: #2d3748; font-size: 13px; font-weight: 500;">{{ $tramite->nit_dui }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td style="padding: 8px 0; color: #718096; font-size: 13px; vertical-align: top;">Estado:</td>
                                    <td style="padding: 8px 0; color: #2d3748; font-size: 13px; font-weight: 500;">
                                        <span style="background: #fef3c7; color: #92400e; padding: 3px 10px; border-radius: 12px; font-size: 12px;">
                                            Pendiente
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0; color: #718096; font-size: 13px; vertical-align: top;">Fecha:</td>
                                    <td style="padding: 8px 0; color: #2d3748; font-size: 13px; font-weight: 500;">{{ $tramite->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <p style="color: #718096; font-size: 13px; line-height: 1.6; margin: 0;">
                    <strong>Nota:</strong> Guarde su código de seguimiento para consultar el estado de su trámite. 
                    Se le notificará por correo electrónico cuando su trámite sea procesado.
                </p>
            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td style="background: #f8fafc; padding: 20px 30px; text-align: center; border-top: 1px solid #e2e8f0;">
                <p style="color: #a0aec0; font-size: 12px; margin: 0;">
                    © {{ date('Y') }} Alcaldía La Paz Este - Todos los derechos reservados
                </p>
                <p style="color: #a0aec0; font-size: 11px; margin: 5px 0 0 0;">
                    Este es un correo automático. No responda a este mensaje.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
