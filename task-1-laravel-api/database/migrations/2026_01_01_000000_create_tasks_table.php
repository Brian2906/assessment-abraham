<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migración para crear la tabla de Tareas en la base de datos
return new class extends Migration
{
    // Se ejecuta cuando se corre la migración
    // Aquí se crea la tabla con sus columnas
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            // Identificador único de cada tarea
            $table->id();
            // Nombre de la tarea
            $table->string('nombre');
            // Descripción de la tarea, puede ir vacía
            $table->text('descripcion')->nullable();
            // Estado de la tarea, solo puede ser activo o inactivo
            $table->enum('estado', ['activo', 'inactivo'])->default('activo');
            // Fecha de creacion de la tarea
            $table->timestamp('fecha_creacion')->useCurrent();
            // Fecha de ultima actualizacion, puede ir vacia al crear
            $table->timestamp('updated_at')->nullable();
        });
    }

    // Se ejecuta cuando se revierte la migración
    // Aquí se borra la tabla
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
