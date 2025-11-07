<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('respuestas_seguridad_usuarios', function (Blueprint $table) {
            $table->id(); 
            $table->string('usuario_cedula');  // Cédula del usuario (FK)
            $table->unsignedBigInteger('pregunta_id');  // ID de la pregunta de seguridad
            $table->string('respuesta_hash');  // Respuesta encriptada
            $table->integer('orden')->unsigned()->nullable(); // Orden de la pregunta
            $table->unique(['usuario_cedula', 'orden']); // Asegurar que cada usuario tenga un orden único
            
            // Clave foránea para la cédula del usuario
            $table->foreign('usuario_cedula')
                  ->references('cedula')
                  ->on('usuarios')
                  ->onUpdate("cascade")
                  ->onDelete('cascade');

            // Clave foránea para la pregunta de seguridad
            $table->foreign('pregunta_id')
                  ->references('id')
                  ->on('preguntas_seguridad')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('respuestas_seguridad_usuarios');
    }
};
