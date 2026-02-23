<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trámites Municipales - Alcaldía La Paz Este</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary-dark: #02042a; --primary-navy: #191b53; --primary-blue: #195fd3; --primary-gray: #2c3e50; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body 
        { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-navy) 50%, var(--primary-dark) 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }

        .container { width: 100%; max-width: 900px; }

        .header { text-align: center; margin-bottom: 30px; display: flex; flex-direction: column; align-items: center; }

        .logo { width: 180px; height: auto; margin-bottom: 15px; filter: drop-shadow(0 4px 6px rgba(0,0,0,0.3)); }

        .header h1 { color: #ffffff; font-size: 2rem; font-weight: 700; text-shadow: 0 2px 4px rgba(0,0,0,0.3); margin-bottom: 5px; }

        .btn-nav { display: inline-flex; align-items: center; justify-content: center; background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); color: white; padding: 14px 24px; border-radius: 12px; text-decoration: none; font-weight: 500; font-size: 0.95rem; margin-top: 10px; border: 2px solid rgba(255,255,255,0.3); transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(0,0,0,0.2); }

        .btn-nav:hover { background: rgba(255,255,255,0.25); border-color: rgba(255,255,255,0.5); transform: translateY(-2px); }

        .card { background: rgba(255,255,255,0.98); border-radius: 20px; padding: 35px; box-shadow: 0 25px 50px rgba(0,0,0,0.3); backdrop-filter: blur(10px); }

        .success-card { background: white; border-radius: 20px; padding: 60px 40px; text-align: center; box-shadow: 0 25px 50px rgba(0,0,0,0.25); animation: slideUp 0.5s ease-out; }

        @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        .success-title { color: var(--primary-dark); font-size: 1.8rem; font-weight: 700; margin-bottom: 15px; }
        .success-message { color: #64748b; font-size: 1.1rem; line-height: 1.6; margin-bottom: 30px; }
        .alert { padding: 15px 20px; border-radius: 12px; margin-bottom: 25px; display: flex; align-items: center; gap: 12px; }
        .alert-error { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; }
        .alert-error ul { list-style: none; margin: 0; padding: 0; }
        .form-section { margin-bottom: 30px; padding-bottom: 25px; border-bottom: 1px solid #e5e7eb; }
        .form-section:last-of-type { border-bottom: none; margin-bottom: 25px; }
        .form-section-header { margin-bottom: 20px; }
        .form-section-title { font-size: 1rem; font-weight: 600; color: var(--primary-dark); text-transform: uppercase; letter-spacing: 0.5px; }
        .form-group { margin-bottom: 16px; }
        .form-group:last-child { margin-bottom: 0; }
        .form-group label { display: block; color: var(--primary-dark); font-weight: 500; margin-bottom: 8px; font-size: 0.9rem; }
        .form-group label .required { color: #ef4444; }
        .form-control { width: 100%; padding: 14px 18px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 1rem; font-family: inherit; transition: all 0.3s ease; background: #ffffff; }
        .form-control:focus { outline: none; border-color: var(--primary-blue); box-shadow: 0 0 0 4px rgba(25,95,211,0.1); }
        .form-control::placeholder { color: #9ca3af; }
        select.form-control { cursor: pointer; appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; background-size: 20px; padding-right: 45px; }
        .form-hint { font-size: 0.8rem; color: #64748b; margin-top: 6px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        @media (max-width: 500px) { .form-row { grid-template-columns: 1fr; } }
        input[type=number]::-webkit-inner-spin-button, input[type=number]::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
        input[type=number] { -moz-appearance: textfield; }
        /* Category / Type Selectors */
        .categoria-selector { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-bottom: 20px; }
        @media (max-width: 600px) { .categoria-selector { grid-template-columns: 1fr; } }
        .categoria-btn { padding: 20px 16px; border: 2px solid #e5e7eb; border-radius: 14px; background: #ffffff; cursor: pointer; transition: all 0.3s ease; text-align: center; font-weight: 600; color: var(--primary-gray); font-size: 0.9rem; font-family: inherit; }
        .categoria-btn:hover { border-color: var(--primary-blue); background: rgba(25,95,211,0.05); }
        .categoria-btn.active { border-color: var(--primary-blue); background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-navy) 100%); color: white; box-shadow: 0 4px 15px rgba(25,95,211,0.4); }
        .categoria-btn .cat-icon { display: flex; justify-content: center; margin-bottom: 8px; }
        .tipo-selector { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; }
        .tipo-btn { flex: 1; min-width: 140px; padding: 14px 16px; border: 2px solid #e5e7eb; border-radius: 12px; background: #ffffff; cursor: pointer; transition: all 0.3s ease; text-align: center; font-weight: 500; color: var(--primary-gray); font-size: 0.85rem; font-family: inherit; }
        .tipo-btn:hover { border-color: var(--primary-blue); background: rgba(25,95,211,0.05); }
        .tipo-btn.active { border-color: var(--primary-blue); background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-navy) 100%); color: white; box-shadow: 0 4px 12px rgba(25,95,211,0.3); }
        /* File Upload */
        .file-upload { position: relative; border: 2px dashed #cbd5e1; border-radius: 12px; padding: 25px; text-align: center; cursor: pointer; transition: all 0.3s ease; background: #ffffff; }
        .file-upload:hover { border-color: var(--primary-blue); background: rgba(25,95,211,0.05); }
        .file-upload input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
        .file-upload-text { color: var(--primary-gray); font-size: 0.9rem; }
        .file-upload-hint { color: #9ca3af; font-size: 0.8rem; margin-top: 5px; }
        .file-name { margin-top: 8px; padding: 8px 12px; background: var(--primary-blue); color: white; border-radius: 8px; font-size: 0.8rem; display: none; }
        .btn { width: 100%; padding: 16px; border: none; border-radius: 12px; font-size: 1.1rem; font-weight: 600; cursor: pointer; transition: all 0.3s ease; font-family: inherit; }
        .btn-primary { background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-navy) 100%); color: white; box-shadow: 0 4px 15px rgba(25,95,211,0.4); }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(25,95,211,0.5); }
        .btn-primary:active { transform: translateY(0); }
        .footer { text-align: center; margin-top: 25px; color: rgba(255,255,255,0.6); font-size: 0.85rem; }
        .conditional-section { display: none; animation: fadeIn 0.3s ease; }
        .conditional-section.active { display: block; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .files-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
        @media (max-width: 600px) { .files-grid { grid-template-columns: 1fr; } }
        .step-indicator { display: flex; justify-content: center; gap: 8px; margin-bottom: 25px; }
        .step-dot { width: 10px; height: 10px; border-radius: 50%; background: #d1d5db; transition: all 0.3s ease; }
        .step-dot.active { background: var(--primary-blue); transform: scale(1.2); }
        .step-dot.completed { background: #10b981; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <img src="{{ asset('lpe-blanco.png') }}" alt="Alcaldía La Paz Este" class="logo">
        <h1>Trámites Municipales en Línea</h1>
        @if(!session('success'))
            <p style="color: rgba(255,255,255,0.8); margin-top: 8px;">Seleccione el tipo de trámite y complete el formulario</p>
            <a href="{{ route('landing') }}" class="btn-nav" style="margin-top: 15px;">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin-right: 8px;"><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M11 17l-5-5m0 0l5-5m-5 5h12'/></svg>
                Volver a la página principal
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="success-card">
            <h2 class="success-title">¡Trámite Recibido Exitosamente!</h2>
            <div class="success-message">
                <p style="font-size: 1.1rem; color: #1e293b; margin-bottom: 10px;">{{ session('success') }}</p>
                <p style="font-size: 0.95rem; color: #64748b;">Recibirá un correo electrónico con los detalles y código de seguimiento de su trámite.</p>
            </div>
            <a href="{{ route('tramites.create') }}" class="btn btn-primary" style="text-decoration: none; display: inline-block; max-width: 300px;">Realizar Nuevo Trámite</a>
        </div>
    @else
        <div class="card">
            @if($errors->any())
                <div class="alert alert-error">
                    <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            <form method="POST" action="{{ route('tramites.store') }}" enctype="multipart/form-data" id="tramiteForm">
                @csrf

                {{-- PASO 1: Categoría --}}
                <div class="form-section">
                    <div class="form-section-header">
                        <h2 class="form-section-title">Paso 1 — Seleccione la Categoría</h2>
                    </div>
                    <div class="step-indicator">
                        <span class="step-dot active" id="step1"></span>
                        <span class="step-dot" id="step2"></span>
                        <span class="step-dot" id="step3"></span>
                    </div>
                    
                    <div class="categoria-selector">
                        <button type="button" class="categoria-btn" data-cat="catastro" onclick="selectCategoria('catastro')">
                            <div class="cat-icon"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></div>
                            Catastro
                        </button>
                        <button type="button" class="categoria-btn" data-cat="licencias" onclick="selectCategoria('licencias')">
                            <div class="cat-icon"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4"/><path d="M21 12c0 4.97-4.03 9-9 9s-9-4.03-9-9 4.03-9 9-9c1.5 0 2.91.37 4.15 1.02"/><path d="M22 4L12 14.01l-3-3"/></svg></div>
                            Licencias
                        </button>
                        <button type="button" class="categoria-btn" data-cat="permisos" onclick="selectCategoria('permisos')">
                            <div class="cat-icon"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div>
                            Permisos
                        </button>
                    </div>
                </div>

                {{-- PASO 2: Tipo específico --}}
                <div id="seccionTipos" class="conditional-section">
                    <div class="form-section">
                        <div class="form-section-header">
                            <h2 class="form-section-title">Paso 2 — Seleccione el Tipo de Trámite</h2>
                        </div>
                        {{-- Tipos Catastro --}}
                        <div id="tipos_catastro" class="tipo-selector conditional-section">
                            <button type="button" class="tipo-btn" onclick="selectTipo('acta_catastral')">Acta Catastral</button>
                            <button type="button" class="tipo-btn" onclick="selectTipo('constancia_no_jurisdiccion')">Constancia de No Jurisdicción</button>
                        </div>
                        {{-- Tipos Licencias --}}
                        <div id="tipos_licencias" class="tipo-selector conditional-section">
                            <button type="button" class="tipo-btn" onclick="selectTipo('licencia_funcionamiento')">Funcionamiento de Empresas</button>
                            <button type="button" class="tipo-btn" onclick="selectTipo('licencia_bebidas')">Bebidas Alcohólicas</button>
                            <button type="button" class="tipo-btn" onclick="selectTipo('licencia_tragamonedas')">Máquinas Tragamonedas</button>
                        </div>
                        {{-- Tipos Permisos --}}
                        <div id="tipos_permisos" class="tipo-selector conditional-section">
                            <button type="button" class="tipo-btn" onclick="selectTipo('permiso_vallas')">Vallas Publicitarias</button>
                            <button type="button" class="tipo-btn" onclick="selectTipo('permiso_postes')">Postes y Fibra Óptica</button>
                        </div>
                    </div>
                </div>
                <input type="hidden" name="tipo" id="tipoInput" value="{{ old('tipo') }}">

                {{-- PASO 3: Formulario Dinámico --}}
                <div id="seccionFormulario" class="conditional-section">

                    {{-- Campos Comunes --}}
                    <div class="form-section">
                        <div class="form-section-header"><h2 class="form-section-title">Datos del Solicitante</h2></div>
                        <div class="form-group">
                            <label for="nombre_solicitante">Nombre del Solicitante / Propietario <span class="required">*</span></label>
                            <input type="text" id="nombre_solicitante" name="nombre_solicitante" class="form-control" placeholder="Ingrese el nombre completo" value="{{ old('nombre_solicitante') }}" required>
                        </div>
                        <div class="form-group">
                            <label for="correo">Correo Electrónico <span class="required">*</span></label>
                            <input type="email" id="correo" name="correo" class="form-control" placeholder="ejemplo@correo.com" value="{{ old('correo') }}" required>
                        </div>
                        <div class="form-group">
                            <label for="correo_confirmation">Confirmar Correo Electrónico <span class="required">*</span></label>
                            <input type="email" id="correo_confirmation" name="correo_confirmation" class="form-control" placeholder="Repita su correo" required autocomplete="off">
                            <div class="form-hint">Escriba de nuevo su correo para evitar errores</div>
                            @error('correo_confirmation')
                                <div style="color:#ef4444;font-size:0.82rem;margin-top:4px;">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="distrito">Distrito <span class="required">*</span></label>
                            <select id="distrito" name="distrito" class="form-control" required>
                                <option value="">Seleccione un distrito</option>
                                <option value="San Rafael Obrajuelo" {{ old('distrito') == 'San Rafael Obrajuelo' ? 'selected' : '' }}>San Rafael Obrajuelo</option>
                                <option value="San Juan Nonualco" {{ old('distrito') == 'San Juan Nonualco' ? 'selected' : '' }}>San Juan Nonualco</option>
                                <option value="Zacatecoluca" {{ old('distrito') == 'Zacatecoluca' ? 'selected' : '' }}>Zacatecoluca</option>
                            </select>
                        </div>
                    </div>

                    {{-- Campos Catastro (acta_catastral, constancia_no_jurisdiccion) --}}
                    <div id="campos_catastro" class="conditional-section">
                        <div class="form-section">
                            <div class="form-section-header"><h2 class="form-section-title">Datos de Identificación</h2></div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="nit_dui_cat">NIT / DUI <span class="required">*</span></label>
                                    <input type="text" id="nit_dui_cat" name="nit_dui" class="form-control campo-catastro" placeholder="0000-000000-000-0" value="{{ old('nit_dui') }}" required>
                                    <div class="form-hint">Ingrese su NIT o DUI</div>
                                </div>
                            </div>
                        </div>
                        <div class="form-section">
                            <div class="form-section-header"><h2 class="form-section-title">Datos del Inmueble</h2></div>
                            <div class="form-group">
                                <label for="direccion_cat">Dirección del Inmueble <span class="required">*</span></label>
                                <input type="text" id="direccion_cat" name="direccion" class="form-control campo-catastro" placeholder="Ingrese la dirección completa del inmueble" value="{{ old('direccion') }}" required>
                            </div>
                            <div class="form-group">
                                <label for="matricula_cat">Matrícula del Inmueble <span class="required">*</span></label>
                                <input type="text" id="matricula_cat" name="matricula_inmueble" class="form-control campo-catastro" placeholder="Ingrese la matrícula" value="{{ old('matricula_inmueble') }}" required>
                            </div>
                        </div>
                        <div class="form-section">
                            <div class="form-section-header"><h2 class="form-section-title">Documentos Requeridos</h2></div>
                            <div class="files-grid">
                                <div class="form-group">
                                    <label>Copia de DUI (PDF) <span class="required">*</span></label>
                                    <div class="file-upload"><input type="file" name="archivo_dui" accept="application/pdf" class="campo-catastro" required><div class="file-upload-text">Clic para subir DUI</div><div class="file-upload-hint">PDF — Máximo 5MB</div><div class="file-name"></div></div>
                                </div>
                                <div class="form-group">
                                    <label>Copia de Escritura (PDF) <span class="required">*</span></label>
                                    <div class="file-upload"><input type="file" name="archivo_escritura" accept="application/pdf" class="campo-catastro" required><div class="file-upload-text">Clic para subir Escritura</div><div class="file-upload-hint">PDF — Máximo 5MB</div><div class="file-name"></div></div>
                                </div>
                            </div>
                            {{-- Solvencia Municipal solo para Constancia de No Jurisdicción --}}
                            <div id="campo_solvencia_constancia" class="conditional-section" style="margin-top: 15px;">
                                <div class="form-group">
                                    <label>Solvencia Municipal del municipio donde está calificado (PDF) <span class="required">*</span></label>
                                    <div class="file-upload"><input type="file" name="archivo_solvencia_municipal" accept="application/pdf"><div class="file-upload-text">Clic para subir Solvencia Municipal</div><div class="file-upload-hint">PDF — Máximo 5MB</div><div class="file-name"></div></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Campos Licencias/Permisos (base declaraciones) --}}
                    <div id="campos_empresa" class="conditional-section">
                        <div class="form-section">
                            <div class="form-section-header"><h2 class="form-section-title">Datos Empresariales</h2></div>
                            <div class="form-group">
                                <label for="razon_social">Razón Social <span class="required">*</span></label>
                                <input type="text" id="razon_social" name="razon_social" class="form-control campo-empresa" placeholder="Razón social registrada" value="{{ old('razon_social') }}">
                            </div>
                            <div class="form-group">
                                <label for="nombre_comercial">Nombre Comercial</label>
                                <input type="text" id="nombre_comercial" name="nombre_comercial" class="form-control" placeholder="Si aplica" value="{{ old('nombre_comercial') }}">
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="nit_dui">NIT / DUI <span class="required">*</span></label>
                                    <input type="text" id="nit_dui" name="nit_dui" class="form-control campo-empresa" placeholder="0000-000000-000-0" value="{{ old('nit_dui') }}">
                                    <div class="form-hint">Ingrese solo números, el formato se aplica automáticamente</div>
                                </div>
                                <div class="form-group">
                                    <label for="nrc">NRC</label>
                                    <input type="text" id="nrc" name="nrc" class="form-control" placeholder="Si aplica" value="{{ old('nrc') }}"
                                        inputmode="numeric" pattern="[0-9]*" maxlength="15"
                                        oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="direccion_emp">Dirección del Establecimiento <span class="required">*</span></label>
                                <input type="text" id="direccion_emp" name="direccion" class="form-control campo-empresa" placeholder="Dirección completa" value="{{ old('direccion') }}">
                            </div>
                        </div>

                        {{-- Actividad Económica (solo licencia_funcionamiento) --}}
                        <div id="campo_actividad" class="conditional-section">
                            <div class="form-section">
                                <div class="form-section-header"><h2 class="form-section-title">Actividad Económica</h2></div>
                                <div class="form-group">
                                    <label for="actividad_economica">Actividad Económica <span class="required">*</span></label>
                                    <input type="text" id="actividad_economica" name="actividad_economica" class="form-control" placeholder="Describa la actividad económica" value="{{ old('actividad_economica') }}">
                                </div>
                            </div>
                        </div>

                        {{-- Archivos Licencia Funcionamiento --}}
                        <div id="archivos_funcionamiento" class="conditional-section">
                            <div class="form-section">
                                <div class="form-section-header"><h2 class="form-section-title">Documentos Requeridos</h2></div>
                                <div class="files-grid">
                                    <div class="form-group">
                                        <label>Copia de DUI / NIT (PDF) <span class="required">*</span></label>
                                        <div class="file-upload"><input type="file" name="archivo_dui" accept="application/pdf"><div class="file-upload-text">Clic para subir DUI</div><div class="file-upload-hint">PDF — Máximo 5MB</div><div class="file-name"></div></div>
                                    </div>
                                    <div class="form-group">
                                        <label>NRC (PDF, si aplica)</label>
                                        <div class="file-upload"><input type="file" name="archivo_nrc" accept="application/pdf"><div class="file-upload-text">Clic para subir NRC</div><div class="file-upload-hint">PDF — Máximo 5MB</div><div class="file-name"></div></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Archivos Licencia Bebidas / Tragamonedas --}}
                        <div id="archivos_bebidas" class="conditional-section">
                            <div class="form-section">
                                <div class="form-section-header"><h2 class="form-section-title">Documentos Requeridos</h2></div>
                                <div class="files-grid">
                                    <div class="form-group">
                                        <label>Solvencia Policial (PDF) <span class="required">*</span></label>
                                        <div class="file-upload"><input type="file" name="archivo_solvencia_policial" accept="application/pdf"><div class="file-upload-text">Clic para subir</div><div class="file-upload-hint">PDF — Máximo 5MB</div><div class="file-name"></div></div>
                                    </div>
                                    <div class="form-group">
                                        <label>Antecedentes Penales (PDF) <span class="required">*</span></label>
                                        <div class="file-upload"><input type="file" name="archivo_antecedentes_penales" accept="application/pdf"><div class="file-upload-text">Clic para subir</div><div class="file-upload-hint">PDF — Máximo 5MB</div><div class="file-name"></div></div>
                                    </div>
                                    <div class="form-group">
                                        <label>Solicitud al Consejo Municipal (PDF) <span class="required">*</span></label>
                                        <div class="file-upload"><input type="file" name="archivo_solicitud_consejo" accept="application/pdf"><div class="file-upload-text">Clic para subir</div><div class="file-upload-hint">PDF — Máximo 5MB</div><div class="file-name"></div></div>
                                    </div>
                                    <div class="form-group">
                                        <label>Solvencia Municipal (PDF) <span class="required">*</span></label>
                                        <div class="file-upload"><input type="file" name="archivo_solvencia_municipal" accept="application/pdf"><div class="file-upload-text">Clic para subir</div><div class="file-upload-hint">PDF — Máximo 5MB</div><div class="file-name"></div></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Campos extra Vallas Publicitarias --}}
                        <div id="campos_vallas" class="conditional-section">
                            <div class="form-section">
                                <div class="form-section-header"><h2 class="form-section-title">Datos de la Valla Publicitaria</h2></div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="alto">Alto (metros) <span class="required">*</span></label>
                                        <input type="number" id="alto" name="alto" class="form-control" step="0.01" min="0.01" placeholder="Ej: 3.50" value="{{ old('alto') }}">
                                    </div>
                                    <div class="form-group">
                                        <label for="ancho">Ancho (metros) <span class="required">*</span></label>
                                        <input type="number" id="ancho" name="ancho" class="form-control" step="0.01" min="0.01" placeholder="Ej: 5.00" value="{{ old('ancho') }}">
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="metros_cuadrados">Metros Cuadrados <span class="required">*</span></label>
                                        <input type="number" id="metros_cuadrados" name="metros_cuadrados" class="form-control" step="0.01" min="0.01" placeholder="Ej: 17.50" value="{{ old('metros_cuadrados') }}">
                                    </div>
                                    <div class="form-group">
                                        <label for="cantidad_caras">Cantidad de Caras <span class="required">*</span></label>
                                        <input type="number" id="cantidad_caras" name="cantidad_caras" class="form-control" min="1" placeholder="Ej: 2" value="{{ old('cantidad_caras') }}">
                                    </div>
                                </div>
                                <div class="form-group" style="margin-top: 15px;">
                                    <label>Fotomontaje del Elemento Publicitario (PDF) <span class="required">*</span></label>
                                    <div class="file-upload"><input type="file" name="archivo_fotomontaje" accept="application/pdf"><div class="file-upload-text">Clic para subir Fotomontaje</div><div class="file-upload-hint">PDF — Máximo 5MB</div><div class="file-name"></div></div>
                                </div>
                            </div>
                        </div>

                        {{-- Campos extra Postes / Fibra Óptica --}}
                        <div id="campos_postes" class="conditional-section">
                            <div class="form-section">
                                <div class="form-section-header"><h2 class="form-section-title">Datos de la Instalación</h2></div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="cantidad_postes">Cantidad de Postes</label>
                                        <input type="number" id="cantidad_postes" name="cantidad_postes" class="form-control" min="1" placeholder="Ej: 10" value="{{ old('cantidad_postes') }}">
                                        <div class="form-hint">Opcional si indica metros lineales</div>
                                    </div>
                                    <div class="form-group">
                                        <label for="metros_lineales_cable">Metros Lineales de Cable de Fibra Óptica</label>
                                        <input type="number" id="metros_lineales_cable" name="metros_lineales_cable" class="form-control" step="0.01" min="0.01" placeholder="Ej: 500" value="{{ old('metros_lineales_cable') }}">
                                        <div class="form-hint">Opcional si indica cantidad de postes</div>
                                    </div>
                                </div>
                                <div class="form-hint" style="margin-top: 8px; color: #f59e0b; font-weight: 500;">⚠️ Debe completar al menos uno de los dos campos anteriores.</div>
                                <div class="form-group" style="margin-top: 15px;">
                                    <label>Plano de la Instalación (PDF) <span class="required">*</span></label>
                                    <div class="file-upload"><input type="file" name="archivo_plano" accept="application/pdf"><div class="file-upload-text">Clic para subir Plano</div><div class="file-upload-hint">PDF — Máximo 5MB</div><div class="file-name"></div></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Enviar Trámite</button>
                </div>
            </form>
        </div>
    @endif

    <div style="text-align: center; margin-top: 20px;">
        <a href="/" style="color: rgba(255, 255, 255, 0.8); text-decoration: none; font-size: 0.95rem;">← Volver a la página principal</a>
    </div>

    <div class="footer">© {{ date('Y') }} Alcaldía La Paz Este - Todos los derechos reservados</div>
