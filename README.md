# Declaraciones

Aplicación en Laravel para el formulario de declaraciones.

## Requisitos

- PHP 8.1 o superior
- Composer
- MySQL o MariaDB
- Node.js y npm (solo si quieres compilar los assets de Vite)

## Instalación

1. Clonar el repositorio:

   ```bash path=null start=null
   git clone https://github.com/omarescobartorres10/landing-formularios.git
   cd landing-formularios
   ```

2. Instalar dependencias de PHP:

   ```bash path=null start=null
   composer install
   ```

3. Instalar dependencias de Node (opcional, para assets):

   ```bash path=null start=null
   npm install
   ```

4. Crear el archivo de entorno:

   ```bash path=null start=null
   cp .env.example .env   # en Windows puedes copiarlo a mano
   ```

5. Generar la clave de la aplicación:

   ```bash path=null start=null
   php artisan key:generate
   ```

6. Configurar la base de datos en `.env` (nombre de BD, usuario y contraseña) y luego ejecutar las migraciones:

   ```bash path=null start=null
   php artisan migrate
   ```

7. (Opcional) Importar datos iniciales desde `declaraciones.sql` si lo necesitas, usando tu cliente MySQL.

## Ejecutar el proyecto

### Servidor PHP de Laravel

```bash path=null start=null
php artisan serve
```

Luego abre en el navegador:

- `http://localhost:8000/declaracion` para el formulario.

### Usando XAMPP

Si tienes el proyecto dentro de `htdocs`:

- Configura tu VirtualHost para que el `DocumentRoot` apunte a la carpeta `public` del proyecto, o
- Accede mediante: `http://localhost/declaraciones/public/declaracion` (según cómo lo tengas configurado).

## Estructura principal

- `app/Http/Controllers/DeclaracionController.php`: lógica del formulario de declaraciones.
- `app/Models/Declaracion.php`: modelo de la base de datos.
- `resources/views/declaracion/create.blade.php`: vista del formulario.
- `database/migrations/*_create_declaracions_table.php`: estructura de la tabla de declaraciones.

## Licencia

Proyecto basado en Laravel, que está bajo licencia [MIT](https://opensource.org/licenses/MIT).
