<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecutar la migración: agregar columna 'activo' a la tabla 'personal'
     */
    public function up(): void
    {
        Schema::table('personal', function (Blueprint $table) {
            // Agrega un campo booleano 'activo' después de la columna 'foto'
            // Valor por defecto: 1 (activo)
            // Los registros existentes quedarán con activo = 1
            $table->boolean('activo')->default(1)->after('foto');
        });
    }

    /**
     * Revertir la migración: eliminar la columna 'activo'
     */
    public function down(): void
    {
        Schema::table('personal', function (Blueprint $table) {
            $table->dropColumn('activo');
        });
    }
};