</div>

<script>
let currentCategoria = null;
let currentTipo = null;

function selectCategoria(cat) {
    currentCategoria = cat;
    currentTipo = null;
    document.getElementById('tipoInput').value = '';

    // Update category buttons
    document.querySelectorAll('.categoria-btn').forEach(b => b.classList.remove('active'));
    document.querySelector(`[data-cat="${cat}"]`).classList.add('active');

    // Show type selectors
    document.getElementById('seccionTipos').classList.add('active');
    document.querySelectorAll('#seccionTipos .tipo-selector').forEach(s => s.classList.remove('active'));
    document.getElementById('tipos_' + cat).classList.add('active');

    // Reset tipo buttons
    document.querySelectorAll('.tipo-btn').forEach(b => b.classList.remove('active'));

    // Hide form
    document.getElementById('seccionFormulario').classList.remove('active');
    hideAllConditional();

    // Steps
    document.getElementById('step1').className = 'step-dot completed';
    document.getElementById('step2').className = 'step-dot active';
    document.getElementById('step3').className = 'step-dot';
}

function selectTipo(tipo) {
    currentTipo = tipo;
    document.getElementById('tipoInput').value = tipo;

    // Update tipo buttons - find the button by onclick attribute instead of event.target
    document.querySelectorAll('.tipo-btn').forEach(b => b.classList.remove('active'));
    const targetBtn = document.querySelector(`.tipo-btn[onclick*="${tipo}"]`);
    if (targetBtn) targetBtn.classList.add('active');

    // Show form
    document.getElementById('seccionFormulario').classList.add('active');
    hideAllConditional();

    // Show appropriate sections
    const catastroTypes = ['acta_catastral', 'constancia_no_jurisdiccion'];
    const empresaTypes = ['licencia_funcionamiento', 'licencia_bebidas', 'licencia_tragamonedas', 'permiso_vallas', 'permiso_postes'];

    if (catastroTypes.includes(tipo)) {
        show('campos_catastro');
        // Manage solvencia municipal field
        const solvenciaInput = document.querySelector('input[name="archivo_solvencia_municipal"]');
        if (tipo === 'constancia_no_jurisdiccion') {
            show('campo_solvencia_constancia');
            if (solvenciaInput) solvenciaInput.setAttribute('required', 'required');
        } else {
            // For acta_catastral, remove required attribute
            if (solvenciaInput) solvenciaInput.removeAttribute('required');
        }
    }

    if (empresaTypes.includes(tipo)) {
        show('campos_empresa');
        if (tipo === 'licencia_funcionamiento') {
            show('campo_actividad');
            show('archivos_funcionamiento');
        }
        if (tipo === 'licencia_bebidas' || tipo === 'licencia_tragamonedas') {
            show('archivos_bebidas');
        }
        if (tipo === 'permiso_vallas') {
            show('campos_vallas');
        }
        if (tipo === 'permiso_postes') {
            show('campos_postes');
        }
    }

    // Steps
    document.getElementById('step2').className = 'step-dot completed';
    document.getElementById('step3').className = 'step-dot active';

    // Scroll to form
    document.getElementById('seccionFormulario').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function show(id) { 
    const section = document.getElementById(id);
    section.classList.add('active'); 
    // Enable all form inputs in this section
    section.querySelectorAll('input, select, textarea').forEach(input => {
        input.disabled = false;
    });
}

function hideAllConditional() {
    ['campos_catastro', 'campo_solvencia_constancia', 'campos_empresa', 'campo_actividad',
     'archivos_funcionamiento', 'archivos_bebidas', 'campos_vallas', 'campos_postes'
    ].forEach(id => {
        const section = document.getElementById(id);
        section.classList.remove('active');
        // Disable all form inputs in hidden sections to prevent submission
        section.querySelectorAll('input, select, textarea').forEach(input => {
            input.disabled = true;
        });
    });
}

// NIT/DUI mask (applies to both empresa and catastro NIT/DUI fields)
function applyNitMask(inputEl) {
    if (!inputEl) return;
    inputEl.addEventListener('input', function() {
        let v = this.value.replace(/[^\d]/g, ''), f = '';
        if (v.length <= 9) { f = v.length > 8 ? v.substring(0,8)+'-'+v.substring(8,9) : v; }
        else { if(v.length>14) v=v.substring(0,14); if(v.length>0) f+=v.substring(0,4); if(v.length>4) f+='-'+v.substring(4,10); if(v.length>10) f+='-'+v.substring(10,13); if(v.length>13) f+='-'+v.substring(13,14); }
        this.value = f;
    });
}
applyNitMask(document.getElementById('nit_dui'));
applyNitMask(document.getElementById('nit_dui_cat'));

// Auto-calculate m² from alto x ancho
const altoEl = document.getElementById('alto');
const anchoEl = document.getElementById('ancho');
const m2El = document.getElementById('metros_cuadrados');
function calcM2() {
    const a = parseFloat(altoEl.value), b = parseFloat(anchoEl.value);
    if (!isNaN(a) && !isNaN(b) && a > 0 && b > 0) m2El.value = (a * b).toFixed(2);
}
if (altoEl && anchoEl) { altoEl.addEventListener('input', calcM2); anchoEl.addEventListener('input', calcM2); }

// File upload feedback
document.querySelectorAll('.file-upload input[type="file"]').forEach(input => {
    input.addEventListener('change', function() {
        const fn = this.parentElement.querySelector('.file-name');
        if (this.files.length > 0) { fn.textContent = this.files[0].name; fn.style.display = 'block'; }
        else { fn.style.display = 'none'; }
    });
});

// Inicializar + prevenir doble envío
document.addEventListener('DOMContentLoaded', function() {
    let tipo = '{{ old("tipo") }}';
    // Also check URL query parameter (?tipo=acta_catastral)
    if (!tipo) {
        const urlParams = new URLSearchParams(window.location.search);
        tipo = urlParams.get('tipo') || '';
    }
    if (tipo) {
        const catMap = {
            'acta_catastral': 'catastro', 'constancia_no_jurisdiccion': 'catastro',
            'licencia_funcionamiento': 'licencias', 'licencia_bebidas': 'licencias', 'licencia_tragamonedas': 'licencias',
            'permiso_vallas': 'permisos', 'permiso_postes': 'permisos'
        };
        if (catMap[tipo]) {
            selectCategoria(catMap[tipo]);
            selectTipo(tipo);
        }
    }

    // Prevenir doble envío
    const form = document.getElementById('tramiteForm');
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
