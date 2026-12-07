<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Controlador para manejar las Tareas
// Aquí se listan, crean, ven, actualizan y borran las tareas
// Solo cada usuario puede ver sus propias tareas
class TaskController extends Controller
{
    // Muestra todas las tareas del usuario que está logueado
    // GET /entidades
    public function index()
    {
        // Busca solo las tareas donde el user_id sea el del usuario actual
        return Task::where('user_id', Auth::id())->get();
    }

    // Muestra una sola tarea por su id
    // GET /entidades/{id}
    public function show($id)
    {
        // Busca la tarea por su id, pero solo si es del usuario logueado
        $task = Task::where('user_id', Auth::id())->find($id);

        // Si no la encuentra, regresa error de no encontrada
        if (!$task) {
            return response()->json(['message' => 'Entidad no encontrada'], 404);
        }

        // Si sí la encuentra, la regresa
        return $task;
    }

    // Crea una nueva tarea
    // POST /entidades
    public function store(Request $request)
    {
        // Valida que los datos vengan correctos
        // entidad_id es obligatorio y debe existir, titulo es obligatorio
        $data = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'entidad_id' => 'required|exists:entidades,id',
            'titulo' => 'required|string',
            'descripcion' => 'nullable|string',
            'completada' => 'boolean',
        ]);

        // Le asigna la tarea al usuario que está logueado
        $data['user_id'] = Auth::id();

        // Guarda la tarea en la base de datos
        return Task::create($data);
    }

    // Actualiza una tarea que ya existe
    // PUT /entidades/{id}
    public function update(Request $request, $id)
    {
        // Busca la tarea por su id, solo si es del usuario logueado
        $task = Task::where('user_id', Auth::id())->find($id);

        // Si no la encuentra, regresa error de no encontrada
        if (!$task) {
            return response()->json(['message' => 'Entidad no encontrada'], 404);
        }

        // Actualiza la tarea con los datos nuevos
        $task->update($request->all());

        // Regresa la tarea ya actualizada
        return $task;
    }

    // Elimina una tarea
    // DELETE /entidades/{id}
    public function destroy($id)
    {
        // Busca la tarea por su id, solo si es del usuario logueado
        $task = Task::where('user_id', Auth::id())->find($id);

        // Si no la encuentra, regresa error de no encontrada
        if (!$task) {
            return response()->json(['message' => 'Entidad no encontrada'], 404);
        }

        // Borra la tarea de la base de datos
        $task->delete();

        // Regresa mensaje de que ya se eliminó
        return response()->json(['message' => 'Entidad eliminada']);
    }
}
