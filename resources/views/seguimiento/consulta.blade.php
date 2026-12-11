<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ ($correccion ?? false) ? 'Corrección de procesos' : 'Consultar Seguimiento' }} - Alcaldía La Paz Este</title>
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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            padding: 20px;
        }
    
        .tracking-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            max-width: 520px;
            width: 100%;
        }
    
        .card-header {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-navy) 100%);
            padding: 30px;
            text-align: center;
        }
    
        .card-header h1 {
            color: white;
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
    
        .card-header p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
        }
    
        .card-body { padding: 40px 30px; }
    
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
    
        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .alert-warning {
            background: #fffbeb;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        .alert-info {
            background: #eff6ff;
            color: #1e40af;
            border: 1px solid #bfdbfe;
        }
    
        .form-group { margin-bottom: 25px; }
    
        .form-group label {
            display: block;
            color: var(--primary-dark);
            font-weight: 600;
            margin-bottom: 10px;
            font-size: 0.95rem;
        }
    
        .form-control {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            background: white;
            color: #111827;
        }
    
        .form-control:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 4px rgba(25, 95, 211, 0.1);
        }
    
        .form-control::placeholder {
            color: #94a3b8;
            font-family: 'Inter', sans-serif;
        }
    
        .input-prefix-group {
            display: flex;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            background: white;
        }
    
        .input-prefix-group:focus-within {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 4px rgba(25, 95, 211, 0.1);
        }
    
        .input-prefix-group.disabled {
            background: #f8fafc;
            border-color: #e5e7eb;
        }
    
        .input-prefix {
            background: #f8fafc;
            color: var(--primary-navy);
            font-weight: 700;
            padding: 14px 18px;
            white-space: nowrap;
            font-size: 1rem;
            border-right: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            user-select: none;
            min-width: 78px;
            font-family: 'Inter', sans-serif;
        }
    
        .input-prefix-field {
            flex: 1;
            padding: 14px 18px;
            border: none;
            outline: none;
            font-size: 1rem;
            font-family: 'Inter', sans-serif;
            letter-spacing: normal;
            background: white;
            color: #111827;
            font-weight: 400;
        }
    
        .input-prefix-field::placeholder {
            color: #9ca3af;
            font-family: 'Inter', sans-serif;
        }
    
        .input-prefix-field:disabled {
            background: #f8fafc;
            color: #64748b;
            cursor: not-allowed;
            opacity: 1;
        }
    
        .prefix-hint {
            font-size: 0.85rem;
            color: #64748b;
            margin-top: 8px;
            line-height: 1.6;
        }
    
        .prefix-hint code {
            background: #f3f4f6;
            padding: 2px 6px;
            border-radius: 6px;
            font-weight: 600;
            color: var(--primary-navy);
            font-family: 'Inter', sans-serif;
        }
    
        .btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
        }
    
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-navy) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(25, 95, 211, 0.3);
        }
    
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(25, 95, 211, 0.4);
        }
    
        .help-text {
            font-size: 0.85rem;
            color: #64748b;
            margin-top: 8px;
            line-height: 1.6;
        }
    
        .help-text code {
            background: #f3f4f6;
            padding: 2px 6px;
            border-radius: 6px;
            font-weight: 600;
            color: var(--primary-navy);
            font-family: 'Inter', sans-serif;
        }
    
        .back-link {
            text-align: center;
            margin-top: 25px;
        }
    
        .back-link a {
            color: var(--primary-blue);
            text-decoration: none;
            font-size: 0.9rem;
        }
    
        .back-link a:hover { text-decoration: underline; }
    
        @media (max-width: 600px) {
            .card-body { padding: 25px 18px; }
            .card-header h1 { font-size: 1.4rem; }
        }
    </style>
