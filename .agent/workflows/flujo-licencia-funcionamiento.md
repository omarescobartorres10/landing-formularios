---
description: Flujo completo del proceso de Licencia de Funcionamiento de Empresas
---

# Flujo de Trabajo: Licencia de Funcionamiento de Empresas

Este documento describe el flujo completo del proceso de solicitud, gestión y finalización de una **Licencia de Funcionamiento de Empresas** en el sistema de trámites municipales.

---

## 📋 RESUMEN DEL FLUJO

```
CONTRIBUYENTE → SOLICITUD → REVISIÓN ADMIN → APROBACIÓN → EMISIÓN RECIBOS → 
PAGO → VERIFICACIÓN PAGO → ENVÍO RECIBOS → FINALIZADO
```

---

## 1️⃣ INICIO DEL TRÁMITE (Contribuyente)

### 1.1 Acceso al Formulario
- **Punto de entrada**: Landing page (`/`)
- **Ruta**: Click en "Licencias y Permisos" → "Licencia de Funcionamiento"
- **URL destino**: `/tramites/create?tipo=licencia_funcionamiento`
- **Vista**: `resources/views/declaracion/tramites.blade.php`

### 1.2 Datos Requeridos del Solicitante
El contribuyente debe completar:

#### Información Personal
- Nombre completo del solicitante
- Correo electrónico (obligatorio - se usará para notificaciones)
- Distrito (selección de lista)
- Dirección del establecimiento

#### Información de la Empresa
- Razón social
- Nombre comercial
- NIT/DUI
- NRC (opcional, si aplica)
- Actividad económica

#### Documentos Requeridos (PDF)
- ✅ Copia de DUI del propietario (`archivo_dui`)
- ✅ NRC de la empresa (`archivo_nrc`) - si aplica

### 1.3 Validación del Formulario
**Frontend** (`resources/views/declaracion/tramites.blade.php`):
- Validación JavaScript en tiempo real
- Verificación de campos obligatorios
- Validación de formato de archivos (solo PDF)
- Tamaño máximo de archivos: 10MB por archivo

**Backend** (`app/Http/Controllers/TramiteController.php` - método `store()`):
```php
$validated = $request->validate([
    'tipo' => 'required|in:licencia_funcionamiento',
    'nombre_solicitante' => 'required|string|max:255',
    'correo' => 'required|email',
    'distrito' => 'required|string',
    'direccion' => 'required|string',
    'razon_social' => 'required|string',
    'nombre_comercial' => 'required|string',
    'nit_dui' => 'required|string',
    'nrc' => 'nullable|string',
    'actividad_economica' => 'required|string',
    'archivo_dui' => 'required|file|mimes:pdf|max:10240',
    'archivo_nrc' => 'nullable|file|mimes:pdf|max:10240',
]);
```

### 1.4 Procesamiento y Almacenamiento
1. **Generación de código de seguimiento único**:
   - Formato: `TR-XXXXXXXX` (8 caracteres alfanuméricos)
   - Método: `Tramite::generarCodigo()`

2. **Almacenamiento de archivos**:
   - Ubicación: `storage/app/public/tramites/licencia_funcionamiento/`
   - Nomenclatura: `{codigo_seguimiento}_{tipo_archivo}.pdf`
   - Ejemplo: `TR-A1B2C3D4_dui.pdf`

3. **Registro en base de datos**:
   - Tabla: `tramites`
   - Estado inicial: `pendiente`
   - Timestamp: `created_at`, `updated_at`

### 1.5 Confirmación al Contribuyente
**Email automático** (`app/Mail/TramiteRecibido.php`):
- **Asunto**: "Trámite Recibido - Licencia de Funcionamiento de Empresas - Alcaldía La Paz Este"
- **Vista**: `resources/views/emails/tramite-recibido.blade.php`
- **Contenido**:
  - Código de seguimiento
  - Tipo de trámite
  - Nombre del solicitante
  - Fecha de recepción
  - Instrucciones para consultar estado
  - Link de seguimiento: `/seguimiento`

