# Laravel API de productos y categorías

API REST desarrollada con Laravel 13 para administrar productos y categorías. El proyecto incluye documentación interactiva con Swagger, monitoreo local con Telescope y un registro de auditoría de cada solicitud API mediante Spatie Activity Log.

## Requisitos

- PHP 8.3 o superior
- Composer
- Node.js y npm
- SQLite, MySQL o PostgreSQL
- Extensiones PHP habituales de Laravel, incluyendo `pdo` y el driver de la base de datos elegida

## Instalación

1. Instala las dependencias PHP:

```bash
composer install
```

2. Crea el archivo de entorno:

```bash
copy .env.example .env
```

En macOS/Linux, usa `cp .env.example .env`.

3. Genera la clave de la aplicación:

```bash
php artisan key:generate
```

4. Configura la base de datos en `.env`. Para SQLite:

```env
DB_CONNECTION=sqlite
DB_DATABASE=C:/ruta/completa/al/proyecto/database/database.sqlite
```

Crea el archivo si no existe:

```bash
New-Item database/database.sqlite -ItemType File
```

En macOS/Linux:

```bash
touch database/database.sqlite
```

Para MySQL, configura también `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD`.

5. Ejecuta las migraciones:

```bash
php artisan migrate
```

6. Instala las dependencias frontend y compila los recursos:

```bash
npm install
npm run build
```

También puedes ejecutar la secuencia principal del proyecto con:

```bash
composer run setup
```

## Ejecutar el proyecto

Para iniciar únicamente la API:

```bash
php artisan serve
```

La aplicación estará disponible normalmente en `http://127.0.0.1:8000`.

Para iniciar servidor, cola y Vite en paralelo:

```bash
composer run dev
```

El servidor de desarrollo de Vite es necesario si se modifican recursos frontend. La API no requiere Vite para responder.

## URLs importantes

| Recurso | URL |
| --- | --- |
| Aplicación | `http://127.0.0.1:8000` |
| Swagger UI | `http://127.0.0.1:8000/api/docs` |
| Especificación Swagger JSON | `storage/api-docs/api-docs.json` |
| Telescope | `http://127.0.0.1:8000/telescope` |

Para regenerar la documentación después de modificar sus anotaciones:

```bash
php artisan l5-swagger:generate
```

Telescope está pensado para desarrollo local. Para desactivarlo:

```env
TELESCOPE_ENABLED=false
```

## Formato de las solicitudes

Todas las solicitudes que envían datos deben utilizar:

```http
Content-Type: application/json
Accept: application/json
```

La API utiliza el prefijo `/api` y devuelve JSON. Los identificadores `{product}` y `{category}` son los IDs numéricos de los recursos.

## Endpoints de categorías

### Listar categorías

```http
GET /api/categories
```

Devuelve todas las categorías.

### Crear una categoría

```http
POST /api/categories
```

Ejemplo:

```json
{
  "name": "Electrónica"
}
```

Respuesta exitosa: `201 Created`.

### Consultar una categoría

```http
GET /api/categories/{category}
```

Ejemplo: `GET /api/categories/1`.

Respuesta exitosa: `200 OK`. Si no existe: `404 Not Found`.

### Actualizar una categoría

```http
PUT /api/categories/{category}
PATCH /api/categories/{category}
```

Cuerpo:

```json
{
  "name": "Electrónica para el hogar"
}
```

Respuesta exitosa: `200 OK`.

### Eliminar una categoría

```http
DELETE /api/categories/{category}
```

Respuesta exitosa: `204 No Content`.

## Endpoints de productos

### Listar productos

```http
GET /api/products
```

Devuelve todos los productos.

### Crear un producto

```http
POST /api/products
```

Cuerpo completo:

```json
{
  "name": "Teclado inalámbrico",
  "description": "Teclado mecánico con conexión Bluetooth",
  "price": 49.99,
  "stock": 25,
  "category_id": 1
}
```

Campos:

| Campo | Tipo | Obligatorio | Descripción |
| --- | --- | --- | --- |
| `name` | string | Sí | Nombre del producto, máximo 255 caracteres |
| `description` | string | Sí | Descripción del producto |
| `price` | number | Sí | Precio, debe ser mayor o igual a cero |
| `stock` | integer | Sí | Existencias, debe ser mayor o igual a cero |
| `category_id` | integer | Sí | ID de la categoría |

La respuesta de creación oculta intencionalmente `description` y `stock` al cliente, aunque ambos valores sí se almacenan. Respuesta exitosa: `201 Created`.

### Consultar un producto

```http
GET /api/products/{product}
```

Ejemplo: `GET /api/products/1`.

Respuesta exitosa: `200 OK`. Si no existe: `404 Not Found`.

### Actualizar un producto

```http
PUT /api/products/{product}
PATCH /api/products/{product}
```

Cuerpo:

```json
{
  "name": "Teclado inalámbrico Pro",
  "description": "Teclado mecánico retroiluminado",
  "price": 69.99,
  "stock": 15,
  "category_id": 1
}
```

Los campos son obligatorios en la validación actual. Respuesta exitosa: `200 OK`.

### Eliminar un producto

```http
DELETE /api/products/{product}
```

Respuesta exitosa: `204 No Content`.

## Errores de validación

Las solicitudes API con datos inválidos devuelven `422 Unprocessable Entity` con este formato:

```json
{
  "success": false,
  "message": "El campo 'category_id' es obligatorio",
  "errors": {
    "category_id": [
      "El campo category id es requerido"
    ]
  }
}
```

Si faltan varios campos obligatorios, `message` los enumera:

