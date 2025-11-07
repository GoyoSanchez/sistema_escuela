<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecutar las migraciones.
     *
     * Crea la tabla 'password_resets' para almacenar los tokens de
     * restablecimiento de contraseñas.
     */
    public function up(): void
    {
        Schema::create('password_resets', function (Blueprint $table) {
            $table->string('email')->index();  // Campo para el correo electrónico del usuario
            $table->string('token');  // Campo para el token de restablecimiento
            $table->timestamp('created_at')->nullable();  // Campo para la fecha de creación del token
        });
    }

    /**
     * Deshacer la migración.
     *
     * Elimina la tabla 'password_resets' si la migración es revertida.
     */
    public function down(): void
    {
        Schema::dropIfExists('password_resets');
    }
};
