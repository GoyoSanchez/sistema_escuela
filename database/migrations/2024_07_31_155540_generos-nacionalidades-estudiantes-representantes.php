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
        Schema::create('generos', function (Blueprint $table) {
            $table->id("id_genero");
            $table->string("genero", 25);
        });

        Schema::create('nacionalidades', function (Blueprint $table) {
            $table->id("id_nacionalidad");
            $table->string("nacionalidad", 25);
        });

        Schema::create('estudiantes', function (Blueprint $table) {
            $table->id("id_estudiante");
            $table->string("cedula", 20)->unique();
            $table->string("nombres", 50);
            $table->string("apellidos", 50);
            $table->unsignedBigInteger("id_genero");
            $table->boolean("activo");
            $table->date("fecha_nacimiento");
            $table->text("lugar_nacimiento");
            $table->unsignedBigInteger("id_nacionalidad");
            $table->timestamp("fecha_registro")->useCurrent();

            // Claves foránea
            $table  -> foreign("id_genero")
                    -> references("id_genero")
                    -> on("generos");
            $table  -> foreign("id_nacionalidad")
                    -> references("id_nacionalidad")
                    -> on("nacionalidades");
        });

        Schema::create('representantes', function (Blueprint $table) {
            $table->id("id_representante");
            $table->string("cedula", 20)->unique();
            $table->string("nombres", 50);
            $table->string("apellidos", 50);
            $table->unsignedBigInteger("id_genero");
            $table->date("fecha_nacimiento");
            $table->text("lugar_nacimiento");
            $table->string("telefono", 20)->unique();
            $table->string("correo", 100)->unique();
            $table->unsignedBigInteger("id_nacionalidad");
            $table->timestamp("fecha_registro")->useCurrent();

            // Claves foránea
            $table  -> foreign("id_genero")
                    -> references("id_genero")
                    -> on("generos");
            $table  -> foreign("id_nacionalidad")
                    -> references("id_nacionalidad")
                    -> on("nacionalidades");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("generos");
        Schema::dropIfExists('nacionalidades');
        Schema::dropIfExists("estudiantes");
        Schema::dropIfExists("representantes");
    }
};
