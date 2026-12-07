<?php

namespace App\Http\Controllers;

use App\Models\Entidad;
use Illuminate\Http\Request;

class EntidadController extends Controller
{
    public function index()
    {
        return Entidad::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string',
            'descripcion' => 'nullable|string',
            'estado' => 'nullable|string',
        ]);

        return Entidad::create($data);
    }

    public function show(Entidad $entidad)
    {
        return $entidad;
    }

    public function update(Request $request, Entidad $entidad)
    {
        $entidad->update($request->all());
        return $entidad;
    }

    public function destroy(Entidad $entidad)
    {
        $entidad->delete();
        return response()->json(['message' => 'Eliminado']);
    }
}
