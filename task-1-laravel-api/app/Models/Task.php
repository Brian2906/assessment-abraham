<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Modelo de la Tarea
// Representa la tabla de tareas en la base de datos
class Task extends Model
{
    // Permite usar fábricas para crear tareas de prueba
    use HasFactory;

    // Campos que sí se pueden llenar al crear o actualizar una tarea
    protected $fillable = [
        'nombre',
        'descripcion',
        'estado',
    ];
}
