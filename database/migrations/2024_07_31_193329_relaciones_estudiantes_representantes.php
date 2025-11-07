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
        Schema::create("parentescos", function (Blueprint $table) {
            $table -> id("id_parentesco");
            $table -> string("parentesco", 50);
        });


        Schema::create("relacion_alumno_representante", function (Blueprint $table) {
            $table -> id("id_relacion");
            $table -> string("cedula_estudiante", 20) -> unique();
            $table -> string("cedula_representante", 20);
            $table -> unsignedBigInteger("id_parentesco");

            // Claves foráneas
            $table  -> foreign("cedula_estudiante")
                    -> references("cedula")
                    -> on("estudiantes")
                    -> onUpdate("cascade")
                    -> onDelete("cascade");

            $table  -> foreign("cedula_representante")
                    -> references("cedula")
                    -> on("representantes")
                    -> onUpdate("cascade");

            $table  -> foreign("id_parentesco")
                    -> references("id_parentesco")
                    -> on("parentescos");

        });

        Schema::create("comentarios_estudiantes", function (Blueprint $table) {
            $table -> id();
            $table -> string("cedula", 20);
            $table -> text("comentario");
            $table -> timestamp("fecha_registro")->useCurrent();

            $table  -> foreign("cedula")
                    -> references("cedula")
                    -> on("estudiantes")
                    -> onUpdate("cascade")
                    -> onDelete("cascade");
        });

        Schema::create("comentarios_representantes", function (Blueprint $table) {
            $table -> id();
            $table -> string("cedula", 20);
            $table -> text("comentario");
            $table -> timestamp("fecha_registro")->useCurrent();

            $table  -> foreign("cedula")
                    -> references("cedula")
                    -> on("representantes")
                    -> onUpdate("cascade")
                    -> onDelete("cascade");
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("parentescos");
        Schema::dropIfExists("relacion_alumno_representante");
        Schema::dropIfExists("comentarios_estudiantes");
        Schema::dropIfExists("comentarios_representantes");
    }
};
