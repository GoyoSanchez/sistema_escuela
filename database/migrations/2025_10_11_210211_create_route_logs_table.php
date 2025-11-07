<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('route_logs', function (Blueprint $table) {
            $table->id(); // ID principal
            $table->string('usuario_cedula', 12); 
            $table->foreign('usuario_cedula')
                ->references('cedula') // Referencia a la columna 'cedula'
                ->on('usuarios')       // En la tabla 'usuario'
                ->onUpdate('cascade')
                ->onDelete('cascade');
                  
            $table->string('user_name'); // Nombre del usuario
            $table->string('user_role'); // Rol del usuario
            $table->string('route_path', 500); // La ruta visitada
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('route_logs');
    }
};