**Página de confirmación**:
- Muestra código de seguimiento en pantalla
- Botón para copiar código
- Link directo a página de seguimiento
- Instrucciones sobre próximos pasos

---

## 2️⃣ GESTIÓN ADMINISTRATIVA (Panel Admin)

### 2.1 Acceso al Panel de Administración
- **Ruta**: `/admin/tramites`
- **Vista**: `resources/views/declaracion/admin-tramites.blade.php`
- **Controlador**: `TramiteController@adminIndex`
- **Autenticación**: Requiere login (middleware `auth`)

### 2.2 Listado de Trámites
**Filtros disponibles**:
- Por estado: `pendiente`, `en_proceso`, `aprobado`, `rechazado`, `observado`, `subsanado`, `emision_recibos`, `envio_recibos`, `finalizado`
- Por tipo de trámite
- Por distrito
- Por rango de fechas
- Búsqueda por código de seguimiento o nombre

**Información mostrada**:
- Código de seguimiento
- Tipo de trámite
- Nombre del solicitante
- Distrito
- Estado actual
- Fecha de solicitud
- Acciones disponibles

### 2.3 Revisión del Trámite
**Vista de detalle** (`/seguimiento/{codigo}`):
- Información completa del solicitante
- Datos de la empresa
- Archivos adjuntos (con opción de descarga)
- Historial de cambios de estado
- Observaciones administrativas
- Formulario de actualización de estado

**Descarga de archivos**:
- Ruta: `/tramites/{id}/download/{tipo}`
- Método: `TramiteController@download`
- Validación de permisos (solo admin)
- Registro de descarga en logs

### 2.4 Estados del Trámite

#### Estado: `pendiente` (Inicial)
- Trámite recién recibido
- Pendiente de primera revisión
- **Acciones posibles**:
  - Cambiar a `en_proceso`
  - Cambiar a `observado` (si hay errores)
  - Cambiar a `rechazado` (si no cumple requisitos)

#### Estado: `en_proceso`
- Trámite en revisión activa
- Documentación siendo verificada
- **Acciones posibles**:
  - Cambiar a `aprobado`
  - Cambiar a `observado`
  - Cambiar a `rechazado`

#### Estado: `observado`
- Documentación incompleta o incorrecta
- Requiere corrección del contribuyente
- **Notificación automática** al correo del contribuyente
- **Email**: `TramiteEstadoActualizado.php`
- **Contenido del email**:
  - Código de seguimiento
  - Estado actual: "Observado"
  - Observaciones detalladas del administrador
  - Instrucciones para subsanar
  - Link para responder: `/seguimiento/{codigo}`

#### Estado: `subsanado`
- Contribuyente ha respondido a las observaciones
- Pendiente de nueva revisión administrativa
- **Acciones posibles**:
  - Cambiar a `aprobado`
  - Cambiar a `observado` (si aún hay problemas)
  - Cambiar a `rechazado`

#### Estado: `rechazado`
- Trámite denegado
- No cumple con requisitos legales o técnicos
- **Notificación automática** con motivo del rechazo
- **Estado final** - no permite más cambios

#### Estado: `aprobado`
- Trámite aprobado por el administrador
- Listo para emisión de recibos de pago
- **Notificación automática** de aprobación
- **Acciones posibles**:
  - Cambiar a `emision_recibos`

### 2.5 Emisión de Recibos de Pago

#### Estado: `emision_recibos`
- Administrador genera recibos de pago
- Calcula montos según ordenanza municipal
- **Proceso**:
  1. Cálculo de tasas según actividad económica
  2. Generación de recibo de pago
  3. Registro en sistema contable
  4. Cambio automático a `envio_recibos`

