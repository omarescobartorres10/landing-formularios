<div align="center">
  <h1>🏛️ Portal de Trámites y Declaraciones</h1>
  <h3>La Paz Este</h3>
  <p><strong>Plataforma integral para la gestión y seguimiento de trámites municipales en línea.</strong></p>
</div>

---

## ¿Qué es este proyecto?

Este portal web nace de la necesidad de mejorar la atención ciudadana en la municipalidad de La Paz Este. La solución fue permitir que los contribuyentes hagan sus trámites sin tener que ir físicamente a la alcaldía, y al mismo tiempo darle a los funcionarios herramientas para gestionar todo de forma ordenada.

Funciona como una ventanilla única virtual donde se pueden presentar declaraciones juradas, solicitar estados de cuenta, pedir licencias y hacer seguimiento de cada trámite con un código de seguimiento. Todo desde el navegador.

---

## Lo que puede hacer un ciudadano

- Presentar declaraciones juradas de impuestos y activos, adjuntando documentos en PDF
- Solicitar estados de cuenta para empresas e inmuebles
- Pedir licencias de funcionamiento, permisos de vallas, actas catastrales, constancias y otros trámites
- Consultar cómo va cada trámite usando un código de seguimiento
- Subir comprobantes de pago directamente a la plataforma
- Recibir notificaciones por correo cuando hay cambios en sus solicitudes

## Lo que puede hacer un funcionario

- Ver todas las solicitudes en un panel centralizado
- Mover trámites entre estados: pendiente, en proceso, observado, aprobado, finalizado, etc.
- Enviar respuestas y pedir correcciones a los ciudadanos
- Adjuntar documentos como mandamientos de pago
- Revisar el historial completo de quién cambió qué y cuándo
- Administrar usuarios y permisos por distrito
- Generar reportes y exportar datos a Excel con formato

---

## Tecnologías que usé

El proyecto está armado con herramientas modernas pero probadas:

- **Backend:** Laravel 12 sobre PHP 8.2+
- **Frontend:** Tailwind CSS v4, Vite y Blade de Laravel
- **Base de datos:** MySQL
- **Extras:** Axios para peticiones asíncronas, PHPUnit para pruebas automatizadas

---

## Cómo levantar el proyecto en local

Necesitás PHP 8.2 o superior (con las extensiones `pdo_mysql`, `zip` y `xmlwriter` habilitadas), Composer, Node.js con npm y MySQL o MariaDB. El proyecto espera una base MySQL: algunas migraciones usan instrucciones específicas de ese motor.

### Instalación inicial

1. Cloná el repositorio y entrá a la carpeta del proyecto:

   ```text
   git clone <url-del-repositorio>
   cd <carpeta-del-repositorio>
   ```

2. Iniciá MySQL/MariaDB (por ejemplo, desde el panel de XAMPP) y creá una base de datos llamada `declaraciones`. También podés crearla desde phpMyAdmin. Si usás la consola de MySQL:

   ```sql
   CREATE DATABASE declaraciones CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. Creá `.env` a partir de `.env.example` (en PowerShell, desde la raíz del proyecto):

   ```powershell
   Copy-Item .env.example .env
   ```

   Hacelo solo si todavía no existe `.env`, para no sobrescribir tu configuración local. Revisá en ese archivo `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` para que coincidan con tu servidor. Los valores de ejemplo apuntan a `127.0.0.1:3306`, base `declaraciones` y usuario `root` sin contraseña; ajustalos si tu instalación usa otros datos. Antes de sembrar la base, configurá también `ADMIN_EMAIL` y `ADMIN_PASSWORD` con credenciales locales propias.

4. Instalá las dependencias, generá la clave de la aplicación, creá las tablas y los usuarios de desarrollo:

   ```text
   composer install
   php artisan key:generate
   php artisan migrate --seed
   ```

5. Instalá las dependencias del frontend:

   ```text
   npm install
   ```

### Iniciar el entorno

Desde la raíz del proyecto, ejecutá:

```text
composer run dev
```

Esto inicia el servidor Laravel, Vite, el proceso de cola y los logs de desarrollo. Dejá esa terminal abierta mientras usás la aplicación; para detener los procesos, presioná `Ctrl+C`.

- Portal público: `http://localhost:8000`
- Panel de administración: `http://localhost:8000/login`

El correo SMTP no es necesario para iniciar el sitio, pero las funciones que envían correo requieren configurar las variables `MAIL_*` del `.env`. En desarrollo local, `MAIL_REDIRECT_TO` fuerza que todas las notificaciones lleguen solo a esa dirección y elimina destinatarios `CC`/`BCC`; esta protección se activa únicamente con `APP_ENV=local`, sin cambiar los envíos en producción.

El `.env` local incluido usa `MAIL_MAILER=log`, que guarda los mensajes en los logs y no los entrega. Para recibirlos, configura un servidor SMTP y sus credenciales en el `.env` local; conserva `MAIL_REDIRECT_TO` para que las pruebas no envíen correos a usuarios reales. No configures esa variable en producción.

### Instalación automatizada opcional

También existe `composer run setup`. El script instala dependencias, crea `.env` si falta, genera la clave, ejecuta `php artisan migrate --force` e instala/compila el frontend. La base de datos debe existir y la conexión debe estar configurada antes de ejecutarlo; el script no ejecuta los seeders ni inicia el servidor. Para crear el usuario administrador, ejecutá `php artisan db:seed` después de configurar las credenciales en `.env`. 

---

## Datos de acceso para pruebas

El comando `php artisan db:seed` crea el administrador con los valores `ADMIN_EMAIL` y `ADMIN_PASSWORD` del `.env`. En `.env.example` los valores iniciales son `admin@lapazeste.gob.sv` y `ChangeMe123!`; cambialos antes de sembrar la base. Los seeders incluyen cuentas de desarrollo y no deben usarse en producción.

---

## Estructura del proyecto

- `app/Http/Controllers/` — Toda la lógica: declaraciones, trámites, estados de cuenta, autenticación y panel de administración
- `routes/web.php` — Definición de rutas públicas y protegidas
- `resources/views/` — Vistas en Blade
- `database/migrations/` — Esquema de base de datos versionado
- `public/` — Archivos estáticos y documentos subidos por los usuarios

---

*Desarrollado para acompañar la digitalización de los servicios municipales de La Paz Este.*
