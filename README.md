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
- Generar reportes y exportar datos a CSV

---

## Tecnologías que usé

El proyecto está armado con herramientas modernas pero probadas:

- **Backend:** Laravel 12 sobre PHP 8.2+
- **Frontend:** Tailwind CSS v4, Vite y Blade de Laravel
- **Base de datos:** MySQL
- **Extras:** Axios para peticiones asíncronas, PHPUnit para pruebas automatizadas

---

## Cómo levantar el proyecto en local

Vas a necesitar tener instalado PHP 8.2 o superior, Composer, Node.js con npm y un servidor MySQL o MariaDB.

Una vez que tengas todo eso, los pasos son:

**1. Clonar el repositorio**

```bash
git clone <url-del-repositorio>
cd landing-formularios-master
```

**2. Instalar dependencias de PHP**

```bash
composer install
```

**3. Configuración automatizada**

El proyecto incluye un script que se encarga de crear el archivo `.env`, generar la llave de aplicación, ejecutar las migraciones y dejar todo listo:

```bash
composer run setup
```

Si preferís hacerlo manual, copiá `.env.example` a `.env`, configurá las credenciales de tu base de datos y ejecutá:

```bash
php artisan key:generate
php artisan migrate
npm install && npm run build
```

En la raíz del proyecto vas a encontrar un archivo `declaraciones.sql` con datos de prueba que podés importar directamente si no querés usar las migraciones.

**4. Arrancar el entorno de desarrollo**

Este comando levanta el servidor PHP, Vite y las colas de trabajo todo junto:

```bash
composer run dev
```

**5. Acceder**

- Portal público: `http://localhost:8000`
- Panel de administración: `http://localhost:8000/login`

---

## Datos de acceso para pruebas

Si usaste el volcado SQL `declaraciones.sql`, el administrador general tiene este correo:

- **Email:** `admin@lapazeste.gob.sv`

La contraseña depende de lo que se haya configurado en los seeders o en el archivo `.env`. Revisá la tabla `users` de la base de datos para ver otros perfiles de prueba.

---

## Estructura del proyecto

- `app/Http/Controllers/` — Toda la lógica: declaraciones, trámites, estados de cuenta, autenticación y panel de administración
- `routes/web.php` — Definición de rutas públicas y protegidas
- `resources/views/` — Vistas en Blade
- `database/migrations/` — Esquema de base de datos versionado
- `public/` — Archivos estáticos y documentos subidos por los usuarios

---

*Desarrollado para acompañar la digitalización de los servicios municipales de La Paz Este.*
