<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Crea la tabla 'personal' para almacenar datos de obreros y administrativos.
     */
    public function up(): void
    {
        Schema::create('personal', function (Blueprint $table) {
            $table->id();                          // ID único autoincremental
            $table->string('cedula', 20)->unique(); // Cédula (única)
            $table->string('nombres', 100);        // Nombres completos
            $table->string('apellidos', 100);      // Apellidos
            $table->string('cargo', 100)->nullable(); // Ej: obrero, administrativo
            $table->string('departamento', 100)->nullable(); // Área
            $table->string('foto')->nullable();     // Ruta de la foto
            $table->timestamps();                   // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personal');
    }
};