</head>
<body>
    <div class="tracking-card">
        <div class="card-header">
            <h1>{{ ($correccion ?? false) ? '✏️ Corrección de procesos' : '🔍 Consultar Seguimiento' }}</h1>
            <p>{{ ($correccion ?? false) ? 'Ingrese su código de seguimiento y DUI para continuar con la corrección de su declaración.' : 'Ingrese sus datos para ver el estado de su declaración, trámite o estado de cuenta' }}</p>
        </div>

        <div class="card-body">
            @if($correccion ?? false)
                <div class="alert alert-warning">
                    <strong>Importante:</strong> El proceso de corrección solo se puede realizar una vez y únicamente para declaraciones en estado observado.
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info">{{ session('info') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ ($correccion ?? false) ? route('declaracion.correccion.verificar') : route('seguimiento.verificar') }}" id="seguimientoForm">
                @csrf

                <div class="form-group">
                    <label for="nit_dui">{{ ($correccion ?? false) ? 'DUI' : 'NIT / DUI' }} <span style="color:#ef4444;">*</span></label>
                    <input
                        type="text"
                        id="nit_dui"
                        name="nit_dui"
                        class="form-control"
                        placeholder="{{ ($correccion ?? false) ? '00000000-0' : '0614-250896-101-2  ó  00000000-7' }}"
                        value="{{ old('nit_dui') }}"
                        required
                        autofocus
                        autocomplete="off"
                        maxlength="17"
                        style="font-family: monospace; letter-spacing: 0.05em;"
                    >
                    <p class="help-text">
                        Formato NIT: <code>0000-000000-000-0</code> &nbsp;|&nbsp; Formato DUI: <code>00000000-0</code>
                    </p>
                </div>

                @if($correccion ?? false)
                    <input type="hidden" id="tipo_seguimiento" value="DECL">
                @else
                <div class="form-group">
                    <label for="tipo_seguimiento">Tipo de Consulta <span style="color:#ef4444;">*</span></label>
                    <select
                        id="tipo_seguimiento"
                        class="form-control"
                        required
                    >
                        <option value="">Seleccione una opción</option>
                        <option value="DECL">DECLARACION DE IMPUESTO MUNICIPAL</option>
                        <option value="EC">ESTADO DE CUENTA</option>
                        <option value="TR">TRAMITES DE CONSTANCIAS O LICENCIAS</option>
                    </select>
                </div>
                @endif

                @if($correccion ?? false)
                    <div class="form-group">
                        <label for="codigo_seguimiento">Código de Seguimiento <span style="color:#ef4444;">*</span></label>
                        <input
                            type="text"
                            id="codigo_seguimiento"
                            name="codigo_seguimiento"
                            class="form-control"
                            placeholder="DECL-{{ now()->year }}-00002"
                            value="{{ old('codigo_seguimiento') }}"
                            required
                            autocomplete="off"
                            maxlength="30"
                            style="font-family: monospace; letter-spacing: 0.05em;"
                        >
                        <p class="help-text">Ingrese el código completo, incluyendo el prefijo DECL-.</p>
                    </div>
                @else
                    <div class="form-group">
                        <label>Código de Seguimiento <span style="color:#ef4444;">*</span></label>
                        <div class="input-prefix-group disabled" id="codigoGroup">
                            <span class="input-prefix" id="prefixDisplay">---</span>
                            <input
                                type="text"
                                id="codigo_correlativo"
                                class="input-prefix-field"
                                placeholder="Seleccione primero el tipo de consulta"
                                autocomplete="off"
                                maxlength="30"
                                disabled
                            >
                        </div>

                        <input type="hidden" name="codigo_seguimiento" id="codigo_seguimiento">

                        <p class="prefix-hint" id="codigoHint">
                            Seleccione primero el tipo de consulta para habilitar el código de seguimiento.
                        </p>
                    </div>
                @endif

                <button type="submit" class="btn btn-primary">
                    {{ ($correccion ?? false) ? 'Continuar con la corrección' : '🔍 Consultar Estado' }}
                </button>
            </form>

            <div class="back-link">
                <a href="/">← Volver a la página principal</a>
            </div>
        </div>
    </div>

    <script>
        const nitDuiInput    = document.getElementById('nit_dui');
        const tipoSelect     = document.getElementById('tipo_seguimiento');
        const codigoGroup    = document.getElementById('codigoGroup');
        const codigoInput    = document.getElementById('codigo_correlativo');
        const codigoHidden   = document.getElementById('codigo_seguimiento');
        const prefixDisplay  = document.getElementById('prefixDisplay');
        const codigoHint     = document.getElementById('codigoHint');
        const seguimientoForm = document.getElementById('seguimientoForm');

        const trackingConfig = {
            DECL: {
                prefix: 'DECL-',
                placeholder: '{{ now()->year }}-00123',
                hint: 'Ejemplo: <code>DECL-{{ now()->year }}-00123</code>'
            },
            EC: {
                prefix: 'EC-',
                placeholder: '159655B1',
                hint: 'Ejemplo: <code>EC-159655B1</code>'
            },
            TR: {
                prefix: 'TR-',
                placeholder: '17B5137A',
                hint: 'Ejemplo: <code>TR-17B5137A</code>'
            }
        };

        function formatNitDui(value) {
            let digits = value.replace(/\D/g, '');

            if (digits.length > 14) {
                digits = digits.substring(0, 14);
            }

            if (digits.length <= 9) {
                if (digits.length <= 8) {
                    return digits;
                }
                return digits.substring(0, 8) + '-' + digits.substring(8, 9);
            }

            let formatted = '';

            if (digits.length > 0) {
                formatted += digits.substring(0, 4);
            }
            if (digits.length > 4) {
                formatted += '-' + digits.substring(4, 10);
            }
            if (digits.length > 10) {
                formatted += '-' + digits.substring(10, 13);
            }
            if (digits.length > 13) {
                formatted += '-' + digits.substring(13, 14);
            }

            return formatted;
        }

        if (nitDuiInput) {
            nitDuiInput.addEventListener('input', function () {
                this.value = formatNitDui(this.value);
            });

            window.addEventListener('load', function () {
                nitDuiInput.value = formatNitDui(nitDuiInput.value);
            });
        }

        function applyTrackingType(type) {
            const config = trackingConfig[type];

            if (!config) {
                prefixDisplay.textContent = '---';
                codigoInput.value = '';
                codigoInput.placeholder = 'Seleccione primero el tipo de consulta';
                codigoInput.disabled = true;
                codigoGroup.classList.add('disabled');
                codigoHidden.value = '';
                codigoHint.innerHTML = 'Seleccione primero el tipo de consulta para habilitar el código de seguimiento.';
                return;
            }

            prefixDisplay.textContent = config.prefix;
            codigoInput.disabled = false;
            codigoGroup.classList.remove('disabled');
            codigoInput.placeholder = config.placeholder;
            codigoHint.innerHTML = 'Ingrese solo el correlativo. ' + config.hint;
        }

        @if($correccion ?? false)
        seguimientoForm.addEventListener('submit', function () {
            codigoHidden.value = codigoHidden.value.trim().toUpperCase();
        });
        @else
        tipoSelect.addEventListener('change', function () {
            codigoInput.value = '';
            codigoHidden.value = '';
            applyTrackingType(this.value);

            if (this.value) {
                codigoInput.focus();
            }
        });

        seguimientoForm.addEventListener('submit', function (e) {
            const tipo = tipoSelect.value;
            const rawVal = codigoInput.value.trim();

            if (!tipo) {
                e.preventDefault();
                tipoSelect.focus();
                return;
            }

            if (!rawVal) {
                e.preventDefault();
                codigoInput.focus();
                return;
            }

            const config = trackingConfig[tipo];
            codigoHidden.value = config.prefix + rawVal.toUpperCase();
        });

        @if(old('codigo_seguimiento'))
        (function () {
            const oldVal = '{{ old("codigo_seguimiento") }}'.toUpperCase();

            let detectedType = '';
            let detectedPrefix = '';
            let detectedValue = '';

            if (oldVal.startsWith('DECL-')) {
                detectedType = 'DECL';
                detectedPrefix = 'DECL-';
            } else if (oldVal.startsWith('EC-')) {
                detectedType = 'EC';
                detectedPrefix = 'EC-';
            } else if (oldVal.startsWith('TR-')) {
                detectedType = 'TR';
                detectedPrefix = 'TR-';
            }

            if (detectedType) {
                tipoSelect.value = detectedType;
                applyTrackingType(detectedType);
                detectedValue = oldVal.substring(detectedPrefix.length);
                codigoInput.value = detectedValue;
                codigoHidden.value = oldVal;
            }
        })();
        @endif
        @endif
    </script>
</body>
</html>