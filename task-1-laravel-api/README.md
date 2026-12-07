<!-- Tarea 1 - API Laravel - Entidades y Tareas -->
<!-- Este archivo es la documentación del proyecto, explica qué hace y cómo usarlo -->

# Tarea 1 - API Laravel - Entidades

<!-- Descripción general del proyecto -->
<!-- API CRUD para gestionar entidades y tareas -->
API CRUD para gestionar entidades con `id, nombre, descripcion, estado (activo/inactivo), fecha_creacion`.

## Instalación

<!-- Pasos para instalar y correr el proyecto en tu compu -->
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
