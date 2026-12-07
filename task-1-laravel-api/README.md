# Tarea 1 - API REST en Laravel

API para gestionar tareas, con autenticacion por token.

## Endpoints

- POST /api/register - Registrar usuario
- POST /api/login - Iniciar sesion
- GET /api/tasks - Listar tareas del usuario
- POST /api/tasks - Crear tarea
- PUT /api/tasks/{id} - Actualizar tarea
- DELETE /api/tasks/{id} - Eliminar tarea

## Modelo Task

- id
- user_id
- title
- description
- status: pending | in_progress | completed
- due_date

## Reglas

- Solo el usuario dueño puede ver, editar o eliminar sus tareas.
- El titulo es obligatorio.
- El status solo acepta los 3 valores permitidos.

## Como correrlo

1. composer install
2. cp .env.example .env
3. php artisan key:generate
4. php artisan migrate
5. php artisan serve
