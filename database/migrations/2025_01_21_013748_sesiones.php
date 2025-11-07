<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecutar las migraciones.
     *
     * Crea la tabla 'sesiones' para almacenar las sesiones de los usuarios
     * en la base de datos, lo que permite la gestión y persistencia de las sesiones.
     */
    public function up(): void
    {
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();  // ID único de la sesión
            $table->foreignId('user_id')->nullable()->index();  // Referencia al ID del usuario asociado con la sesión
            $table->string('ip_address', 45)->nullable();  // Dirección IP del usuario (opcional)
            $table->text('user_agent')->nullable();  // Agente de usuario (información del navegador)
            $table->longText('payload');  // Datos de la sesión serializados
            $table->integer('last_activity')->index();  // Timestamp de la última actividad en la sesión
        });
    }

    /**
     * Deshacer la migración.
     *
     * Elimina la tabla 'sesiones' si la migración es revertida.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
    }
};
