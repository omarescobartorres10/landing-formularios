<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar Seguimiento - Alcaldía La Paz Este</title>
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

        .form-group { margin-bottom: 25px; }

        .form-group label {
            display: block;
            color: var(--primary-dark);
            font-weight: 500;
            margin-bottom: 10px;
            font-size: 0.9rem;
        }

        .form-control {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.3s ease;
            background: white;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 4px rgba(25, 95, 211, 0.1);
        }

        .form-control::placeholder { color: #9ca3af; }

        /* Grupo de input con prefijo fijo (Obs #9) */
        .input-prefix-group {
            display: flex;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .input-prefix-group:focus-within {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 4px rgba(25, 95, 211, 0.1);
        }
        .input-prefix {
            background: #f1f5f9;
            color: var(--primary-navy);
            font-weight: 700;
            padding: 14px 16px;
            white-space: nowrap;
            font-size: 0.95rem;
            border-right: 2px solid #e5e7eb;
            display: flex;
            align-items: center;
            user-select: none;
            min-width: 70px;
            justify-content: center;
        }
        .input-prefix-field {
            flex: 1;
            padding: 14px 16px;
            border: none;
            outline: none;
            font-size: 1rem;
            font-family: monospace;
            letter-spacing: 0.03em;
            background: white;
            color: #111;
        }
        .prefix-hint {
            font-size: 0.8rem;
            color: #6b7280;
            margin-top: 6px;
            line-height: 1.6;
        }
        .prefix-hint code {
            background: #f3f4f6;
            padding: 1px 5px;
            border-radius: 4px;
            font-weight: 600;
            color: var(--primary-navy);
        }

        .btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: inherit;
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
            <h1>🔍 Consultar Seguimiento</h1>
            <p>Ingrese sus datos para ver el estado de su declaración, trámite o estado de cuenta</p>
        </div>

        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('seguimiento.verificar') }}" id="seguimientoForm">
                @csrf

                {{-- NIT/DUI con indicación de formato (Obs #9) --}}
                <div class="form-group">
                    <label for="nit_dui">NIT / DUI <span style="color:#ef4444;">*</span></label>
                    <input
                        type="text"
                        id="nit_dui"
                        name="nit_dui"
                        class="form-control"
                        placeholder="0614-250896-101-2  ó  00000000-7"
                        value="{{ old('nit_dui') }}"
                        required
                        autofocus
                        autocomplete="off"
                        maxlength="20"
                        style="font-family: monospace; letter-spacing: 0.05em;"
                    >
                    <p class="help-text">
                        Formato NIT: <code>0000-000000-000-0</code> &nbsp;|&nbsp; Formato DUI: <code>00000000-0</code>
                    </p>
                </div>

                {{-- Código de seguimiento con prefijo visible (Obs #9) --}}
                <div class="form-group">
                    <label>Código de Seguimiento <span style="color:#ef4444;">*</span></label>
                    <div class="input-prefix-group">
                        <span class="input-prefix" id="prefixDisplay">DECL-</span>
                        <input
                            type="text"
                            id="codigo_correlativo"
                            class="input-prefix-field"
                            placeholder="2026-00093"
                            autocomplete="off"
                            maxlength="30"
                        >
                    </div>
                    {{-- Campo oculto que se envía al servidor --}}
                    <input type="hidden" name="codigo_seguimiento" id="codigo_seguimiento">
                    <p class="prefix-hint">
                        Ingrese solo el número correlativo, ej: <code>2026-00093</code>. El prefijo se agrega automáticamente.<br>
                        También puede ingresar el código completo: <code>DECL-2026-00093</code>, <code>TR-XXXXXXXX</code>, <code>EC-XXXXXXXX</code>
                    </p>
                </div>

                <button type="submit" class="btn btn-primary">
                    🔍 Consultar Estado
                </button>
            </form>

            <div class="back-link">
                <a href="/">← Volver a la página principal</a>
            </div>
        </div>
    </div>

    <script>
        const codigoInput   = document.getElementById('codigo_correlativo');
        const codigoHidden  = document.getElementById('codigo_seguimiento');
        const prefixDisplay = document.getElementById('prefixDisplay');
        const nitDuiInput   = document.getElementById('nit_dui');

        // Restringir NIT/DUI solo a números y guiones
        if (nitDuiInput) {
            nitDuiInput.addEventListener('input', function() {
                this.value = this.value.replace(/[^0-9\-]/g, '');
            });
        }

        const prefixes      = ['DECL-', 'TR-', 'EC-'];
        const defaultPrefix = 'DECL-';

        /** Detecta si el usuario está escribiendo un código con prefijo propio */
        function detectPrefix(val) {
            const upper = val.toUpperCase();
            for (const p of prefixes) {
                if (upper.startsWith(p)) {
                    prefixDisplay.textContent = p;
                    return p;
                }
            }
            prefixDisplay.textContent = defaultPrefix;
            return defaultPrefix;
        }

        codigoInput.addEventListener('input', function () {
            detectPrefix(this.value);
        });

        document.getElementById('seguimientoForm').addEventListener('submit', function (e) {
            const rawVal = codigoInput.value.trim();
            const upper  = rawVal.toUpperCase();

            const hasPrefixAlready = prefixes.some(p => upper.startsWith(p));
            const fullCode = hasPrefixAlready ? rawVal : (prefixDisplay.textContent + rawVal);

            codigoHidden.value = fullCode;

            if (!rawVal) {
                e.preventDefault();
                codigoInput.focus();
            }
        });

        // Restaurar estado si hay old() value
        @if(old('codigo_seguimiento'))
        (function () {
            const oldVal = '{{ old("codigo_seguimiento") }}';
            const prefix = prefixes.find(p => oldVal.toUpperCase().startsWith(p)) || defaultPrefix;
            prefixDisplay.textContent = prefix;
            codigoInput.value         = oldVal.substring(prefix.length);
            codigoHidden.value        = oldVal;
        })();
        @endif
    </script>
</body>
</html>