#### Estado: `envio_recibos`
- Recibos enviados al contribuyente
- **Email automático** con:
  - Recibos de pago adjuntos (PDF)
  - Instrucciones de pago
  - Bancos autorizados
  - Fecha límite de pago
  - Link para subir comprobante
- **Acciones posibles**:
  - Esperar comprobante de pago del contribuyente

---

## 3️⃣ PAGO Y COMPROBACIÓN (Contribuyente)

### 3.1 Recepción de Recibos
- Contribuyente recibe email con recibos
- Descarga recibos de pago
- Realiza pago en banco autorizado

### 3.2 Carga de Comprobante de Pago
**Punto de entrada**:
- Desde email: Link directo
- Desde landing: "Subir Comprobante de Pago"
- **Ruta**: `/comprobante-pago`
- **Vista**: `resources/views/comprobante-pago/index.blade.php`

**Proceso**:
1. Ingresa código de seguimiento
2. Sistema valida que el trámite esté en estado `envio_recibos`
3. Carga archivo de comprobante (PDF/imagen)
4. Confirma datos
5. Envía comprobante

**Almacenamiento**:
- Campo: `comprobante_pago` en tabla `tramites`
- Ubicación: `storage/app/public/comprobantes/`
- Nomenclatura: `{codigo_seguimiento}_comprobante.{ext}`

**Actualización automática**:
- Campo `estado_pago`: cambia a `pendiente_verificacion`
- **Notificación al administrador** (email)
- Email indica nuevo comprobante recibido

---

## 4️⃣ VERIFICACIÓN Y FINALIZACIÓN (Admin)

### 4.1 Verificación del Pago
**Panel admin**:
- Notificación de nuevo comprobante
- Badge en menú de navegación
- Filtro: "Pagos pendientes de verificación"

**Proceso de verificación**:
1. Administrador descarga comprobante
2. Verifica autenticidad del pago
3. Confirma monto y fecha
4. Actualiza estado de pago:
   - `verificado` (si es correcto)
   - `rechazado` (si hay problemas)

### 4.2 Finalización del Trámite

#### Si pago es verificado:
**Estado**: `finalizado`
- **Email automático** al contribuyente:
  - Confirmación de pago recibido
  - Licencia de funcionamiento adjunta (PDF)
  - Número de licencia
  - Vigencia de la licencia
  - Instrucciones de uso

**Generación de licencia**:
- PDF con formato oficial
- Código QR de verificación
- Firma digital
- Almacenamiento: `storage/app/public/licencias/`

#### Si pago es rechazado:
- **Email automático** con motivo del rechazo
- Estado regresa a `envio_recibos`
- Contribuyente debe subir nuevo comprobante

---

## 5️⃣ SEGUIMIENTO (Contribuyente)

### 5.1 Consulta de Estado
**Ruta**: `/seguimiento`
**Vista**: `resources/views/seguimiento/index.blade.php`

**Proceso**:
1. Ingresa código de seguimiento
2. Sistema busca el trámite
3. Muestra vista de detalle

### 5.2 Vista de Detalle
**Ruta**: `/seguimiento/{codigo}`
**Vista**: `resources/views/seguimiento/detalle-tramite.blade.php`

**Información mostrada**:
- Código de seguimiento
- Tipo de trámite
- Estado actual (con badge de color)
- Fecha de solicitud
- Última actualización
- Observaciones (si aplica)
- Historial de estados
- Opciones según estado:
  - Si está `observado`: Formulario para responder
  - Si está `envio_recibos`: Link para subir comprobante
  - Si está `finalizado`: Descargar licencia

### 5.3 Historial de Estados
**Tabla**: `historial_tramites`
**Campos**:
- `tramite_id`
- `estado_anterior`
- `estado_nuevo`
- `user_id` (administrador que hizo el cambio)
- `observaciones`
- `created_at`

**Visualización**:
- Timeline con todos los cambios
- Fecha y hora de cada cambio
- Usuario que realizó el cambio (solo visible para admin)
- Observaciones asociadas

