# Tarea 1 - API Laravel - Entidades

API CRUD para gestionar entidades con `id, nombre, descripcion, estado (activo/inactivo), fecha_creacion`.

## Instalación

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
## Endpoints Entidades

- GET /api/entidades - Listar todas
- GET /api/entidades/{id} - Ver una
- POST /api/entidades - Crear (nombre, descripcion, estado)
- PUT /api/entidades/{id} - Actualizar
- DELETE /api/entidades/{id} - Eliminar

## Modelo Entidad

Campos: id, nombre, descripcion, estado (activo/inactivo), fecha_creacion
