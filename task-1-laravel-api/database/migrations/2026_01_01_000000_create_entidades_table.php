<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migración para crear la tabla de Entidades en la base de datos
return new class extends Migration
{
    // Se ejecuta cuando se corre la migración
    // Aquí se crea la tabla con sus columnas
    public function up(): void
    {
        Schema::create('entidades', function (Blueprint $table) {
            // Identificador único de cada entidad
            $table->id();
            // Nombre de la entidad
            $table->string('nombre');
            // Descripción de la entidad, puede ir vacía
            $table->text('descripcion')->nullable();
            // Estado de la entidad, por defecto es activo
            $table->string('estado')->default('activo');
            // Fecha en la que se creó, se pone sola la fecha actual
            $table->timestamp('fecha_creacion')->useCurrent();
        });
    }

    // Se ejecuta cuando se revierte la migración
    // Aquí se borra la tabla
    public function down(): void
    {
        Schema::dropIfExists('entidades');
    }
};