---

## 6️⃣ NOTIFICACIONES POR EMAIL

### 6.1 Emails al Contribuyente

#### 1. Trámite Recibido
- **Clase**: `TramiteRecibido`
- **Trigger**: Al crear el trámite
- **Contenido**: Confirmación de recepción + código de seguimiento

#### 2. Estado Actualizado
- **Clase**: `TramiteEstadoActualizado`
- **Trigger**: Cambio de estado por admin
- **Contenido**: Nuevo estado + observaciones (si aplica)

#### 3. Comprobante Recibido
- **Clase**: `ComprobantePagoRecibido`
- **Trigger**: Contribuyente sube comprobante
- **Contenido**: Confirmación de recepción + tiempo estimado de verificación

#### 4. Trámite Finalizado
- **Clase**: `TramiteFinalizado`
- **Trigger**: Estado cambia a `finalizado`
- **Contenido**: Licencia adjunta + instrucciones

### 6.2 Emails al Administrador

#### 1. Nuevo Trámite
- **Trigger**: Nuevo trámite creado
- **Contenido**: Notificación de nueva solicitud

#### 2. Nuevo Comprobante
- **Trigger**: Comprobante subido
- **Contenido**: Alerta para verificar pago

#### 3. Respuesta a Observación
- **Trigger**: Contribuyente responde
- **Contenido**: Notificación de nueva respuesta

---

## 7️⃣ ESTRUCTURA DE BASE DE DATOS

### Tabla: `tramites`
```sql
id                          BIGINT (PK)
codigo_seguimiento          VARCHAR (UNIQUE) - Ej: TR-A1B2C3D4
tipo                        ENUM - licencia_funcionamiento
estado                      ENUM - pendiente|en_proceso|aprobado|rechazado|observado|subsanado|emision_recibos|envio_recibos|finalizado
nombre_solicitante          VARCHAR
correo                      VARCHAR
distrito                    VARCHAR
direccion                   VARCHAR
razon_social                VARCHAR
nombre_comercial            VARCHAR
nit_dui                     VARCHAR
nrc                         VARCHAR (nullable)
actividad_economica         VARCHAR
archivo_dui                 VARCHAR (path)
archivo_nrc                 VARCHAR (path, nullable)
observaciones               TEXT (nullable)
comprobante_pago            VARCHAR (path, nullable)
estado_pago                 ENUM (nullable)
created_at                  TIMESTAMP
updated_at                  TIMESTAMP
```

### Tabla: `historial_tramites`
```sql
id                  BIGINT (PK)
tramite_id          BIGINT (FK → tramites.id)
estado_anterior     VARCHAR
estado_nuevo        VARCHAR
user_id             BIGINT (FK → users.id, nullable)
observaciones       TEXT (nullable)
created_at          TIMESTAMP
```

---

## 8️⃣ ARCHIVOS Y RUTAS DEL SISTEMA

### Controladores
- `app/Http/Controllers/TramiteController.php`
  - `create()` - Formulario público
  - `store()` - Guardar trámite
  - `adminIndex()` - Panel admin
  - `updateStatus()` - Cambiar estado
  - `download()` - Descargar archivos
  - `exportCsv()` - Exportar datos

- `app/Http/Controllers/ComprobantePagoController.php`
  - `index()` - Formulario de carga
  - `store()` - Guardar comprobante

### Modelos
- `app/Models/Tramite.php`
  - Constantes: `TIPOS`, `CATEGORIAS`
  - Relaciones: `historial()`, `correcciones()`, `respuestas()`
  - Métodos: `generarCodigo()`, `archivosRequeridos()`, `etiquetaArchivo()`

- `app/Models/HistorialTramite.php`

