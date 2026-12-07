<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // GET /entidades
    public function index()
    {
        return response()->json(Task::all());
    }

    // GET /entidades/{id}
    public function show($id)
    {
        $task = Task::find($id);

        if (!$task) {
            return response()->json(['message' => 'Entidad no encontrada'], 404);
        }

        return response()->json($task);
    }

    // POST /entidades
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'estado' => 'required|in:activo,inactivo',
        ]);

        $task = Task::create($validated);

        return response()->json($task, 201);
    }

    // PUT /entidades/{id}
    public function update(Request $request, $id)
    {
        $task = Task::find($id);

        if (!$task) {
            return response()->json(['message' => 'Entidad no encontrada'], 404);
        }

        $validated = $request->validate([
            'nombre' => 'sometimes|required|string|max:255',
            'descripcion' => 'nullable|string',
            'estado' => 'sometimes|required|in:activo,inactivo',
        ]);

        $task->update($validated);

        return response()->json($task);
    }

    // DELETE /entidades/{id}
    public function destroy($id)
    {
        $task = Task::find($id);

        if (!$task) {
            return response()->json(['message' => 'Entidad no encontrada'], 404);
        }

        $task->delete();

        return response()->json(['message' => 'Entidad eliminada']);
    }
}
