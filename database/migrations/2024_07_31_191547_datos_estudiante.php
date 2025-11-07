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
        Schema::create('grado_estudiante', function (Blueprint $table) {
            $table -> string("cedula", 20)->primary();
            $table -> string("grado", 20);
            $table -> string("seccion", 1);
            $table -> string("escolaridad", 20);

            // Clave foránea
            $table  -> foreign("cedula")
                    -> references("cedula")
                    -> on("estudiantes")
                    -> onUpdate("cascade")
                    -> onDelete("cascade");
        });


        Schema::create('historial_grados_estudiantes', function (Blueprint $table) {

            $table -> id();
            $table -> string("cedula", 20);
            $table -> string("grado", 20);
            $table -> string("seccion", 1);
            $table -> integer("año_inicio");
            $table -> integer("año_fin");

            // Clave foránea
            $table  -> foreign("cedula")
                    -> references("cedula")
                    -> on("estudiantes")
                    -> onUpdate("cascade")
                    -> onDelete("cascade");
        });


        Schema::create('tallas', function (Blueprint $table) {

            $table -> string("cedula", 20)->primary();
            $table -> string("camisa", 20);
            $table -> string("pantalon", 20);
            $table -> string("zapatos", 20);

            // Clave foránea
            $table  -> foreign("cedula")
                    -> references("cedula")
                    -> on("estudiantes")
                    -> onUpdate("cascade")
                    -> onDelete("cascade");
        });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("grado_estudiante");
        Schema::dropIfExists("historial_grados_estudiantes");
        Schema::dropIfExists("tallas");
    }
};
