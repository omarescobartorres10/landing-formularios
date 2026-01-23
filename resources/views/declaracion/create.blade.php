<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Declaración de Activos</title>
</head>
<body>

<h2>Declaración de Activos</h2>

@if(session('success'))
    <p style="color:green;">
        {{ session('success') }}
    </p>
@endif

@if($errors->any())
    <ul style="color:red;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="/declaracion" enctype="multipart/form-data">
    @csrf

    <p>
        <input type="text" name="nombre_contribuyente" placeholder="Nombre del contribuyente" value="{{ old('nombre_contribuyente') }}" required>
    </p>

    <p>
        <input type="text" name="direccion_establecimiento" placeholder="Dirección del establecimiento" value="{{ old('direccion_establecimiento') }}" required>
    </p>

    <p>
        <input type="text" name="nit_dui" placeholder="NIT / DUI" value="{{ old('nit_dui') }}" required>
    </p>

    <p>
        <input type="text" name="nrc" placeholder="NRC" value="{{ old('nrc') }}" required>
    </p>

    <p>
        <input type="number" name="anio" placeholder="Año que declara" value="{{ old('anio') }}" required>
    </p>

    <p>
        <input type="number" step="0.01" name="monto_activo" placeholder="Monto de activo declarado" value="{{ old('monto_activo') }}" required>
    </p>

    <p>
        <input type="email" name="correo" placeholder="Correo para notificaciones" value="{{ old('correo') }}" required>
    </p>

    <p>
        <input type="file" name="archivo_pdf" accept="application/pdf" required>
    </p>

    <button type="submit">Enviar Declaración</button>
</form>

</body>
</html>