```json
{
  "success": false,
  "message": "Los campos 'price', 'stock' son obligatorios",
  "errors": {
    "price": ["El campo price es requerido"],
    "stock": ["El campo stock es requerido"]
  }
}
```

Otros códigos habituales:

| Código | Significado |
| --- | --- |
| `200` | Solicitud exitosa |
| `201` | Recurso creado |
| `204` | Recurso eliminado sin contenido de respuesta |
| `404` | Recurso no encontrado |
| `422` | Error de validación |
| `500` | Error interno del servidor |

## Swagger / OpenAPI

Swagger UI permite consultar y probar los endpoints desde el navegador:

```text
http://127.0.0.1:8000/api/docs
```

La documentación se encuentra en [app/Swagger/ApiDocumentation.php](app/Swagger/ApiDocumentation.php). Incluye:

- Esquemas `Product` y `Category`.
- Operaciones GET, POST, PUT, PATCH y DELETE.
- Parámetros de ruta.
- Respuestas HTTP principales.
- Ejemplos JSON para creación y actualización.

Después de cambiar las anotaciones, ejecuta `php artisan l5-swagger:generate`.

## Telescope

Laravel Telescope es un panel de diagnóstico para desarrollo. Permite inspeccionar:

- Solicitudes HTTP y sus respuestas.
- Excepciones.
- Consultas a la base de datos.
- Logs.
- Jobs y colas.
- Eventos, notificaciones y caché.

Acceso:

```text
http://127.0.0.1:8000/telescope
```

Los datos se almacenan en la tabla `telescope_entries`. Telescope se habilita mediante `TELESCOPE_ENABLED` y su configuración está en `config/telescope.php`.

## Auditoría de solicitudes

El middleware [app/Http/Middleware/LogApiActivity.php](app/Http/Middleware/LogApiActivity.php) registra cada solicitud que pasa por el grupo `api`, tanto exitosa como fallida, en la tabla `activity_log`.

Cada registro incluye:

- Método HTTP.
- Ruta solicitada.
- Código de estado.
- Duración en milisegundos.
- Dirección IP.
- ID del usuario autenticado, si existe.
- Datos de entrada, excluyendo `password`, `password_confirmation` y `_token`.

Puedes consultar los registros desde Laravel Tinker:

```bash
php artisan tinker
```

```php
Spatie\Activitylog\Models\Activity::where('log_name', 'requests')->latest()->get();
```

La configuración está en `config/activitylog.php`. La auditoría se puede desactivar con:

```env
ACTIVITYLOG_ENABLED=false
```

## Librerías principales

### Laravel Framework `^13.17`

Framework principal de la aplicación. Proporciona routing, middleware, validación, inyección de dependencias, configuración, migraciones y el ORM Eloquent.

### PHP `^8.3`

Versión mínima del lenguaje requerida por el proyecto y Laravel.

### Laravel Sanctum `^4.0`

Proporciona autenticación para APIs mediante tokens y autenticación basada en sesión. Está instalado para futuras funcionalidades protegidas; actualmente las rutas de productos y categorías no requieren autenticación.

### Laravel Tinker `^3.0`

Consola interactiva para ejecutar código Laravel y consultar modelos, configuraciones y registros durante el desarrollo.

### L5-Swagger `^11.1`

Integra OpenAPI/Swagger con Laravel y genera la especificación a partir de los atributos en `app/Swagger/ApiDocumentation.php`. También sirve la interfaz Swagger UI en `/api/docs`.

### Swagger PHP `^6.6`

Motor que interpreta los atributos OpenAPI y construye el documento JSON/YAML consumido por Swagger UI. Es una dependencia de L5-Swagger.

### Laravel Telescope `^5.22` (desarrollo)

Panel de observabilidad y diagnóstico local para revisar requests, queries, excepciones, logs, jobs y otros eventos de Laravel. Sus migraciones crean las tablas `telescope_entries`, `telescope_entries_tags` y `telescope_monitoring`.

### Spatie Laravel Activity Log `^5.1`

Guarda actividades y cambios en la tabla `activity_log`. En este proyecto se utiliza para auditar cada solicitud API mediante el middleware `LogApiActivity`.

### Laravel Boost `^2.2` (desarrollo)

Herramientas y guías para facilitar el desarrollo asistido y mantener convenciones del proyecto. No participa en las respuestas normales de la API.

### Pest `^5.1` y Pest Laravel `^5.0` (desarrollo)

Framework de pruebas utilizado por el proyecto. Ejecuta la suite con:

```bash
php artisan test --compact
```

### Laravel Pint `^1.27` (desarrollo)

Formateador de código PHP basado en las convenciones de Laravel:

```bash
vendor/bin/pint --format agent
```

## Estructura importante

```text
app/Http/Controllers/       Controladores de productos y categorías
app/Http/Middleware/        Auditoría de solicitudes API
app/Models/                 Modelos Eloquent
app/Swagger/                Documentación OpenAPI
bootstrap/app.php           Configuración de middleware y errores
config/                     Configuración de Swagger, Telescope y Activity Log
database/migrations/        Esquema de la base de datos
routes/api.php              Rutas API
tests/                      Pruebas Pest
```

## Comandos útiles

```bash
php artisan route:list --path=api
php artisan migrate:status
php artisan migrate
php artisan migrate:fresh
php artisan optimize:clear
php artisan l5-swagger:generate
php artisan test --compact
vendor/bin/pint --format agent
```

`migrate:fresh` elimina y recrea todas las tablas. Úsalo solo en desarrollo cuando no necesites conservar los datos.
