<div align="center">
  <h1>🏛️ Portal de Trámites y Declaraciones - La Paz Este</h1>
  <p><strong>Plataforma integral para la gestión y seguimiento de trámites municipales en línea.</strong></p>
</div>
---
## 📖 Acerca del Proyecto
Este proyecto es una plataforma web desarrollada para la municipalidad de **La Paz Este**, diseñada para digitalizar y agilizar la atención ciudadana. Permite a los contribuyentes realizar trámites, declaraciones juradas y solicitudes de estados de cuenta desde la comodidad de su hogar, facilitando también a la administración municipal la gestión, revisión y respuesta de estas solicitudes a través de un panel de control dedicado.
El archivo README es la carta de presentación y el manual de usuario de tu proyecto en GitHub. Sirve para que cualquier persona u otro programador sepa de inmediato qué hace el proyecto, por qué es útil y cómo utilizarlo.
El sistema funciona como una **ventanilla única virtual**, mejorando la transparencia, reduciendo tiempos de espera y optimizando los procesos internos de la alcaldía.
## ✨ Características Principales
### Para el Ciudadano (Portal Público)
* **📝 Declaraciones Juradas:** Presentación de declaraciones de impuestos y activos con carga de documentos (PDF).
* **📄 Estados de Cuenta:** Solicitud de estados de cuenta para empresas e inmuebles.
* **🏢 Trámites Municipales:** Solicitudes de licencias de funcionamiento, permisos de vallas, actas catastrales, constancias, entre otros.
* **🔍 Seguimiento en Línea:** Consulta del estado de cualquier trámite en tiempo real utilizando un código de seguimiento único.
* **💳 Gestión de Pagos:** Envío y validación de comprobantes de pago directamente en la plataforma.
* **📧 Notificaciones:** Recepción de actualizaciones sobre cambios de estado o solicitudes de corrección (subsanaciones) por correo electrónico.
### Para la Administración (Panel Privado)
* **📊 Dashboard Centralizado:** Vista general de todas las solicitudes y su estado actual.
* **⚙️ Flujo de Trabajo (Workflow):** Cambio de estados de trámites (Pendiente, En Proceso, Observado, Aprobado, Envío de Recibos, Finalizado, etc.).
* **💬 Interacción Directa:** Capacidad de enviar respuestas, solicitar correcciones y adjuntar documentos (ej. mandamientos de pago) al ciudadano.
* **📜 Historial de Auditoría:** Registro completo de todos los cambios de estado realizados por los operadores.
* **👥 Gestión de Usuarios y Roles:** Control de acceso para Administradores y Delegados (por distrito).
* **📉 Reportes y Exportación:** Generación de reportes y exportación de datos a formato CSV.
## 🛠️ Tecnologías Utilizadas
Este proyecto está construido sobre una arquitectura robusta y escalable:
* **Backend:** [Laravel 12](https://laravel.com/) (PHP 8.2+)
* **Frontend:** [Tailwind CSS v4](https://tailwindcss.com/), Vite, Laravel Blade
* **Base de Datos:** MySQL / MariaDB
* **Otras herramientas:** Axios para peticiones asíncronas, PHPUnit para pruebas.
## 🚀 Instalación y Configuración Local
Sigue estos pasos para levantar el entorno de desarrollo en tu máquina local:
### Requisitos Previos
* PHP >= 8.2
* Composer
* Node.js y npm
* Servidor MySQL/MariaDB
### Pasos de Instalación
1. **Clonar el repositorio**
   ```bash
   git clone <url-del-repositorio>
   cd landing-formularios-master
   ```
2. **Instalar dependencias de PHP**
   ```bash
   composer install
   ```
3. **Configuración Rápida (Script automatizado)**
   El proyecto incluye un script que prepara el entorno (crea el `.env`, genera la llave de aplicación, ejecuta migraciones e instala dependencias de npm).
   ```bash
   composer run setup
   ```
   
   *(Alternativamente, puedes hacer esto manualmente copiando el `.env.example` a `.env`, configurando tus credenciales de BD, y ejecutando `php artisan key:generate`, `php artisan migrate`, `npm install` y `npm run build`).*
   > **Nota sobre la Base de Datos:** Puedes utilizar el archivo `declaraciones.sql` incluido en la raíz del proyecto para importar una estructura y datos de prueba preestablecidos si no deseas utilizar las migraciones en un entorno inicial.
4. **Levantar el entorno de desarrollo**
   El siguiente comando iniciará el servidor de PHP local, el procesador de Vite y las colas de trabajo simultáneamente:
   ```bash
   composer run dev
   ```
5. **Acceder a la aplicación**
   * Portal Público: `http://localhost:8000`
   * Panel de Administración: `http://localhost:8000/login`
## 🔐 Credenciales de Acceso (Pruebas)
Si utilizas el volcado SQL (`declaraciones.sql`), puedes acceder al panel de administración con las siguientes credenciales (se recomienda revisar la tabla `users` para ver otros usuarios de prueba):
* **Email:** `admin@lapazeste.gob.sv` (Administrador General)
* **Contraseña:** Para pruebas locales, revisar el valor configurado por defecto en los seeders o `.env`.
## 📂 Estructura Principal del Proyecto
* `app/Http/Controllers/`: Lógica de negocio (Gestión de declaraciones, trámites, estados de cuenta, autenticación y panel admin).
* `routes/web.php`: Definición de todas las rutas públicas y protegidas por autenticación.
* `resources/views/`: Interfaces de usuario interactivas creadas con Blade.
* `database/migrations/`: Estructura de la base de datos para el versionado y despliegue correcto.
* `public/`: Directorio expuesto donde se almacenan recursos estáticos y los documentos subidos por los usuarios (archivos de carga en subcarpetas de almacenamiento público).
---
*Desarrollado para facilitar la digitalización y mejorar continuamente los servicios municipales.*
