<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('preguntas_seguridad', function (Blueprint $table) {
            $table->id();
            $table->string('question');  // Pregunta de seguridad
        });
    }

    public function down()
    {
        Schema::dropIfExists('preguntas_seguridad');
    }
};