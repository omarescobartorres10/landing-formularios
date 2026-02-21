<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Declaración - Alcaldía La Paz Este</title>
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

        .btn-outline {
            background: transparent;
            border: 2px solid #e5e7eb;
            color: var(--primary-dark);
            display: inline-block;
            text-decoration: none;
            text-align: center;
        }

        .btn-outline:hover {
            background: #f1f5f9;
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
            <h1>✏️ Editar Declaración</h1>
            <p>Código: {{ $declaracion->codigo_seguimiento }}</p>
        </div>

        <div class="card">
            <div class="alert alert-warning">
                <strong>⚠️ Importante:</strong> Revise cuidadosamente todos los datos antes de reenviar. Su declaración será revisada nuevamente por el equipo administrativo.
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

            <form method="POST" action="{{ route('seguimiento.actualizar', $declaracion->codigo_seguimiento) }}" enctype="multipart/form-data">
                @csrf

                {{-- DATOS PERSONALES --}}
                <div class="form-section">
                    <h2 class="form-section-title">Datos Personales</h2>

                    <div class="form-group">
                        <label for="nombre_contribuyente">Nombre del Contribuyente <span class="required">*</span></label>
                        <input type="text" id="nombre_contribuyente" name="nombre_contribuyente" class="form-control"
                            value="{{ old('nombre_contribuyente', $declaracion->nombre_contribuyente) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="direccion_establecimiento">Dirección del Establecimiento <span class="required">*</span></label>
                        <input type="text" id="direccion_establecimiento" name="direccion_establecimiento" class="form-control"
                            value="{{ old('direccion_establecimiento', $declaracion->direccion_establecimiento) }}" required>
                    </div>
                </div>

                {{-- DATOS EMPRESARIALES --}}
                <div class="form-section">
                    <h2 class="form-section-title">Datos Empresariales</h2>

                    <div class="form-group">
                        <label for="razon_social">Razón Social de la Empresa <span class="required">*</span></label>
                        <input type="text" id="razon_social" name="razon_social" class="form-control"
                            value="{{ old('razon_social', $declaracion->razon_social) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="nombre_comercial">Nombre Comercial de la Empresa</label>
                        <input type="text" id="nombre_comercial" name="nombre_comercial" class="form-control"
                            value="{{ old('nombre_comercial', $declaracion->nombre_comercial) }}">
                    </div>
                </div>

                {{-- IDENTIFICACIÓN TRIBUTARIA --}}
                <div class="form-section">
                    <h2 class="form-section-title">Identificación Tributaria</h2>

                    <div class="form-group">
                        <label for="nit_dui">NIT / DUI <span class="required">*</span></label>
                        <input type="text" id="nit_dui" name="nit_dui" class="form-control"
                            value="{{ old('nit_dui', $declaracion->nit_dui) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="nrc">NRC <small style="color:#64748b;">(opcional)</small></label>
                        <input type="text" id="nrc" name="nrc" class="form-control"
                            value="{{ old('nrc', $declaracion->nrc) }}">
                    </div>

                    <div class="form-group">
                        <label for="distrito_fiscal">Municipio</label>
                        <input type="text" id="distrito_fiscal" name="distrito_fiscal" class="form-control"
                            value="{{ old('distrito_fiscal', $declaracion->distrito_fiscal) }}">
                    </div>

                    <div class="form-group">
                        <label for="municipio_residencia_fiscal">Distrito <span class="required">*</span></label>
                        <select name="municipio_residencia_fiscal" id="municipio_residencia_fiscal" class="form-control" required>
                            <option value="">Seleccione un municipio</option>
                            @php
                                $municipios = ['Zacatecoluca', 'San Juan Nonualco', 'San Rafael Obrajuelo'];
                                $selected = old('municipio_residencia_fiscal', $declaracion->municipio_residencia_fiscal);
                            @endphp
                            @foreach($municipios as $municipio)
                                <option value="{{ $municipio }}" {{ $selected == $municipio ? 'selected' : '' }}>{{ $municipio }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- DECLARACIÓN --}}
                <div class="form-section">
                    <h2 class="form-section-title">Declaración</h2>

                    <div class="form-group">
                        <label for="anio">Año <span class="required">*</span></label>
                        <input type="number" id="anio" name="anio" class="form-control"
                            value="{{ old('anio', $declaracion->anio) }}" min="2000" max="{{ date('Y') + 1 }}" required>
                    </div>

                    <div class="form-group">
                        <label for="monto_activo">Monto del Activo <span class="required">*</span></label>
                        <input type="number" id="monto_activo" name="monto_activo" class="form-control"
                            value="{{ old('monto_activo', $declaracion->monto_activo) }}" step="0.01" min="0.01" required>
                    </div>

                    <div class="form-group">
                        <label for="correo">Correo Electrónico <span class="required">*</span></label>
                        <input type="email" id="correo" name="correo" class="form-control"
                            value="{{ old('correo', $declaracion->correo) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="archivo_pdf">Archivo PDF</label>
                        <input type="file" id="archivo_pdf" name="archivo_pdf" class="form-control" 
                            accept=".pdf" style="padding: 8px;">
                        <div class="form-hint">
                            Archivo actual: {{ basename($declaracion->archivo_pdf) }}<br>
                            Deje en blanco si no desea cambiar el archivo. Formato: PDF, máximo 5MB.
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    ✓ Guardar y Reenviar Declaración
                </button>
            </form>

            <div class="back-link">
                <a href="{{ route('seguimiento.detalle', $declaracion->codigo_seguimiento) }}">← Volver sin guardar cambios</a>
            </div>
        </div>
    </div>

</body>
</html>