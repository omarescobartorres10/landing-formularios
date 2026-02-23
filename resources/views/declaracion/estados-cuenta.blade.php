<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estados de Cuenta en Línea - Alcaldía La Paz Este</title>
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

        .card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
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
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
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

        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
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

        /* Section Styles */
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

        select.form-control {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 20px;
            padding-right: 45px;
        }

        .form-hint {
            font-size: 0.8rem;
            color: #64748b;
            margin-top: 6px;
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

        /* Tipo Selector Buttons */
        .tipo-selector {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }

        .tipo-btn {
            flex: 1;
            padding: 18px 24px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            font-weight: 600;
            color: var(--primary-gray);
        }

        .tipo-btn:hover {
            border-color: var(--primary-blue);
            background: rgba(25, 95, 211, 0.05);
        }

        .tipo-btn.active {
            border-color: var(--primary-blue);
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-navy) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(25, 95, 211, 0.4);
        }

        .tipo-btn .icon {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 8px;
            height: 32px;
        }

        /* File Upload Styles */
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

        /* Conditional sections */
        .conditional-section {
            display: none;
            animation: fadeIn 0.3s ease;
        }

        .conditional-section.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="header">
            <img src="{{ asset('lpe-blanco.png') }}" alt="Alcaldía La Paz Este" class="logo">
            <h1>Estados de Cuenta en Línea</h1>
        @if(!session('success'))
                <p style="color: rgba(255, 255, 255, 0.8); margin-top: 8px;">Complete el formulario para solicitar su estado de cuenta</p>
                
                {{-- Navegación a Declaración de Impuestos --}}
            <!-- No sé si es necesario dado que ya tenemos en la landing esa cosa :p -->  
                <!-- <a href="{{ route('declaracion.create') }}" style="display: inline-flex; align-items: center; justify-content: center; background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(10px); color: white; padding: 14px 24px; border-radius: 12px; text-decoration: none; font-weight: 500; font-size: 0.95rem; margin-top: 20px; border: 2px solid rgba(255, 255, 255, 0.3); transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin-right: 8px;">
                        <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' 
                            d='M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z'/>
                    </svg>
                    ¿Necesitas declarar impuestos? Hazlo aquí
                </a> -->
            @endif
        </div>

        @if(session('success'))
            <div class="success-card">
                <h2 class="success-title">¡Solicitud Recibida!</h2>
                <div class="success-message">
                    <p style="font-size: 1.1rem; color: #1e293b; margin-bottom: 10px;">
                        {{ session('success') }}
                    </p>
                    <p style="font-size: 0.95rem; color: #64748b;">
                        Recibirá un correo electrónico con los detalles de su solicitud y el código de seguimiento.
                    </p>
                </div>
                <a href="{{ route('estados-cuenta.create') }}" class="btn btn-primary"
                    style="text-decoration: none; display: inline-block; max-width: 300px;">
                    Realizar Nueva Solicitud
                </a>
            </div>
        @else
            <div class="card">
                @if($errors->any())
                    <div class="alert alert-error">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('estados-cuenta.store') }}" enctype="multipart/form-data" id="estadoCuentaForm">
                    @csrf

                    {{-- SELECTOR DE DISTRITO --}}
                    <div class="form-section">
                        <div class="form-section-header">
                            <h2 class="form-section-title">Distrito a Consultar</h2>
                        </div>

                        <div class="form-group">
                            <label for="distrito">
                                Seleccione su Distrito <span class="required">*</span>
                            </label>
                            <select id="distrito" name="distrito" class="form-control" required>
                                <option value="">Seleccione un distrito</option>
                                <option value="San Rafael Obrajuelo" {{ old('distrito') == 'San Rafael Obrajuelo' ? 'selected' : '' }}>San Rafael Obrajuelo</option>
                                <option value="San Juan Nonualco" {{ old('distrito') == 'San Juan Nonualco' ? 'selected' : '' }}>San Juan Nonualco</option>
                                <option value="Zacatecoluca" {{ old('distrito') == 'Zacatecoluca' ? 'selected' : '' }}>Zacatecoluca</option>
                            </select>
                        </div>
                    </div>

                    {{-- SELECTOR DE TIPO --}}
                    <div class="form-section">
                        <div class="form-section-header">
                            <h2 class="form-section-title">Tipo de Consulta</h2>
                        </div>

                        <div class="tipo-selector">
                            <button type="button" class="tipo-btn active" id="btnEmpresa" onclick="selectTipo('empresa')">
                                <span class="icon">
                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M3 21H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M5 21V7L13 3V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M19 21V10L13 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M9 10H9.01" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M9 14H9.01" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M9 18H9.01" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                Empresa
                            </button>
                            <button type="button" class="tipo-btn" id="btnInmueble" onclick="selectTipo('inmueble')">
                                <span class="icon">
                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M3 9L12 2L21 9V20C21 20.5304 20.7893 21.0391 20.4142 21.4142C20.0391 21.7893 19.5304 22 19 22H5C4.46957 22 3.96086 21.7893 3.58579 21.4142C3.21071 21.0391 3 20.5304 3 20V9Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M9 22V12H15V22" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                Inmueble
                            </button>
                        </div>
                        <input type="hidden" name="tipo_consulta" id="tipo_consulta" value="empresa">
                    </div>

                    {{-- SECCIÓN: EMPRESA --}}
                    <div id="seccionEmpresa" class="conditional-section active">
                        {{-- Datos Personales - Empresa --}}
                        <div class="form-section">
                            <div class="form-section-header">
                                <h2 class="form-section-title">Datos Personales</h2>
                            </div>

                            <div class="form-group">
                                <label for="nombre_contribuyente">
                                    Nombre del Contribuyente <span class="required">*</span>
                                </label>
                                <input type="text" id="nombre_contribuyente" name="nombre_contribuyente" class="form-control"
                                    placeholder="Ingrese el nombre completo" value="{{ old('nombre_contribuyente') }}" required>
                            </div>

                            <div class="form-group">
                                <label for="tipo_persona">
                                    Identificación de persona jurídica
                                </label>
                                <select id="tipo_persona" name="tipo_persona" class="form-control" onchange="toggleApoderadoEmpresa()">
                                    <option value="propietario" {{ old('tipo_persona') == 'propietario' ? 'selected' : '' }}>Propietario</option>
                                    <option value="representante" {{ old('tipo_persona') == 'representante' ? 'selected' : '' }}>Representante Legal</option>
                                    <option value="apoderado" {{ old('tipo_persona') == 'apoderado' ? 'selected' : '' }}>Apoderado Legal</option>
                                </select>
                            </div>

                            {{-- Campos exclusivos para Apoderado Legal --}}
                            <div id="container_apoderado_empresa" class="apoderado-grid" style="display: none;">
                                <div class="form-group">
                                    <label for="archivo_dui">
                                        Cargar DUI <span class="required">*</span>
                                    </label>
                                    <div class="file-upload" id="fileUploadDui">
                                        <input type="file" id="archivo_dui" name="archivo_dui" accept="application/pdf,image/*">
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

                        {{-- Datos Empresariales --}}
                        <div class="form-section">
                            <div class="form-section-header">
                                <h2 class="form-section-title">Datos Empresariales</h2>
                            </div>

                            <div class="form-group">
                                <label for="direccion">
                                    Dirección <span class="required">*</span>
                                </label>
                                <input type="text" id="direccion" name="direccion" class="form-control"
                                    placeholder="Ingrese la dirección completa" value="{{ old('direccion') }}" required>
                            </div>

                            <div class="form-group">
                                <label for="denominacion_comercial">
                                    Denominación Comercial <span class="required">*</span>
                                </label>
                                <input type="text" id="denominacion_comercial" name="denominacion_comercial" class="form-control"
                                    placeholder="Ingrese la denominación comercial" value="{{ old('denominacion_comercial') }}" required>
                            </div>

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
                                <label for="matricula_inmueble_empresa">
                                    Número de Matrícula de Inmueble (si aplica)
                                </label>
                                <input type="text" id="matricula_inmueble_empresa" name="matricula_inmueble" class="form-control"
                                    placeholder="Ingrese el número de matrícula" value="{{ old('matricula_inmueble') }}">
                                <div class="form-hint">
                                    Opcional. Número de matrícula del inmueble si aplica
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- SECCIÓN: INMUEBLE --}}
                    <div id="seccionInmueble" class="conditional-section">
                        {{-- Datos Personales - Inmueble --}}
                        <div class="form-section">
                            <div class="form-section-header">
                                <h2 class="form-section-title">Datos Personales</h2>
                            </div>

                            <div class="form-group">
                                <label for="nombre_propietario">
                                    Nombre del Propietario <span class="required">*</span>
                                </label>
                                <input type="text" id="nombre_propietario" name="nombre_propietario" class="form-control"
                                    placeholder="Ingrese el nombre completo del propietario" value="{{ old('nombre_propietario') }}">
                            </div>

                            <div class="form-group">
                                <label for="dui_nit">
                                    DUI / NIT <span class="required">*</span>
                                </label>
                                <input type="text" id="dui_nit" name="dui_nit" class="form-control"
                                    placeholder="00000000-0 o 0000-000000-000-0" value="{{ old('dui_nit') }}">
                                <div class="form-hint">
                                    Ingrese solo números, el formato se aplicará automáticamente
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="matricula_inmueble_inmueble">
                                    Número de Matrícula de Inmueble <span class="required">*</span>
                                </label>
                                <input type="text" id="matricula_inmueble_inmueble" name="matricula_inmueble" class="form-control"
                                    placeholder="Ingrese el número de matrícula" value="{{ old('matricula_inmueble') }}" required>
                                <div class="form-hint">
                                    Número de matrícula del inmueble
                                </div>
                            </div>
                        </div>

                        {{-- Datos del Inmueble --}}
                        <div class="form-section">
                            <div class="form-section-header">
                                <h2 class="form-section-title">Datos del Inmueble</h2>
                            </div>

                            <div class="form-group">
                                <label for="direccion_inmueble">
                                    Dirección <span class="required">*</span>
                                </label>
                                <input type="text" id="direccion_inmueble" name="direccion_inmueble" class="form-control"
                                    placeholder="Ingrese la dirección completa del inmueble" value="{{ old('direccion_inmueble') }}">
                            </div>
                        </div>
                    </div>

                    {{-- SECCIÓN: CONTACTO (común para ambos) --}}
                    <div class="form-section">
                        <div class="form-section-header">
                            <h2 class="form-section-title">Contacto</h2>
                        </div>

                        <div class="form-group">
                            <label for="correo">
                                Correo Electrónico <span class="required">*</span>
                            </label>
                            <input type="email" id="correo" name="correo" class="form-control"
                                placeholder="ejemplo@correo.com" value="{{ old('correo') }}" required>
                            <div class="form-hint">
                                Recibirá notificaciones sobre el estado de su solicitud en este correo
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="correo_confirmation">
                                Confirmar Correo Electrónico <span class="required">*</span>
                            </label>
                            <input type="email" id="correo_confirmation" name="correo_confirmation" class="form-control"
                                placeholder="Repita su correo electrónico" required autocomplete="off">
                            <div class="form-hint">Escriba de nuevo su correo para evitar errores</div>
                            @error('correo_confirmation')
                                <div style="color:#ef4444;font-size:0.82rem;margin-top:4px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Solicitar Estado de Cuenta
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
        // Función para cambiar entre tipos
        function selectTipo(tipo) {
            const btnEmpresa = document.getElementById('btnEmpresa');
            const btnInmueble = document.getElementById('btnInmueble');
            const seccionEmpresa = document.getElementById('seccionEmpresa');
            const seccionInmueble = document.getElementById('seccionInmueble');
            const tipoInput = document.getElementById('tipo_consulta');

            if (tipo === 'empresa') {
                btnEmpresa.classList.add('active');
                btnInmueble.classList.remove('active');
                seccionEmpresa.classList.add('active');
                seccionInmueble.classList.remove('active');
                tipoInput.value = 'empresa';
                toggleRequiredFields('empresa');
            } else {
                btnInmueble.classList.add('active');
                btnEmpresa.classList.remove('active');
                seccionInmueble.classList.add('active');
                seccionEmpresa.classList.remove('active');
                tipoInput.value = 'inmueble';
                toggleRequiredFields('inmueble');
            }
        }

        // Gestionar campos required según la sección activa
        function toggleRequiredFields(tipo) {
            const empresaFields = document.querySelectorAll('#seccionEmpresa input, #seccionEmpresa select');
            const inmuebleFields = document.querySelectorAll('#seccionInmueble input, #seccionInmueble select');

            if (tipo === 'empresa') {
                empresaFields.forEach(field => {
                    if (field.dataset.required === 'true') field.setAttribute('required', '');
                });
                inmuebleFields.forEach(field => field.removeAttribute('required'));
            } else {
                inmuebleFields.forEach(field => {
                    if (field.dataset.required === 'true') field.setAttribute('required', '');
                });
                empresaFields.forEach(field => field.removeAttribute('required'));
            }
        }

        // Toggle apoderado para empresa
        function toggleApoderadoEmpresa() {
            const tipoPersona = document.getElementById('tipo_persona').value;
            const container = document.getElementById('container_apoderado_empresa');
            const archivoDui = document.getElementById('archivo_dui');
            
            if (tipoPersona === 'apoderado') {
                container.style.display = 'grid';
                archivoDui.setAttribute('required', '');
            } else {
                container.style.display = 'none';
                archivoDui.removeAttribute('required');
            }
        }

        // Validación y máscara para NIT/DUI
        function formatNitDui(input) {
            let value = input.value.replace(/[^\d]/g, '');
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

            input.value = formatted;
        }

        // Event listeners para NIT/DUI
        document.getElementById('nit_dui').addEventListener('input', function() { formatNitDui(this); });
        document.getElementById('dui_nit').addEventListener('input', function() { formatNitDui(this); });

        // File upload visual feedback
        function setupFileUpload(inputId, fileNameId) {
            const input = document.getElementById(inputId);
            const fileName = document.getElementById(fileNameId);
            
            if (input && fileName) {
                input.addEventListener('change', function() {
                    if (this.files.length > 0) {
                        fileName.textContent = this.files[0].name;
                        fileName.style.display = 'block';
                    } else {
                        fileName.style.display = 'none';
                    }
                });
            }
        }

        // Inicializar
        document.addEventListener('DOMContentLoaded', function() {
            toggleRequiredFields('empresa');
            toggleApoderadoEmpresa();
            
            setupFileUpload('archivo_dui', 'fileNameDui');
            setupFileUpload('archivo_poder', 'fileNamePoder');
            setupFileUpload('archivo_autorizacion', 'fileNameAutorizacion');

            // Prevenir doble envío
            const form = document.getElementById('estadoCuentaForm');
            const submitBtn = form ? form.querySelector('button[type="submit"]') : null;
            if (form && submitBtn) {
                form.addEventListener('submit', function() {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Enviando...';
                    submitBtn.style.opacity = '0.7';
                });
            }
        });
    </script>

</body>

</html>