### Vistas
- `resources/views/declaracion/landing.blade.php` - Landing page
- `resources/views/declaracion/tramites.blade.php` - Formulario público
- `resources/views/declaracion/admin-tramites.blade.php` - Panel admin
- `resources/views/seguimiento/index.blade.php` - Búsqueda de seguimiento
- `resources/views/seguimiento/detalle-tramite.blade.php` - Detalle del trámite
- `resources/views/comprobante-pago/index.blade.php` - Carga de comprobante

### Emails
- `resources/views/emails/tramite-recibido.blade.php`
- `resources/views/emails/tramite-estado-actualizado.blade.php`

### Migraciones
- `2026_02_10_000001_create_tramites_table.php`
- `2026_02_10_000002_create_historial_tramites_table.php`
- `2026_02_14_000001_add_new_status_workflow.php`

### Rutas (web.php)
```php
// Público
Route::get('/', [DeclaracionController::class, 'landing'])->name('landing');
Route::get('/tramites/create', [TramiteController::class, 'create'])->name('tramites.create');
Route::post('/tramites', [TramiteController::class, 'store'])->name('tramites.store');
Route::get('/seguimiento', [SeguimientoController::class, 'index'])->name('seguimiento.index');
Route::get('/seguimiento/{codigo}', [SeguimientoController::class, 'show'])->name('seguimiento.show');
Route::get('/comprobante-pago', [ComprobantePagoController::class, 'index'])->name('comprobante-pago.index');
Route::post('/comprobante-pago', [ComprobantePagoController::class, 'store'])->name('comprobante-pago.store');

// Admin (requiere autenticación)
Route::middleware('auth')->group(function () {
    Route::get('/admin/tramites', [TramiteController::class, 'adminIndex'])->name('admin.tramites');
    Route::post('/admin/tramites/{id}/status', [TramiteController::class, 'updateStatus'])->name('admin.tramites.updateStatus');
    Route::get('/tramites/{id}/download/{tipo}', [TramiteController::class, 'download'])->name('tramites.download');
});
```

---

## 9️⃣ DIAGRAMA DE FLUJO VISUAL

```
┌─────────────────────────────────────────────────────────────────┐
│                    CONTRIBUYENTE (Público)                       │
└─────────────────────────────────────────────────────────────────┘
                              │
                              ▼
                    ┌─────────────────┐
                    │ Landing Page    │
                    │ (Servicios)     │
                    └────────┬────────┘
                             │
                             ▼
                    ┌─────────────────┐
                    │ Formulario      │
                    │ Licencia Func.  │
                    └────────┬────────┘
                             │
                             ▼
                    ┌─────────────────┐
                    │ Validación      │
                    │ + Almacenamiento│
                    └────────┬────────┘
                             │
                             ▼
                    ┌─────────────────┐
                    │ Email: Trámite  │
                    │ Recibido        │
                    └────────┬────────┘
                             │
                             ▼
┌─────────────────────────────────────────────────────────────────┐
│                    ADMINISTRADOR (Panel)                         │
└─────────────────────────────────────────────────────────────────┘
                             │
                             ▼
                    ┌─────────────────┐
                    │ Estado:         │
                    │ PENDIENTE       │
                    └────────┬────────┘
                             │
                    ┌────────┴────────┐
                    │                 │
                    ▼                 ▼
            ┌──────────────┐  ┌──────────────┐
            │ EN PROCESO   │  │  OBSERVADO   │◄─┐
            └──────┬───────┘  └──────┬───────┘  │
                   │                 │          │
                   │                 ▼          │
                   │         ┌──────────────┐   │
                   │         │ Contribuyente│   │
                   │         │ Subsana      │   │
                   │         └──────┬───────┘   │
                   │                │           │
                   │                ▼           │
                   │         ┌──────────────┐   │
                   │         │ SUBSANADO    │───┘
                   │         └──────────────┘
                   │
                   ▼
            ┌──────────────┐
            │  APROBADO    │
            └──────┬───────┘
                   │
                   ▼
            ┌──────────────┐
            │ EMISION      │
            │ RECIBOS      │
            └──────┬───────┘
                   │
                   ▼
            ┌──────────────┐
            │ ENVIO        │
            │ RECIBOS      │
            └──────┬───────┘
                   │
                   ▼
┌─────────────────────────────────────────────────────────────────┐
│                    CONTRIBUYENTE (Pago)                          │
└─────────────────────────────────────────────────────────────────┘
                   │
                   ▼
            ┌──────────────┐
            │ Realiza Pago │
            │ en Banco     │
            └──────┬───────┘
                   │
                   ▼
            ┌──────────────┐
            │ Sube         │
            │ Comprobante  │
            └──────┬───────┘
                   │
                   ▼
┌─────────────────────────────────────────────────────────────────┐
│                    ADMINISTRADOR (Verificación)                  │
└─────────────────────────────────────────────────────────────────┘
                   │
                   ▼
            ┌──────────────┐
            │ Verifica     │
            │ Pago         │
            └──────┬───────┘
                   │
                   ▼
            ┌──────────────┐
            │ FINALIZADO   │
            └──────┬───────┘
                   │
                   ▼
            ┌──────────────┐
            │ Email:       │
            │ Licencia     │
            │ Adjunta      │
            └──────────────┘
```

