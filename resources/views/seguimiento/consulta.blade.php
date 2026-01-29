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
            max-width: 500px;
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

        .card-body {
            padding: 40px 30px;
        }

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

        .form-group {
            margin-bottom: 25px;
        }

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

        .form-control::placeholder {
            color: #9ca3af;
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

        .btn-primary:active {
            transform: translateY(0);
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

        .back-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            .card-body { padding: 30px 20px; }
        }
    </style>
</head>

<body>

    <div class="tracking-card">
        <div class="card-header">
            <h1>Consultar Seguimiento</h1>
            <p>Ingrese sus datos para ver el estado de su declaración</p>
        </div>

        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('seguimiento.verificar') }}">
                @csrf

                <div class="form-group">
                    <label for="nit_dui">NIT/DUI</label>
                    <input type="text" id="nit_dui" name="nit_dui" class="form-control"
                        placeholder="Ej: 0614-250896-101-2" value="{{ old('nit_dui') }}" required autofocus>
                    <p class="help-text">Ingrese su NIT o DUI tal como lo registró en su declaración</p>
                </div>

                <div class="form-group">
                    <label for="codigo_seguimiento">Código de Seguimiento</label>
                    <input type="text" id="codigo_seguimiento" name="codigo_seguimiento" class="form-control"
                        placeholder=" Ej: DECL-2026-00123" value="{{ old('codigo_seguimiento') }}" required>
                    <p class="help-text">Este código fue enviado a su correo al registrar la declaración</p>
                </div>

                <button type="submit" class="btn btn-primary">
                    Consultar Estado
                </button>
            </form>

            <div class="back-link">
                <a href="{{ route('declaracion.create') }}">← Volver al formulario de declaración</a>
            </div>
        </div>
    </div>

</body>
</html>
