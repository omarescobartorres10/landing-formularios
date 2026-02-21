<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subir Comprobante de Pago - Alcaldía La Paz Este</title>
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

        .card-header h1 { color: white; font-size: 1.8rem; font-weight: 700; margin-bottom: 10px; }
        .card-header p { color: rgba(255, 255, 255, 0.8); font-size: 0.9rem; }

        .card-body { padding: 40px 30px; }

        .alert { padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-size: 0.9rem; }
        .alert-error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
        .alert-info { background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; }

        .form-group { margin-bottom: 25px; }
        .form-group label { display: block; color: var(--primary-dark); font-weight: 500; margin-bottom: 10px; font-size: 0.9rem; }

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

        .form-control:focus { outline: none; border-color: var(--primary-blue); box-shadow: 0 0 0 4px rgba(25, 95, 211, 0.1); }
        .form-control::placeholder { color: #9ca3af; }

        .file-upload {
            border: 2px dashed #d1d5db;
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
            position: relative;
        }

        .file-upload:hover { border-color: var(--primary-blue); background: #f8fafc; }

        .file-upload input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
        }

        .file-upload .upload-icon { font-size: 2rem; margin-bottom: 10px; }
        .file-upload .upload-text { color: #64748b; font-size: 0.9rem; }
        .file-upload .upload-text strong { color: var(--primary-blue); }
        .file-upload .upload-hint { color: #94a3b8; font-size: 0.8rem; margin-top: 8px; }

        .file-name {
            margin-top: 10px;
            padding: 8px 12px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            color: #166534;
            font-size: 0.85rem;
            display: none;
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

        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(25, 95, 211, 0.4); }
        .btn-primary:active { transform: translateY(0); }

        .help-text { font-size: 0.85rem; color: #64748b; margin-top: 8px; }

        .back-link { text-align: center; margin-top: 25px; }
        .back-link a { color: var(--primary-blue); text-decoration: none; font-size: 0.9rem; }
        .back-link a:hover { text-decoration: underline; }

        @media (max-width: 600px) { .card-body { padding: 30px 20px; } }
    </style>
</head>

<body>
    <div class="tracking-card">
        <div class="card-header">
            <h1>📄 Subir Comprobante de Pago</h1>
            <p>Adjunte el comprobante de pago de su trámite, declaración o estado de cuenta</p>
        </div>

        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="alert alert-info">
                ℹ️ Suba su comprobante de pago una vez que su solicitud haya sido <strong>completada/aprobada</strong> por el equipo administrativo.
            </div>

            <form method="POST" action="{{ route('comprobante-pago.upload') }}" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label for="nit_dui">NIT/DUI</label>
                    <input type="text" id="nit_dui" name="nit_dui" class="form-control"
                        placeholder="Ej: 0614-250896-101-2" value="{{ old('nit_dui') }}" required autofocus>
                    <p class="help-text">Ingrese su NIT o DUI tal como lo registró en su solicitud</p>
                </div>

                <div class="form-group">
                    <label for="codigo_seguimiento">Código de Seguimiento</label>
                    <input type="text" id="codigo_seguimiento" name="codigo_seguimiento" class="form-control"
                        placeholder="Ej: DECL-2026-00123, TR-A1B2C3D4, EC-E5F6G7H8" value="{{ old('codigo_seguimiento') }}" required>
                    <p class="help-text">Este código fue enviado a su correo al registrar su solicitud</p>
                </div>

                <div class="form-group">
                    <label>Comprobante de Pago *</label>
                    <div class="file-upload" id="dropZone">
                        <input type="file" name="comprobante" id="comprobante" accept=".pdf,.jpg,.jpeg,.png" required>
                        <div class="upload-icon">📎</div>
                        <div class="upload-text"><strong>Haga clic</strong> o arrastre su archivo aquí</div>
                        <div class="upload-hint">PDF, JPG o PNG — Máximo 5MB</div>
                    </div>
                    <div class="file-name" id="fileName"></div>
                </div>

                <button type="submit" class="btn btn-primary">Enviar Comprobante</button>
            </form>

            <div class="back-link">
                <a href="/">← Volver a la página principal</a>
            </div>
        </div>
    </div>

    <script>
        const fileInput = document.getElementById('comprobante');
        const fileName = document.getElementById('fileName');

        fileInput.addEventListener('change', function() {
            if (this.files.length > 0) {
                fileName.textContent = '✓ ' + this.files[0].name;
                fileName.style.display = 'block';
            } else {
                fileName.style.display = 'none';
            }
        });
    </script>
</body>
</html>