---

## 🔟 TIEMPOS ESTIMADOS

| Etapa | Tiempo Estimado |
|-------|----------------|
| Llenado de formulario | 10-15 minutos |
| Revisión administrativa inicial | 1-3 días hábiles |
| Subsanación (si aplica) | Variable (contribuyente) |
| Aprobación y emisión de recibos | 1-2 días hábiles |
| Pago en banco | Variable (contribuyente) |
| Verificación de pago | 1 día hábil |
| Emisión de licencia | 1 día hábil |
| **TOTAL** | **5-10 días hábiles** |

---

## 📝 NOTAS IMPORTANTES

1. **Códigos de seguimiento**: Son únicos e irrepetibles. Se generan automáticamente.

2. **Archivos**: Solo se aceptan PDFs. Tamaño máximo 10MB por archivo.

3. **Emails**: Todas las notificaciones se envían al correo registrado en el trámite.

4. **Historial**: Todos los cambios de estado quedan registrados con fecha, hora y usuario.

5. **Seguridad**: Solo administradores autenticados pueden cambiar estados y descargar archivos.

6. **Respaldos**: Los archivos se almacenan en `storage/app/public/` y deben incluirse en backups.

7. **Estados finales**: `rechazado` y `finalizado` no permiten más cambios de estado.

8. **Notificaciones**: Cada cambio de estado genera un email automático al contribuyente.

---

## 🔄 APLICACIÓN A OTROS TRÁMITES

Este flujo es aplicable a todos los trámites del sistema con las siguientes variaciones:

### Acta Catastral
- **Archivos**: DUI + Escritura
- **Campos específicos**: `matricula_inmueble`

### Constancia de No Jurisdicción
- **Archivos**: DUI + Escritura + Solvencia Municipal
- **Campos específicos**: `matricula_inmueble`

### Licencia de Bebidas Alcohólicas
- **Archivos**: Solvencia Policial + Antecedentes Penales + Solicitud Consejo + Solvencia Municipal
- **Campos específicos**: Mismos que Licencia de Funcionamiento

### Licencia de Tragamonedas
- **Archivos**: Solvencia Policial + Antecedentes Penales + Solicitud Consejo + Solvencia Municipal
- **Campos específicos**: Mismos que Licencia de Funcionamiento

### Permiso de Vallas Publicitarias
- **Archivos**: Fotomontaje
- **Campos específicos**: `alto`, `ancho`, `metros_cuadrados`, `cantidad_caras`

### Permiso de Postes y Fibra Óptica
- **Archivos**: Plano de instalación
- **Campos específicos**: `cantidad_postes`, `metros_lineales_cable`

---

**Última actualización**: 2026-02-13
**Versión**: 1.0
