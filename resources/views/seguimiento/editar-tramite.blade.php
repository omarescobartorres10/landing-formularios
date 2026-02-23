<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Trámite - {{ $tramite->codigo_seguimiento }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-dark: #02042a;
            --primary-navy: #191b53;
            --primary-blue: #195fd3;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-navy) 50%, var(--primary-dark) 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            color: white;
        }

        .header h1 {
            font-size: 2rem;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .header p { color: rgba(255, 255, 255, 0.8); }

        .card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
        }

        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .alert-warning {
            background: #fef3c7;
            color: #92400e;
            border: 2px solid #f59e0b;
        }

        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .form-section {
            margin-bottom: 30px;
            padding-bottom: 25px;
            border-bottom: 1px solid #e5e7eb;
        }

        .form-section:last-of-type { border-bottom: none; }

        .form-section-title {
            color: var(--primary-dark);
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .form-group { margin-bottom: 20px; }

        .form-group label {
            display: block;
            color: var(--primary-dark);
            font-weight: 500;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .required { color: #dc2626; }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-family: inherit;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(25, 95, 211, 0.1);
        }

        .btn {
            padding: 14px 28px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            font-family: inherit;
            font-size: 1rem;
            width: 100%;
        }

        .btn-primary {
            background: var(--primary-blue);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-navy);
            transform: translateY(-2px);
        }

        .form-hint {
            font-size: 0.85rem;
            color: #64748b;
            margin-top: 5px;
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            color: white;
            text-decoration: none;
        }

        .back-link a:hover { text-decoration: underline; }
        
        .current-file {
            display: inline-block;
            background: #e0f2fe;
            color: #0369a1;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            margin-top: 5px;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <h1>✏️ Editar Trámite</h1>
            <p>{{ $tramite->nombre_tipo }}</p>
            <p style="font-size: 0.9em; opacity: 0.8;">Código: {{ $tramite->codigo_seguimiento }}</p>
        </div>

        <div class="card">
            <div class="alert alert-warning">
                <strong>⚠️ Importante:</strong> Revise cuidadosamente todos los datos antes de reenviar. Su trámite será revisado nuevamente por el equipo administrativo.
            </div>

            @if($errors->any())
                <div class="alert alert-error">
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        @foreach($errors->all() as $error)
                            <li>✕ {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('seguimiento.actualizar', $tramite->codigo_seguimiento) }}" enctype="multipart/form-data">
                @csrf
                
                <!-- Datos del Solicitante (Común) -->
                <div class="form-section">
                    <h2 class="form-section-title">Datos del Solicitante</h2>
                    <div class="form-group">
                        <label>Nombre del Solicitante / Propietario <span class="required">*</span></label>
                        <input type="text" name="nombre_solicitante" class="form-control" value="{{ old('nombre_solicitante', $tramite->nombre_solicitante) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Correo Electrónico <span class="required">*</span></label>
                        <input type="email" name="correo" class="form-control" value="{{ old('correo', $tramite->correo) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Distrito <span class="required">*</span></label>
                        <select name="distrito" class="form-control" required>
                            @foreach(['San Rafael Obrajuelo', 'San Juan Nonualco', 'Zacatecoluca'] as $d)
                                <option value="{{ $d }}" {{ old('distrito', $tramite->distrito) == $d ? 'selected' : '' }}>{{ $d }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Campos Catastro -->
                @if(in_array($tramite->tipo, ['acta_catastral', 'constancia_no_jurisdiccion']))
                    <div class="form-section">
                        <h2 class="form-section-title">Datos Catastrales</h2>
                        <div class="form-group">
                            <label>NIT / DUI <span class="required">*</span></label>
                            <input type="text" name="nit_dui" class="form-control" value="{{ old('nit_dui', $tramite->nit_dui) }}" required>
                        </div>
                        <div class="form-group">
                            <label>Dirección del Inmueble <span class="required">*</span></label>
                            <input type="text" name="direccion" class="form-control" value="{{ old('direccion', $tramite->direccion) }}" required>
                        </div>
                        <div class="form-group">
                            <label>Matrícula del Inmueble <span class="required">*</span></label>
                            <input type="text" name="matricula_inmueble" class="form-control" value="{{ old('matricula_inmueble', $tramite->matricula_inmueble) }}" required>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h2 class="form-section-title">Actualizar Documentos</h2>
                        <div class="form-group">
                            <label>Copia de DUI (PDF)</label>
                            <input type="file" name="archivo_dui" class="form-control" accept=".pdf">
                            @if($tramite->archivo_dui) <div class="current-file">Archivo actual: Cargado</div> @endif
                        </div>
                        <div class="form-group">
                            <label>Copia de Escritura (PDF)</label>
                            <input type="file" name="archivo_escritura" class="form-control" accept=".pdf">
                            @if($tramite->archivo_escritura) <div class="current-file">Archivo actual: Cargado</div> @endif
                        </div>
                        @if($tramite->tipo == 'constancia_no_jurisdiccion')
                            <div class="form-group">
                                <label>Solvencia Municipal (PDF)</label>
                                <input type="file" name="archivo_solvencia_municipal" class="form-control" accept=".pdf">
                                @if($tramite->archivo_solvencia_municipal) <div class="current-file">Archivo actual: Cargado</div> @endif
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Campos Licencias/Permisos -->
                @if(in_array($tramite->tipo, ['licencia_funcionamiento', 'licencia_bebidas', 'licencia_tragamonedas', 'permiso_vallas', 'permiso_postes']))
                    <div class="form-section">
                        <h2 class="form-section-title">Datos Empresariales</h2>
                        <div class="form-group">
                            <label>Razón Social <span class="required">*</span></label>
                            <input type="text" name="razon_social" class="form-control" value="{{ old('razon_social', $tramite->razon_social) }}">
                        </div>
                        <div class="form-group">
                            <label>Nombre Comercial</label>
                            <input type="text" name="nombre_comercial" class="form-control" value="{{ old('nombre_comercial', $tramite->nombre_comercial) }}">
                        </div>
                        <div class="form-group">
                            <label>NIT / DUI <span class="required">*</span></label>
                            <input type="text" name="nit_dui" class="form-control" value="{{ old('nit_dui', $tramite->nit_dui) }}">
                        </div>
                        <div class="form-group">
                            <label>NRC</label>
                            <input type="text" name="nrc" class="form-control" value="{{ old('nrc', $tramite->nrc) }}"
                                inputmode="numeric" pattern="[0-9]*" maxlength="15"
                                oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                        </div>
                        <div class="form-group">
                            <label>Dirección del Establecimiento <span class="required">*</span></label>
                            <input type="text" name="direccion" class="form-control" value="{{ old('direccion', $tramite->direccion) }}">
                        </div>
                        
                        @if($tramite->tipo == 'licencia_funcionamiento')
                            <div class="form-group">
                                <label>Actividad Económica <span class="required">*</span></label>
                                <input type="text" name="actividad_economica" class="form-control" value="{{ old('actividad_economica', $tramite->actividad_economica) }}">
                            </div>
                        @endif
                    </div>

                    <!-- Campos Vallas -->
                    @if($tramite->tipo == 'permiso_vallas')
                        <div class="form-section">
                            <h2 class="form-section-title">Datos de la Valla</h2>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <div class="form-group">
                                    <label>Alto (m) <span class="required">*</span></label>
                                    <input type="number" name="alto" class="form-control" step="0.01" value="{{ old('alto', $tramite->alto) }}">
                                </div>
                                <div class="form-group">
                                    <label>Ancho (m) <span class="required">*</span></label>
                                    <input type="number" name="ancho" class="form-control" step="0.01" value="{{ old('ancho', $tramite->ancho) }}">
                                </div>
                                <div class="form-group">
                                    <label>Metros Cuadrados <span class="required">*</span></label>
                                    <input type="number" name="metros_cuadrados" class="form-control" step="0.01" value="{{ old('metros_cuadrados', $tramite->metros_cuadrados) }}">
                                </div>
                                <div class="form-group">
                                    <label>Cantidad de Caras <span class="required">*</span></label>
                                    <input type="number" name="cantidad_caras" class="form-control" value="{{ old('cantidad_caras', $tramite->cantidad_caras) }}">
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Campos Postes -->
                    @if($tramite->tipo == 'permiso_postes')
                         <div class="form-section">
                            <h2 class="form-section-title">Datos de Instalación</h2>
                            <div class="form-group">
                                <label>Cantidad de Postes</label>
                                <input type="number" name="cantidad_postes" class="form-control" value="{{ old('cantidad_postes', $tramite->cantidad_postes) }}">
                            </div>
                            <div class="form-group">
                                <label>Metros Lineales de Cable</label>
                                <input type="number" name="metros_lineales_cable" class="form-control" step="0.01" value="{{ old('metros_lineales_cable', $tramite->metros_lineales_cable) }}">
                            </div>
                        </div>
                    @endif

                    <!-- Documentos Licencias/Permisos -->
                    <div class="form-section">
                        <h2 class="form-section-title">Actualizar Documentos</h2>
                        
                        @if($tramite->tipo == 'licencia_funcionamiento')
                            <div class="form-group">
                                <label>Copia de DUI / NIT (PDF)</label>
                                <input type="file" name="archivo_dui" class="form-control" accept=".pdf">
                                @if($tramite->archivo_dui) <div class="current-file">Archivo actual: Cargado</div> @endif
                            </div>
                            <div class="form-group">
                                <label>NRC (PDF)</label>
                                <input type="file" name="archivo_nrc" class="form-control" accept=".pdf">
                                @if($tramite->archivo_nrc) <div class="current-file">Archivo actual: Cargado</div> @endif
                            </div>
                        @endif

                        @if(in_array($tramite->tipo, ['licencia_bebidas', 'licencia_tragamonedas']))
                            <div class="form-group">
                                <label>Solvencia Policial (PDF)</label>
                                <input type="file" name="archivo_solvencia_policial" class="form-control" accept=".pdf">
                                @if($tramite->archivo_solvencia_policial) <div class="current-file">Archivo actual: Cargado</div> @endif
                            </div>
                            <div class="form-group">
                                <label>Antecedentes Penales (PDF)</label>
                                <input type="file" name="archivo_antecedentes_penales" class="form-control" accept=".pdf">
                                @if($tramite->archivo_antecedentes_penales) <div class="current-file">Archivo actual: Cargado</div> @endif
                            </div>
                             <div class="form-group">
                                <label>Solicitud al Consejo (PDF)</label>
                                <input type="file" name="archivo_solicitud_consejo" class="form-control" accept=".pdf">
                                @if($tramite->archivo_solicitud_consejo) <div class="current-file">Archivo actual: Cargado</div> @endif
                            </div>
                            <div class="form-group">
                                <label>Solvencia Municipal (PDF)</label>
                                <input type="file" name="archivo_solvencia_municipal" class="form-control" accept=".pdf">
                                @if($tramite->archivo_solvencia_municipal) <div class="current-file">Archivo actual: Cargado</div> @endif
                            </div>
                        @endif

                        @if($tramite->tipo == 'permiso_vallas')
                            <div class="form-group">
                                <label>Fotomontaje (PDF)</label>
                                <input type="file" name="archivo_fotomontaje" class="form-control" accept=".pdf">
                                @if($tramite->archivo_fotomontaje) <div class="current-file">Archivo actual: Cargado</div> @endif
                            </div>
                        @endif

                        @if($tramite->tipo == 'permiso_postes')
                             <div class="form-group">
                                <label>Plano de Instalación (PDF)</label>
                                <input type="file" name="archivo_plano" class="form-control" accept=".pdf">
                                @if($tramite->archivo_plano) <div class="current-file">Archivo actual: Cargado</div> @endif
                            </div>
                        @endif
                    </div>
                @endif

                <button type="submit" class="btn btn-primary">
                    ✓ Guardar y Reenviar Trámite
                </button>
            </form>

            <div class="back-link">
                <a href="{{ route('seguimiento.detalle', $tramite->codigo_seguimiento) }}">← Volver sin guardar cambios</a>
            </div>
        </div>
    </div>
</body>
</html>
