<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Modelo de la Entidad
// Representa la tabla de entidades en la base de datos
class Entidad extends Model
{
    // No usamos las columnas de fecha de creación y actualización automáticas
    public $timestamps = false;

    // Campos que sí se pueden llenar al crear o actualizar una entidad
    protected $fillable = [
        'nombre',
        'descripcion',
        'estado',
        'fecha_creacion',
    ];
}
