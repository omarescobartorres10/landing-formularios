<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Declaración de Impuestos Municipales - Alcaldía La Paz Este</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-dark: #02042a;
            --primary-navy: #191b53;
            --primary-blue: #195fd3;
            --primary-gray: #2c3e50;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-navy) 50%, var(--primary-dark) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 900px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .logo {
            width: 180px;
            height: auto;
            margin-bottom: 15px;
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.3));
        }

        .header h1 {
            color: #ffffff;
            font-size: 2rem;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            margin-bottom: 5px;
        }

        .btn-seguimiento {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            color: white;
            padding: 14px 24px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            margin-top: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-seguimiento:hover {
            background: rgba(255, 255, 255, 0.25);
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }

        .success-card {
            background: white;
            border-radius: 20px;
            padding: 60px 40px;
            text-align: center;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                transform: translateY(20px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .success-title {
            color: var(--primary-dark);
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .success-message {
            color: #64748b;
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
        }

        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .alert-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }

        .alert-success::before {
            content: "✓";
            font-size: 1.2rem;
            font-weight: bold;
        }

        .alert-error {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }

        .alert-error ul {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .alert-error li {
            padding: 3px 0;
        }

        .form-section {
            margin-bottom: 30px;
            padding-bottom: 25px;
            border-bottom: 1px solid #e5e7eb;
        }

        .form-section:last-of-type {
            border-bottom: none;
            margin-bottom: 25px;
        }

        .form-section-header {
            margin-bottom: 20px;
        }

        .form-section-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--primary-dark);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        .form-group label {
            display: block;
            color: var(--primary-dark);
            font-weight: 500;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .form-group label .required {
            color: #ef4444;
        }

        .form-control {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.3s ease;
            background: #ffffff;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-blue);
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(25, 95, 211, 0.1);
        }

        .form-control::placeholder {
            color: #9ca3af;
        }

        .form-control:disabled {
            background: #f3f4f6;
            color: #6b7280;
            cursor: not-allowed;
            border-color: #d1d5db;
        }

        .form-control.is-valid {
            border-color: #10b981;
        }

        .form-control.is-invalid {
            border-color: #ef4444;
        }

        select.form-control {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 20px;
            padding-right: 45px;
        }

        .activity-select-hidden {
            display: none !important;
        }

        .activity-combobox {
            position: relative;
        }

        .activity-search-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .activity-search-input {
            padding-right: 76px;
        }

        .activity-search-clear,
        .activity-search-toggle {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #6b7280;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4px;
            border-radius: 6px;
            transition: color 0.15s ease, background 0.15s ease;
        }

        .activity-search-clear {
            right: 40px;
            width: 26px;
            height: 26px;
            font-size: 1.2rem;
            line-height: 1;
            display: none;
        }

        .activity-search-toggle {
            right: 10px;
            width: 28px;
            height: 28px;
        }

        .activity-search-clear:hover,
        .activity-search-toggle:hover {
            color: var(--primary-dark);
            background: #f3f4f6;
        }

        .activity-dropdown {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            background: #ffffff;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 18px 36px rgba(2, 4, 42, 0.14);
            z-index: 50;
            display: none;
            overflow: hidden;
        }

        .activity-dropdown.open {
            display: block;
        }

        .activity-dropdown-status {
            padding: 8px 14px;
            font-size: 0.78rem;
            color: #64748b;
            background: #f8fafc;
            border-bottom: 1px solid #e5e7eb;
        }

        .activity-options {
            max-height: 260px;
            overflow-y: auto;
            list-style: none;
            margin: 0;
            padding: 6px;
        }

        .activity-option {
            width: 100%;
            text-align: left;
            background: transparent;
            border: none;
            padding: 10px 12px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 0.92rem;
            color: var(--primary-dark);
            cursor: pointer;
            display: block;
            line-height: 1.4;
            transition: background 0.12s ease, color 0.12s ease;
        }

        .activity-option:hover,
        .activity-option.is-active {
            background: rgba(25, 95, 211, 0.09);
            color: var(--primary-blue);
        }

        .activity-option.is-selected {
            background: rgba(25, 95, 211, 0.14);
            color: var(--primary-blue);
            font-weight: 600;
        }

        .activity-option mark {
            background: #fef08a;
            color: inherit;
            border-radius: 3px;
            padding: 0 2px;
        }

        .activity-empty {
            padding: 16px 14px;
            text-align: center;
            font-size: 0.9rem;
            color: #64748b;
        }

        .form-hint {
            font-size: 0.8rem;
            color: #64748b;
            margin-top: 6px;
        }

        .error-message {
            font-size: 0.8rem;
            color: #ef4444;
            margin-top: 6px;
            display: none;
        }

        .error-message.show {
            display: block;
        }

        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type=number] {
            -moz-appearance: textfield;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        @media (max-width: 500px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }

        .apoderado-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 15px;
        }

        @media (max-width: 768px) {
            .apoderado-grid {
                grid-template-columns: 1fr;
            }
        }

        .file-upload {
            position: relative;
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #ffffff;
        }

        .file-upload:hover {
            border-color: var(--primary-blue);
            background: rgba(25, 95, 211, 0.05);
        }

        .file-upload.dragover {
            border-color: var(--primary-blue);
            background: rgba(25, 95, 211, 0.1);
        }

        .file-upload input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
        }

        .file-upload-text {
            color: var(--primary-gray);
            font-size: 0.95rem;
        }

        .file-upload-hint {
            color: #9ca3af;
            font-size: 0.8rem;
            margin-top: 5px;
        }

        .file-name {
            margin-top: 10px;
            padding: 10px 15px;
            background: var(--primary-blue);
            color: white;
            border-radius: 8px;
            font-size: 0.85rem;
            display: none;
        }

        .btn {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-navy) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(25, 95, 211, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(25, 95, 211, 0.5);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.85rem;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="header">
            <img src="{{ asset('lpe-blanco.png') }}" alt="Alcaldía La Paz Este" class="logo">
            <h1>Declaración de Impuestos Municipales en Línea</h1>
            @if(!session('success'))
                <p style="color: rgba(255, 255, 255, 0.8); margin-top: 8px;">Complete el formulario para enviar su
                    declaración</p>

    <!-- Lo mismo que en el estado de cuentas. Si no me l piden lo hago -->

                <!-- {{-- Navegación a Estados de Cuenta --}}
                <a href="{{ route('estados-cuenta.create') }}" class="btn-seguimiento" style="margin-top: 10px;">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin-right: 8px;">
                        <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' 
                            d='M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'/>
                    </svg>
                    ¿Necesitas un Estado de Cuenta? Solicítalo aquí
                </a> -->
            @endif
        </div>

        @if(session('success'))
            <div class="success-card">
                <h2 class="success-title">¡Declaración Recibida!</h2>
                <div class="success-message">
                    <p style="font-size: 1.1rem; color: #1e293b; margin-bottom: 10px;">
                        {{ session('success') }}
                    </p>
                    <p style="font-size: 0.95rem; color: #64748b;">
                        Su información ha sido registrada en nuestro sistema y será procesada por el equipo administrativo.
                    </p>
                </div>
                <a href="{{ route('declaracion.create') }}" class="btn btn-primary"
                    style="text-decoration: none; display: inline-block; max-width: 250px;">
                    Realizar Nueva Declaración
                </a>
            </div>
        @else
            <div class="card">
                {{-- Error alerts --}}

                @if($errors->any())
                    <div class="alert alert-error">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-error" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                <div id="client-validation-alert" class="alert alert-error" role="alert" aria-live="polite" style="display: none;"></div>

                <form method="POST" action="{{ route('declaracion.store') }}" enctype="multipart/form-data"
                    id="declaracionForm">
                    @csrf

                    {{-- SECCIÓN: DATOS EMPRESARIALES --}}
                    <div class="form-section">
                        <div class="form-section-header">
                            <h2 class="form-section-title">Datos Empresariales</h2>
                        </div>

                        <div class="form-group">
                            <label for="nombre_contribuyente">
                                Nombre del Contribuyente <span class="required">*</span>
                            </label>
                            <input type="text" id="nombre_contribuyente" name="nombre_contribuyente" class="form-control"
                                placeholder="Ingrese el nombre completo" value="{{ old('nombre_contribuyente') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="tipo_representante">
                                Identificación de persona jurídica
                            </label>
                            <select id="tipo_representante" name="tipo_solicitante" class="form-control">
                                <option value="propietario" selected>Propietario</option>
                                <option value="representante">Representante Legal</option>
                                <option value="apoderado">Apoderado Legal</option>
                            </select>
                        </div>

                        {{-- Campos exclusivos para Apoderado Legal --}}
                        <div id="container_apoderado" class="apoderado-grid" style="display: none;">
                            <div class="form-group">
                                <label for="archivo_dui_apoderado">
                                    Cargar DUI <span class="required">*</span>
                                </label>
                                <div class="file-upload" id="fileUploadDui">
                                    <input type="file" id="archivo_dui_apoderado" name="archivo_dui_apoderado" accept="application/pdf,image/*">
                                    <div class="file-upload-text">Clic o arrastre foto/PDF del DUI</div>
                                    <div class="file-upload-hint">Máximo 5MB</div>
                                    <div class="file-name" id="fileNameDui"></div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="archivo_poder">
                                    Subir Poder
                                </label>
                                <div class="file-upload" id="fileUploadPoder">
                                    <input type="file" id="archivo_poder" name="archivo_poder" accept="application/pdf">
                                    <div class="file-upload-text">Clic o arrastre PDF del Poder</div>
                                    <div class="file-upload-hint">Máximo 5MB</div>
                                    <div class="file-name" id="fileNamePoder"></div>
                                </div>
                                <div class="form-hint">
                                    Puede subir solo uno de estos archivos (Poder o Autorización), pero el DUI es obligatorio.
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="archivo_autorizacion">
                                    Autorización ante notario
                                </label>
                                <div class="file-upload" id="fileUploadAutorizacion">
                                    <input type="file" id="archivo_autorizacion" name="archivo_autorizacion" accept="application/pdf">
                                    <div class="file-upload-text">Clic o arrastre PDF de Autorización</div>
                                    <div class="file-upload-hint">Máximo 5MB</div>
                                    <div class="file-name" id="fileNameAutorizacion"></div>
                                </div>
                            </div>
                        </div>


                    </div>

                    {{-- SECCIÓN: DATOS EMPRESARIALES --}}
                    <div class="form-section">
                        <div class="form-group">
                            <label for="tipo_contribuyente">
                                Tipo de contribuyente <span class="required">*</span>
                            </label>
                            <select id="tipo_contribuyente" name="tipo_contribuyente" class="form-control" required>
                                <option value="">Seleccione el tipo de contribuyente</option>
                                <option value="persona_natural" {{ old('tipo_contribuyente') == 'persona_natural' ? 'selected' : '' }}>Persona natural</option>
                                <option value="persona_juridica" {{ old('tipo_contribuyente') == 'persona_juridica' ? 'selected' : '' }}>Persona jurídica</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="razon_social">
                                Razón Social de la Empresa <span class="required">*</span>
                            </label>
                            <input type="text" id="razon_social" name="razon_social" class="form-control"
                                placeholder="Ingrese la razón social legal registrada" 
                                value="{{ old('razon_social') }}" 
                                minlength="5" maxlength="200" required>
                            <div class="form-hint">
                                Nombre legal registrado en el Ministerio de Hacienda
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="nombre_comercial">
                                Nombre Comercial de la Empresa <span class="required">*</span>
                            </label>
                            <input type="text" id="nombre_comercial" name="nombre_comercial" class="form-control"
                                placeholder="Ingrese el nombre público de la empresa"
                                value="{{ old('nombre_comercial') }}"
                                maxlength="150" required>
                            <div class="form-hint">
                                Solo letras, números y espacios. Máximo 150 caracteres.
                            </div>
                            <div class="error-message" id="nombre_comercial_error">
                                El nombre comercial solo puede contener letras, números y espacios.
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="actividad_economica" id="actividad_economica_label">
                                Actividad Económica <span class="required">*</span>
                            </label>
                            <select id="actividad_economica" name="actividad_economica" class="form-control" required>
                                <option value="">Seleccione la actividad económica</option>
                                @foreach ($actividadesEconomicas as $actividadEconomica)
                                    <option value="{{ $actividadEconomica }}" {{ old('actividad_economica') === $actividadEconomica ? 'selected' : '' }}>
                                        {{ $actividadEconomica }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="activity-combobox" id="actividad_economica_combobox" style="display: none;">
                                <div class="activity-search-wrapper">
                                    <input type="text"
                                        id="actividad_economica_search"
                                        class="form-control activity-search-input"
                                        placeholder="Busque por código o nombre de la actividad económica..."
                                        autocomplete="off"
                                        role="combobox"
                                        aria-autocomplete="list"
                                        aria-expanded="false"
                                        aria-controls="actividad_economica_listbox">
                                    <button type="button"
                                        class="activity-search-clear"
                                        id="actividad_economica_clear"
                                        aria-label="Limpiar actividad económica"
                                        title="Limpiar selección">&times;</button>
                                    <button type="button"
                                        class="activity-search-toggle"
                                        id="actividad_economica_toggle"
                                        aria-label="Mostrar lista de actividades económicas"
                                        tabindex="-1">
                                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>
                                </div>
                                <div class="activity-dropdown" id="actividad_economica_dropdown">
                                    <div class="activity-dropdown-status" id="actividad_economica_status"></div>
                                    <ul class="activity-options" id="actividad_economica_listbox" role="listbox"></ul>
                                </div>
                            </div>
                            <div class="form-hint">
                                Escriba el código o palabras clave para filtrar y seleccione una opción de la lista.
                            </div>
                            <div class="error-message" id="actividad_economica_error">
                                Seleccione una actividad económica válida de la lista.
                            </div>
                        </div>
                    </div>

                    {{-- SECCIÓN: IDENTIFICACIÓN TRIBUTARIA --}}
                    <div class="form-section">
                        <div class="form-section-header">
                            <h2 class="form-section-title">Identificación Tributaria</h2>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="nit_dui">
                                    NIT / DUI <span class="required">*</span>
                                </label>
                                <input type="text" id="nit_dui" name="nit_dui" class="form-control"
                                    placeholder="0000-000000-000-0 o 00000000-0" value="{{ old('nit_dui') }}" required>
                                <div class="form-hint">
                                    Ingrese solo números, el formato se aplicará automáticamente
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="nrc">
                                    NRC <small style="color:#64748b;">(opcional)</small>
                                </label>
                                <input type="text" id="nrc" name="nrc" class="form-control"
                                    placeholder="Ej: 01234567"
                                    value="{{ old('nrc') }}"
                                    inputmode="numeric"
                                    pattern="[0-9]*"
                                    maxlength="15"
                                    oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                                <div class="form-hint">Solo números, sin letras ni guiones</div>
                            </div>
                        </div>
                    </div>

                    {{-- SECCIÓN: UBICACIÓN GEOGRÁFICA --}}
                    <div class="form-section">
                        <div class="form-section-header">
                            <h2 class="form-section-title">Ubicación Geográfica</h2>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="distrito_fiscal">
                                    Municipio <span class="required">*</span>
                                </label>
                                <input type="text" id="distrito_fiscal" name="distrito_fiscal_display" class="form-control"
                                    value="La Paz Este" disabled>
                                <input type="hidden" name="distrito_fiscal" value="La Paz Este">
                            </div>

                            <div class="form-group">
                                <label for="municipio_residencia_fiscal">
                                    Distrito <span class="required">*</span>
                                </label>
                                <select id="municipio_residencia_fiscal" name="municipio_residencia_fiscal" 
                                    class="form-control" required>
                                    <option value="">Seleccione su Distrito</option>
                                    <option value="San Rafael Obrajuelo" {{ old('municipio_residencia_fiscal') == 'San Rafael Obrajuelo' ? 'selected' : '' }}>San Rafael Obrajuelo</option>
                                    <option value="San Juan Nonualco" {{ old('municipio_residencia_fiscal') == 'San Juan Nonualco' ? 'selected' : '' }}>San Juan Nonualco</option>
                                    <option value="Zacatecoluca" {{ old('municipio_residencia_fiscal') == 'Zacatecoluca' ? 'selected' : '' }}>Zacatecoluca</option>
                                </select>
                                <div class="form-hint">
                                    Seleccione según su domicilio registrado
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="direccion_establecimiento">
                                Dirección del Establecimiento, sucursal o casa matriz <span class="required">*</span>
                            </label>
                            <input type="text" id="direccion_establecimiento" name="direccion_establecimiento"
                                class="form-control" placeholder="Ingrese la dirección completa"
                                value="{{ old('direccion_establecimiento') }}" required>
                        </div>
                    </div>

                    {{-- SECCIÓN: INFORMACIÓN FISCAL --}}
                    <div class="form-section">
                        <div class="form-section-header">
                            <h2 class="form-section-title">Información Fiscal</h2>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="anio">
                                    Año que Declara <span class="required">*</span>
                                </label>
                                <input type="number" id="anio" name="anio" class="form-control" placeholder="Ej: 2025"
                                    value="{{ old('anio') }}" min="2000" max="2100" required>
                            </div>

                            <div class="form-group">
                                <label for="monto_activo">
                                    Monto de Activo ($) <span class="required">*</span>
                                </label>
                                <input type="text" id="monto_activo" name="monto_activo" class="form-control"
                                    placeholder="1,250.50" value="{{ old('monto_activo') }}" required
                                    inputmode="decimal"
                                    oninput="this.value=this.value.replace(/[^0-9.,]/g,'')">

                                <div class="form-hint">
                                    Ingrese solo valores positivos mayores a cero
                                </div>
                                <div class="error-message" id="monto_error">
                                    El monto debe ser mayor a $0.00
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- SECCIÓN: CONTACTO Y DOCUMENTACIÓN --}}
                    <div class="form-section">
                        <div class="form-section-header">
                            <h2 class="form-section-title">Contacto y Documentación</h2>
                        </div>

                        <div class="form-group">
                            <label for="correo">
                                Correo para Notificaciones <span class="required">*</span>
                            </label>
                            <input type="email" id="correo" name="correo" class="form-control" placeholder="ejemplo@correo.com"
                                value="{{ old('correo') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="correo_confirmation">
                                Confirmar Correo <span class="required">*</span>
                            </label>
                            <input type="email" id="correo_confirmation" name="correo_confirmation" class="form-control"
                                placeholder="Repita su correo electrónico" required autocomplete="off">
                            <div class="form-hint">Escriba de nuevo su correo para evitar errores</div>
                            @error('correo_confirmation')
                                <div style="color:#ef4444;font-size:0.82rem;margin-top:4px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>
                                Archivo PDF de Declaración Jurada y balance general del año anterior <span class="required">*</span>
                            </label>
                            <div class="file-upload" id="fileUpload">
                                <input type="file" id="archivo_pdf" name="archivo_pdf" accept="application/pdf" required>
                                <div class="file-upload-text">Haga clic o arrastre el archivo PDF aquí</div>
                                <div class="file-upload-hint">Máximo 5MB</div>
                                <div class="file-name" id="fileName"></div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Enviar Declaración
                    </button>
                </form>
            </div>
        @endif
        <div style="text-align: center; margin-top: 20px;">
            <a href="/" style="color: rgba(255, 255, 255, 0.8); text-decoration: none; font-size: 0.95rem;">← Volver a la página principal</a>
        </div>

        <div class="footer">
            © {{ date('Y') }} Alcaldía La Paz Este - Todos los derechos reservados
        </div>
    </div>

    <script>
        const fileInput = document.getElementById('archivo_pdf');
        const fileUpload = document.getElementById('fileUpload');
        const fileName = document.getElementById('fileName');

        fileInput.addEventListener('change', function () {
            if (this.files.length > 0) {
                fileName.textContent = this.files[0].name;
                fileName.style.display = 'block';
            } else {
                fileName.style.display = 'none';
            }
        });

        fileUpload.addEventListener('dragover', function (e) {
            e.preventDefault();
            this.classList.add('dragover');
        });

        fileUpload.addEventListener('dragleave', function () {
            this.classList.remove('dragover');
        });

        fileUpload.addEventListener('drop', function (event) {
            event.preventDefault();
            this.classList.remove('dragover');

            if (event.dataTransfer.files.length > 0) {
                fileInput.files = event.dataTransfer.files;
                fileInput.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });

        const declarationForm = document.getElementById('declaracionForm');
        const validationAlert = document.getElementById('client-validation-alert');

        declarationForm.addEventListener('invalid', function () {
            const invalidFields = Array.from(declarationForm.querySelectorAll(':invalid'));
            const fieldLabels = invalidFields.map(function (field) {
                const label = field.labels && field.labels.length > 0 ? field.labels[0].textContent : field.name;
                return label.replace('*', '').trim();
            });

            validationAlert.textContent = 'Complete o corrija estos campos antes de enviar: ' + fieldLabels.join(', ') + '.';
            validationAlert.style.display = 'block';
        }, true);
    </script>

    <script>
        const nitDuiInput = document.getElementById('nit_dui');

        nitDuiInput.addEventListener('input', function (e) {
            let value = this.value.replace(/[^\d]/g, '');
            let formatted = '';

            if (value.length <= 9) {
                if (value.length > 8) {
                    formatted = value.substring(0, 8) + '-' + value.substring(8, 9);
                } else {
                    formatted = value;
                }
            } else {
                if (value.length > 14) value = value.substring(0, 14);

                if (value.length > 0) formatted += value.substring(0, 4);
                if (value.length > 4) formatted += '-' + value.substring(4, 10);
                if (value.length > 10) formatted += '-' + value.substring(10, 13);
                if (value.length > 13) formatted += '-' + value.substring(13, 14);
            }

            this.value = formatted;
        });
    </script>

    <script>
        const montoInput = document.getElementById('monto_activo');
        const montoError = document.getElementById('monto_error');

        function formatNumber(num) {
            if (!num) return '';
            const parts = num.toString().split('.');
            parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            return parts.join('.');
        }

        function parseNumber(str) {
            return str.replace(/,/g, '');
        }

        montoInput.addEventListener('input', function(e) {
            let value = this.value.replace(/[^\d.,]/g, '');
            
            let numericValue = parseFloat(parseNumber(value));
            
            if (numericValue <= 0 || isNaN(numericValue)) {
                this.classList.add('is-invalid');
                this.classList.remove('is-valid');
                montoError.classList.add('show');
            } else {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
                montoError.classList.remove('show');
            }
        });

        montoInput.addEventListener('blur', function() {
            let value = parseNumber(this.value);
            let numericValue = parseFloat(value);
            
            if (!isNaN(numericValue)) {
                if (numericValue <= 0) {
                    numericValue = 0.01;
                }
                if (numericValue < 0) {
                    numericValue = Math.abs(numericValue);
                }
                this.value = formatNumber(numericValue.toFixed(2));
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
                montoError.classList.remove('show');
            }
        });

        montoInput.addEventListener('focus', function() {
            let value = parseNumber(this.value);
            if (value) {
                this.value = value;
            }
        });

        const submitBtn = document.querySelector('#declaracionForm button[type="submit"]');
        document.getElementById('declaracionForm').addEventListener('submit', function(e) {
            let value = parseNumber(montoInput.value);
            montoInput.value = value;
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Enviando...';
                submitBtn.style.opacity = '0.7';
            }
        });
    </script>

    <script>
        const municipioSelect = document.getElementById('municipio_residencia_fiscal');

        municipioSelect.addEventListener('change', function() {
            if (this.value) {
                this.classList.add('is-valid');
                this.classList.remove('is-invalid');
            } else {
                this.classList.add('is-invalid');
                this.classList.remove('is-valid');
            }
        });
    </script>

    <script>
        const razonSocialInput = document.getElementById('razon_social');
        const nombreComercialInput = document.getElementById('nombre_comercial');
        const nombreComercialError = document.getElementById('nombre_comercial_error');

        function validateNombreComercial() {
            const razonSocial = razonSocialInput.value.trim().toLowerCase();
            const nombreComercial = nombreComercialInput.value.trim().toLowerCase();

            if (nombreComercial && !/^[\p{L}\p{N} ]+$/u.test(nombreComercial)) {
                nombreComercialInput.classList.add('is-invalid');
                nombreComercialInput.classList.remove('is-valid');
                nombreComercialError.textContent = 'El nombre comercial solo puede contener letras, números y espacios.';
                nombreComercialError.classList.add('show');
                return false;
            }

            if (nombreComercial && razonSocial && nombreComercial === razonSocial) {
                nombreComercialInput.classList.add('is-invalid');
                nombreComercialInput.classList.remove('is-valid');
                nombreComercialError.textContent = 'El nombre comercial no puede ser igual a la razón social.';
                nombreComercialError.classList.add('show');
                return false;
            } else {
                nombreComercialInput.classList.remove('is-invalid');
                if (nombreComercial) {
                    nombreComercialInput.classList.add('is-valid');
                }
                nombreComercialError.classList.remove('show');
                return true;
            }
        }

        nombreComercialInput.addEventListener('input', validateNombreComercial);
        razonSocialInput.addEventListener('input', validateNombreComercial);
    </script>

    <script>
        const tipoSelect = document.getElementById('tipo_representante');
        const containerApoderado = document.getElementById('container_apoderado');
        
        const inputDui = document.getElementById('archivo_dui_apoderado');
        const inputPoder = document.getElementById('archivo_poder');
        const inputAutorizacion = document.getElementById('archivo_autorizacion');

        const divDui = document.getElementById('fileUploadDui');
        const divPoder = document.getElementById('fileUploadPoder');
        const divAutorizacion = document.getElementById('fileUploadAutorizacion');

        const labelDui = document.getElementById('fileNameDui');
        const labelPoder = document.getElementById('fileNamePoder');
        const labelAutorizacion = document.getElementById('fileNameAutorizacion');

        function setupFileUpload(input, label, div) {
            if(!input) return;
            
            input.addEventListener('change', function () {
                if (this.files.length > 0) {
                    label.textContent = this.files[0].name;
                    label.style.display = 'block';
                } else {
                    label.style.display = 'none';
                }
            });

            div.addEventListener('dragover', function (e) {
                e.preventDefault();
                this.classList.add('dragover');
            });
            div.addEventListener('dragleave', function () {
                this.classList.remove('dragover');
            });
            div.addEventListener('drop', function (event) {
                event.preventDefault();
                this.classList.remove('dragover');

                if (event.dataTransfer.files.length > 0) {
                    input.files = event.dataTransfer.files;
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });
        }

        setupFileUpload(inputDui, labelDui, divDui);
        setupFileUpload(inputPoder, labelPoder, divPoder);
        setupFileUpload(inputAutorizacion, labelAutorizacion, divAutorizacion);

        if (tipoSelect) {
            const toggleApoderado = () => {
                if (tipoSelect.value === 'apoderado') {
                    containerApoderado.style.display = 'grid';
                    inputDui.required = true;
                    inputPoder.required = false;
                    inputAutorizacion.required = false;
                } else {
                    containerApoderado.style.display = 'none';
                    inputDui.required = false;
                    inputPoder.required = false;
                    inputAutorizacion.required = false;
                }
            };
            
            tipoSelect.addEventListener('change', toggleApoderado);
            toggleApoderado();
        }
    </script>

    <script>
        (function () {
            const select = document.getElementById('actividad_economica');
            const label = document.getElementById('actividad_economica_label');
            const combobox = document.getElementById('actividad_economica_combobox');
            const searchInput = document.getElementById('actividad_economica_search');
            const clearBtn = document.getElementById('actividad_economica_clear');
            const toggleBtn = document.getElementById('actividad_economica_toggle');
            const dropdown = document.getElementById('actividad_economica_dropdown');
            const statusEl = document.getElementById('actividad_economica_status');
            const listbox = document.getElementById('actividad_economica_listbox');
            const errorEl = document.getElementById('actividad_economica_error');

            if (!select || !combobox || !searchInput || !dropdown || !listbox) {
                return;
            }

            const normalizeText = function (value) {
                return value
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '')
                    .toLowerCase();
            };

            const activities = Array.from(select.options)
                .filter(function (option) {
                    return option.value !== '';
                })
                .map(function (option) {
                    return {
                        value: option.value,
                        normalized: normalizeText(option.value)
                    };
                });

            let filteredActivities = activities.slice();
            let activeIndex = -1;
            let isOpen = false;

            select.classList.add('activity-select-hidden');
            select.removeAttribute('required');
            select.tabIndex = -1;
            combobox.style.display = 'block';
            if (label) {
                label.setAttribute('for', 'actividad_economica_search');
            }
            searchInput.required = true;

            function buildHighlightedFragment(text, terms) {
                const fragment = document.createDocumentFragment();
                if (!terms.length) {
                    fragment.appendChild(document.createTextNode(text));
                    return fragment;
                }

                const chars = Array.from(text);
                const normChars = chars.map(function (ch) {
                    return normalizeText(ch);
                });
                const normText = normChars.join('');
                const offsets = [];
                for (let i = 0; i < chars.length; i++) {
                    for (let j = 0; j < normChars[i].length; j++) {
                        offsets.push(i);
                    }
                }

                const ranges = [];
                terms.forEach(function (term) {
                    if (!term) return;
                    let idx = normText.indexOf(term);
                    while (idx !== -1) {
                        const startChar = offsets[idx];
                        const endChar = offsets[idx + term.length - 1] + 1;
                        ranges.push([startChar, endChar]);
                        idx = normText.indexOf(term, idx + term.length);
                    }
                });

                if (!ranges.length) {
                    fragment.appendChild(document.createTextNode(text));
                    return fragment;
                }

                ranges.sort(function (a, b) {
                    return a[0] - b[0];
                });

                const merged = [ranges[0]];
                for (let i = 1; i < ranges.length; i++) {
                    const prev = merged[merged.length - 1];
                    if (ranges[i][0] <= prev[1]) {
                        prev[1] = Math.max(prev[1], ranges[i][1]);
                    } else {
                        merged.push(ranges[i]);
                    }
                }

                let cursor = 0;
                merged.forEach(function (range) {
                    const start = range[0];
                    const end = range[1];
                    if (start > cursor) {
                        fragment.appendChild(document.createTextNode(chars.slice(cursor, start).join('')));
                    }
                    const mark = document.createElement('mark');
                    mark.textContent = chars.slice(start, end).join('');
                    fragment.appendChild(mark);
                    cursor = end;
                });

                if (cursor < chars.length) {
                    fragment.appendChild(document.createTextNode(chars.slice(cursor).join('')));
                }

                return fragment;
            }

            function updateClearButton() {
                if (clearBtn) {
                    clearBtn.style.display = searchInput.value.length > 0 ? 'flex' : 'none';
                }
            }

            function updateActiveItem() {
                const buttons = listbox.querySelectorAll('.activity-option');
                buttons.forEach(function (btn, index) {
                    const isActive = index === activeIndex;
                    btn.classList.toggle('is-active', isActive);
                    if (isActive) {
                        btn.scrollIntoView({ block: 'nearest' });
                    }
                });
            }

            function renderOptions(query) {
                const trimmed = query.trim();
                const terms = trimmed ? normalizeText(trimmed).split(/\s+/).filter(Boolean) : [];

                filteredActivities = terms.length
                    ? activities.filter(function (item) {
                        return terms.every(function (term) {
                            return item.normalized.includes(term);
                        });
                    })
                    : activities.slice();

                listbox.innerHTML = '';

                if (terms.length === 0) {
                    statusEl.textContent = activities.length + ' actividades económicas disponibles';
                } else if (filteredActivities.length === 0) {
                    statusEl.textContent = 'Sin resultados para "' + trimmed + '"';
                } else {
                    statusEl.textContent = 'Mostrando ' + filteredActivities.length + ' de ' + activities.length + ' actividades';
                }

                if (filteredActivities.length === 0) {
                    const emptyItem = document.createElement('li');
                    emptyItem.className = 'activity-empty';
                    emptyItem.textContent = 'No se encontraron actividades económicas con ese criterio.';
                    listbox.appendChild(emptyItem);
                    activeIndex = -1;
                    return;
                }

                const fragment = document.createDocumentFragment();
                filteredActivities.forEach(function (item, index) {
                    const li = document.createElement('li');
                    li.setAttribute('role', 'presentation');

                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'activity-option';
                    btn.setAttribute('role', 'option');
                    btn.dataset.value = item.value;

                    const isSelected = select.value === item.value;
                    if (isSelected) {
                        btn.classList.add('is-selected');
                        btn.setAttribute('aria-selected', 'true');
                    } else {
                        btn.setAttribute('aria-selected', 'false');
                    }

                    btn.appendChild(buildHighlightedFragment(item.value, terms));
                    btn.addEventListener('click', function () {
                        selectActivity(item.value);
                    });

                    li.appendChild(btn);
                    fragment.appendChild(li);

                    if (isSelected && terms.length === 0) {
                        activeIndex = index;
                    }
                });

                listbox.appendChild(fragment);

                if (terms.length > 0) {
                    activeIndex = 0;
                }
                updateActiveItem();
            }

            function openDropdown(showAllIfSelected) {
                const query = showAllIfSelected && select.value && searchInput.value === select.value
                    ? ''
                    : searchInput.value;
                activeIndex = -1;
                renderOptions(query);
                dropdown.classList.add('open');
                searchInput.setAttribute('aria-expanded', 'true');
                isOpen = true;
            }

            function closeDropdown() {
                dropdown.classList.remove('open');
                searchInput.setAttribute('aria-expanded', 'false');
                isOpen = false;
            }

            function selectActivity(value) {
                select.value = value;
                searchInput.value = value;
                searchInput.setCustomValidity('');
                searchInput.classList.remove('is-invalid');
                searchInput.classList.add('is-valid');
                if (errorEl) {
                    errorEl.classList.remove('show');
                }
                updateClearButton();
                closeDropdown();
                select.dispatchEvent(new Event('change', { bubbles: true }));
            }

            function syncSelectionFromInput() {
                const raw = searchInput.value;
                const trimmed = raw.trim();

                if (!trimmed) {
                    select.value = '';
                    searchInput.setCustomValidity('');
                    searchInput.classList.remove('is-valid', 'is-invalid');
                    if (errorEl) {
                        errorEl.classList.remove('show');
                    }
                    return;
                }

                const normalizedQuery = normalizeText(trimmed);
                const exactMatch = activities.find(function (item) {
                    return item.value === trimmed || item.normalized === normalizedQuery;
                });

                if (exactMatch) {
                    select.value = exactMatch.value;
                    searchInput.setCustomValidity('');
                    searchInput.classList.remove('is-invalid');
                    searchInput.classList.add('is-valid');
                    if (errorEl) {
                        errorEl.classList.remove('show');
                    }
                } else {
                    select.value = '';
                    searchInput.setCustomValidity('Seleccione una actividad económica válida de la lista.');
                    searchInput.classList.remove('is-valid');
                }
            }

            if (select.value) {
                searchInput.value = select.value;
                searchInput.classList.add('is-valid');
            }
            updateClearButton();

            searchInput.addEventListener('focus', function () {
                openDropdown(true);
            });

            searchInput.addEventListener('input', function () {
                updateClearButton();
                syncSelectionFromInput();
                if (errorEl) {
                    errorEl.classList.remove('show');
                }
                searchInput.classList.remove('is-invalid');
                openDropdown(false);
            });

            searchInput.addEventListener('keydown', function (e) {
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    if (!isOpen) {
                        openDropdown(true);
                        return;
                    }
                    if (filteredActivities.length > 0) {
                        activeIndex = activeIndex < filteredActivities.length - 1 ? activeIndex + 1 : 0;
                        updateActiveItem();
                    }
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    if (!isOpen) {
                        openDropdown(true);
                        return;
                    }
                    if (filteredActivities.length > 0) {
                        activeIndex = activeIndex > 0 ? activeIndex - 1 : filteredActivities.length - 1;
                        updateActiveItem();
                    }
                } else if (e.key === 'Enter') {
                    if (isOpen && activeIndex >= 0 && filteredActivities[activeIndex]) {
                        e.preventDefault();
                        selectActivity(filteredActivities[activeIndex].value);
                    } else if (!isOpen && select.value === '' && searchInput.value.trim() !== '') {
                        e.preventDefault();
                        openDropdown(false);
                    }
                } else if (e.key === 'Escape') {
                    closeDropdown();
                }
            });

            if (clearBtn) {
                clearBtn.addEventListener('click', function () {
                    searchInput.value = '';
                    syncSelectionFromInput();
                    updateClearButton();
                    openDropdown(false);
                    searchInput.focus();
                });
            }

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    if (isOpen) {
                        closeDropdown();
                    } else {
                        searchInput.focus();
                        openDropdown(true);
                    }
                });
            }

            combobox.addEventListener('focusout', function (e) {
                if (!combobox.contains(e.relatedTarget)) {
                    closeDropdown();
                    syncSelectionFromInput();
                    if (searchInput.value.trim() !== '' && select.value === '') {
                        searchInput.classList.add('is-invalid');
                        if (errorEl) {
                            errorEl.classList.add('show');
                        }
                    }
                }
            });

            document.addEventListener('click', function (e) {
                if (!combobox.contains(e.target)) {
                    closeDropdown();
                }
            });
        })();
    </script>

</body>

</html>