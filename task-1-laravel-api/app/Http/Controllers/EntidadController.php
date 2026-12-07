<?php

namespace App\Http\Controllers;

use App\Models\Entidad;
use Illuminate\Http\Request;

// Controlador para manejar las Entidades
// Aquí están las funciones para listar, crear, ver, actualizar y borrar
class EntidadController extends Controller
{
    // Muestra todas las entidades guardadas
    public function index()
    {
        // Trae todas las entidades de la base de datos
        return Entidad::all();
    }

    // Crea una nueva entidad
    public function store(Request $request)
    {
        // Valida que los datos vengan correctos
        // nombre es obligatorio, los demás son opcionales
        $data = $request->validate([
            'nombre' => 'required|string',
            'descripcion' => 'nullable|string',
            'estado' => 'nullable|string',
        ]);

        // Guarda la entidad en la base de datos
        return Entidad::create($data);
    }

    // Muestra una sola entidad por su id
    public function show(Entidad $entidad)
    {
        // Regresa la entidad que se encontró
        return $entidad;
    }

    // Actualiza una entidad que ya existe
    public function update(Request $request, Entidad $entidad)
    {
        // Actualiza la entidad con los datos nuevos que vienen en la petición
        $entidad->update($request->all());

        // Regresa la entidad ya actualizada
        return $entidad;
    }

    // Elimina una entidad
    public function destroy(Entidad $entidad)
    {
        // Borra la entidad de la base de datos
        $entidad->delete();

        // Regresa un mensaje de confirmación
        return response()->json(['message' => 'Eliminado']);
    }
}
