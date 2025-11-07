<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecutar las migraciones.
     *
     * Crea la tabla 'roles' que contiene los roles de los usuarios.
     * Cada rol tiene un ID único y un nombre que lo identifica.
     */
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id('id_rol');  // Clave primaria de la tabla roles
            $table->string('nombre');  // Nombre del rol (ejemplo: Admin, Secretaria, etc.)
        });
    }

    /**
     * Deshacer la migración.
     *
     * Elimina la tabla 'roles' si la migración es revertida.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
