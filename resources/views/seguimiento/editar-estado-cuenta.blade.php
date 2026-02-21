<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Solicitud - Estado de Cuenta</title>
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
            max-width: 650px;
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

        .header p {
            color: rgba(255, 255, 255, 0.8);
        }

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

        .form-section:last-of-type {
            border-bottom: none;
        }

        .form-section-title {
            color: var(--primary-dark);
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: var(--primary-dark);
            font-weight: 500;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .required {
            color: #dc2626;
        }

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
        }

        .btn-primary {
            background: var(--primary-blue);
            color: white;
            width: 100%;
        }

        .btn-primary:hover {
            background: var(--primary-navy);
            transform: translateY(-2px);
        }

        .toggle-container {
            display: flex;
            background: #f1f5f9;
            padding: 5px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .toggle-btn {
            flex: 1;
            padding: 12px;
            text-align: center;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            color: #64748b;
            transition: all 0.3s;
        }

        .toggle-btn.active {
            background: white;
            color: var(--primary-blue);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            font-weight: 600;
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

        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <h1>✏️ Editar Solicitud</h1>
            <p>Código: {{ $estadoCuenta->codigo_seguimiento }}</p>
        </div>

        <div class="card">
            <div class="alert alert-warning">
                <strong>⚠️ Importante:</strong> Revise cuidadosamente todos los datos antes de reenviar. Su solicitud será revisada nuevamente por el equipo administrativo.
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

            <form method="POST" action="{{ route('seguimiento.actualizar', $estadoCuenta->codigo_seguimiento) }}" enctype="multipart/form-data">
                @csrf
                
                <div class="form-section">
                    <h2 class="form-section-title">Tipo de Solicitante</h2>
                    <div class="toggle-container">
                        <div class="toggle-btn {{ $estadoCuenta->tipo_consulta == 'empresa' ? 'active' : '' }}" onclick="selectType('empresa')">🏢 Empresa</div>
                        <div class="toggle-btn {{ $estadoCuenta->tipo_consulta == 'inmueble' ? 'active' : '' }}" onclick="selectType('inmueble')">🏠 Inmueble</div>
                    </div>
                    <!-- Hidden input to store type -->
                    <input type="hidden" name="tipo_consulta" id="tipo_consulta" value="{{ old('tipo_consulta', $estadoCuenta->tipo_consulta) }}">
                </div>

                <!-- Formulario Empresa -->
                <div id="form-empresa" style="display: {{ $estadoCuenta->tipo_consulta == 'empresa' ? 'block' : 'none' }};">
                    <div class="form-section">
                        <h2 class="form-section-title">Datos de la Empresa</h2>
                        <div class="form-group">
                            <label>Nombre del Contribuyente <span class="required">*</span></label>
                            <input type="text" name="nombre_contribuyente" class="form-control" value="{{ old('nombre_contribuyente', $estadoCuenta->nombre_contribuyente) }}">
                        </div>
                        <div class="form-group">
                            <label>NIT / DUI <span class="required">*</span></label>
                            <input type="text" name="nit_dui" class="form-control" value="{{ old('nit_dui', $estadoCuenta->nit_dui) }}">
                        </div>
                        <div class="form-group">
                            <label>Denominación Comercial</label>
                            <input type="text" name="denominacion_comercial" class="form-control" value="{{ old('denominacion_comercial', $estadoCuenta->denominacion_comercial) }}">
                        </div>
                        <div class="form-group">
                            <label>Actividad Económica</label>
                            <input type="text" name="actividad_economica" class="form-control" value="{{ old('actividad_economica', $estadoCuenta->actividad_economica) }}">
                        </div>
                    </div>

                    <div class="form-section">
                        <h2 class="form-section-title">Documentos (Empresa)</h2>
                        <div class="form-group">
                            <label>NIT de la Empresa (PDF/IMG)</label>
                            <input type="file" name="archivo_nit" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                            @if($estadoCuenta->archivo_nit) <div class="form-hint">Actual: Adjunto</div> @endif
                        </div>
                        <div class="form-group">
                            <label>Escritura de Constitución (PDF)</label>
                            <input type="file" name="archivo_escritura" class="form-control" accept=".pdf">
                             @if($estadoCuenta->archivo_escritura) <div class="form-hint">Actual: Adjunto</div> @endif
                        </div>
                        <div class="form-group">
                            <label>Credencial de Representante (PDF)</label>
                            <input type="file" name="archivo_representante" class="form-control" accept=".pdf">
                             @if($estadoCuenta->archivo_representante) <div class="form-hint">Actual: Adjunto</div> @endif
                        </div>
                    </div>
                </div>

                <!-- Formulario Inmueble -->
                <div id="form-inmueble" style="display: {{ $estadoCuenta->tipo_consulta == 'inmueble' ? 'block' : 'none' }};">
                     <div class="form-section">
                        <h2 class="form-section-title">Datos del Inmueble</h2>
                        <div class="form-group">
                            <label>Nombre del Propietario <span class="required">*</span></label>
                            <input type="text" name="nombre_propietario" class="form-control" value="{{ old('nombre_propietario', $estadoCuenta->nombre_propietario) }}">
                        </div>
                         <div class="form-group">
                            <label>DUI / NIT <span class="required">*</span></label>
                            <input type="text" name="dui_nit_inmueble" class="form-control" value="{{ old('dui_nit_inmueble', $estadoCuenta->dui_nit_inmueble) }}">
                        </div>
                        <div class="form-group">
                            <label>Dirección del Inmueble <span class="required">*</span></label>
                            <input type="text" name="direccion_inmueble" class="form-control" value="{{ old('direccion_inmueble', $estadoCuenta->direccion_inmueble) }}">
                        </div>
                         <div class="form-group">
                            <label>Número de Matrícula <span class="required">*</span></label>
                            <input type="text" name="num_matricula" class="form-control" value="{{ old('num_matricula', $estadoCuenta->num_matricula) }}">
                        </div>
                    </div>
                     <div class="form-section">
                        <h2 class="form-section-title">Documentos (Inmueble)</h2>
                         <div class="form-group">
                            <label>DUI del Propietario (PDF/IMG)</label>
                            <input type="file" name="archivo_dui" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                             @if($estadoCuenta->archivo_dui) <div class="form-hint">Actual: Adjunto</div> @endif
                        </div>
                         <div class="form-group">
                            <label>NIT del Propietario (PDF/IMG, opcional)</label>
                            <input type="file" name="archivo_nit_inmueble" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                             @if($estadoCuenta->archivo_nit) <div class="form-hint">Actual: Adjunto</div> @endif
                        </div>
                    </div>
                </div>

                <!-- Datos de Contacto (Comunes) -->
                <div class="form-section">
                    <h2 class="form-section-title">Contacto</h2>
                    <div class="form-group">
                        <label>Correo Electrónico <span class="required">*</span></label>
                        <input type="email" name="correo" class="form-control" value="{{ old('correo', $estadoCuenta->correo) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Teléfono <span class="required">*</span></label>
                        <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $estadoCuenta->telefono) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Distrito <span class="required">*</span></label>
                        <select name="distrito" class="form-control" required>
                             @php
                                $municipios = ['Zacatecoluca', 'San Juan Nonualco', 'San Rafael Obrajuelo'];
                            @endphp
                            @foreach($municipios as $m)
                                <option value="{{ $m }}" {{ old('distrito', $estadoCuenta->distrito) == $m ? 'selected' : '' }}>{{ $m }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    ✓ Guardar y Reenviar Solicitud
                </button>
            </form>

            <div class="back-link">
                <a href="{{ route('seguimiento.detalle', $estadoCuenta->codigo_seguimiento) }}">← Volver sin guardar cambios</a>
            </div>
        </div>
    </div>

    <script>
        function selectType(type) {
            document.querySelectorAll('.toggle-btn').forEach(btn => btn.classList.remove('active'));
            if (type === 'empresa') {
                document.querySelector('.toggle-btn:first-child').classList.add('active');
                document.getElementById('form-empresa').style.display = 'block';
                document.getElementById('form-inmueble').style.display = 'none';
            } else {
                document.querySelector('.toggle-btn:last-child').classList.add('active');
                 document.getElementById('form-empresa').style.display = 'none';
                document.getElementById('form-inmueble').style.display = 'block';
            }
            document.getElementById('tipo_consulta').value = type;
        }
    </script>
</body>
</html>
