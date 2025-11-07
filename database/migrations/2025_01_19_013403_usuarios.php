<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crea la tabla 'usuarios' que contiene los detalles de los usuarios,
     * incluyendo su nombre, cédula, contraseña y rol.
     */
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->string('cedula', 12)->primary();  // Cédula como clave primaria, máx. 15 caracteres
            $table->string('name');  // Nombre completo del usuario
            $table->string('password');  // Contraseña
            $table->unsignedBigInteger("id_rol");  // ID del rol del usuario
            $table->boolean('ha_configurado_contraseña')->default(false);  // Indica si el usuario ha completado las preguntas de seguridad y asignado contraseña
            $table->boolean('activo')->default(true);  // Estado del usuario
            $table->timestamps();  // Campos created_at y updated_at
            
            $table  -> foreign("id_rol")
                    -> references("id_rol")
                    -> on("roles");
        });
    }

    /**
     * Deshacer la migración.
     *
     * Elimina la tabla 'usuarios' si la migración es revertida.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
