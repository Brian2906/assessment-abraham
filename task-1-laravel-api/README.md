# Tarea 1 - API Laravel - Entidades

API CRUD para gestionar entidades con `id, nombre, descripcion, estado (activo/inactivo), fecha_creacion`.

## Instalación

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
