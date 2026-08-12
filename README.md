# La Buena Mesa API

API RESTful desarrollada con Laravel 12 y Eloquent ORM para centralizar la gestion del menu del restaurante **La Buena Mesa**.

La solucion permite crear, consultar, actualizar, filtrar y eliminar elementos del menu. Esta preparada para integrarse con una aplicacion de meseros, sistema de cocina, plataforma web o futuros sistemas de punto de venta.

## Requisitos

- PHP 8.2 o superior
- Composer
- SQLite, MySQL o PostgreSQL

## Instalacion

1. Clonar el repositorio:

```bash
git clone <url-del-repositorio>
cd apiLaravel
```

2. Instalar dependencias:

```bash
composer install
```

3. Crear archivo de entorno:

```bash
cp .env.example .env
```

4. Generar llave de aplicacion:

```bash
php artisan key:generate
```

5. Configurar base de datos.

Por defecto el proyecto usa SQLite. Crear el archivo:

```bash
touch database/database.sqlite
```

Para MySQL o PostgreSQL, actualizar las variables `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` en `.env`.

6. Ejecutar migraciones y seeders:

```bash
php artisan migrate --seed
```

7. Levantar el servidor local:

```bash
php artisan serve
```

La API quedara disponible en `http://127.0.0.1:8000`.

## Endpoints

| Metodo | Ruta | Descripcion |
| --- | --- | --- |
| GET | `/api/menu-items` | Lista todos los elementos del menu |
| GET | `/api/menu-items/{id}` | Obtiene un elemento especifico |
| POST | `/api/menu-items` | Crea un nuevo elemento |
| PUT | `/api/menu-items/{id}` | Actualiza completamente un elemento |
| PATCH | `/api/menu-items/{id}` | Actualiza parcialmente un elemento |
| DELETE | `/api/menu-items/{id}` | Elimina un elemento del menu |
| GET | `/api/menu-items/category/{category}` | Filtra elementos por categoria |

## Modelo de datos

| Campo | Tipo | Reglas principales |
| --- | --- | --- |
| `name` | string | requerido, maximo 150 caracteres |
| `description` | text | opcional, maximo 1000 caracteres |
| `category` | string | requerido, maximo 80 caracteres |
| `price` | decimal | requerido, minimo 0, maximo 9999.99 |
| `is_available` | boolean | opcional, por defecto `true` |
| `preparation_time_minutes` | integer | opcional, entre 1 y 240 |
| `image_url` | string | opcional, URL valida |

## Ejemplos de uso

### Listar menu

```bash
curl http://127.0.0.1:8000/api/menu-items
```

### Obtener un elemento

```bash
curl http://127.0.0.1:8000/api/menu-items/1
```

### Crear un elemento

```bash
curl -X POST http://127.0.0.1:8000/api/menu-items \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Salmon glaseado con miso",
    "description": "Salmon al horno con glaseado de miso, vegetales salteados y arroz jazmin.",
    "category": "Platos Fuertes",
    "price": 21.50,
    "is_available": true,
    "preparation_time_minutes": 25
  }'
```

### Actualizar parcialmente

```bash
curl -X PATCH http://127.0.0.1:8000/api/menu-items/1 \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "price": 22.00,
    "is_available": false
  }'
```

### Filtrar por categoria

```bash
curl http://127.0.0.1:8000/api/menu-items/category/Postres
```

### Eliminar un elemento

```bash
curl -X DELETE http://127.0.0.1:8000/api/menu-items/1 \
  -H "Accept: application/json"
```

## Respuestas JSON

Respuesta de listado:

```json
{
  "data": [
    {
      "id": 1,
      "name": "Risotto de hongos y trufa",
      "description": "Arroz arborio cremoso con hongos salteados, parmesano y aceite de trufa.",
      "category": "Platos Fuertes",
      "price": 18.75,
      "is_available": true,
      "preparation_time_minutes": 28,
      "image_url": null,
      "created_at": "2026-08-12T17:00:00+00:00",
      "updated_at": "2026-08-12T17:00:00+00:00"
    }
  ]
}
```

Error de validacion:

```json
{
  "message": "El nombre del platillo es obligatorio.",
  "errors": {
    "name": [
      "El nombre del platillo es obligatorio."
    ]
  }
}
```

## Estructura principal

```text
app/
  Http/
    Controllers/Api/MenuItemController.php
    Requests/StoreMenuItemRequest.php
    Requests/UpdateMenuItemRequest.php
    Resources/MenuItemResource.php
  Models/MenuItem.php
database/
  factories/MenuItemFactory.php
  migrations/2026_08_12_000000_create_menu_items_table.php
  seeders/MenuItemSeeder.php
routes/
  api.php
```

## Pruebas

El proyecto incluye pruebas de integracion para listar, crear, actualizar, filtrar y eliminar elementos del menu.

```bash
php artisan test
```

## Buenas practicas aplicadas

- Separacion de responsabilidades entre rutas, controlador, requests, resource, modelo y migracion.
- Validacion centralizada con `FormRequest`.
- Respuestas consistentes con `JsonResource`.
- Uso de Eloquent ORM y asignacion masiva controlada mediante `$fillable`.
- Eliminacion logica con `SoftDeletes`.
- Seeder con datos iniciales del caso de estudio.
