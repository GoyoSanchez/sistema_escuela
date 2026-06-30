<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('personal', function (Blueprint $table) {
            // Agregar los campos faltantes
            if (!Schema::hasColumn('personal', 'codigo_trabajador')) {
                $table->string('codigo_trabajador', 50)->nullable()->unique()->after('cedula');
            }
            if (!Schema::hasColumn('personal', 'fecha_ingreso')) {
                $table->date('fecha_ingreso')->nullable()->after('departamento');
            }
            if (!Schema::hasColumn('personal', 'id_estado')) {
                $table->unsignedBigInteger('id_estado')->nullable()->after('fecha_ingreso');
            }
            if (!Schema::hasColumn('personal', 'id_municipio')) {
                $table->unsignedBigInteger('id_municipio')->nullable()->after('id_estado');
            }
            if (!Schema::hasColumn('personal', 'id_parroquia')) {
                $table->unsignedBigInteger('id_parroquia')->nullable()->after('id_municipio');
            }

            // Claves foráneas
            $table->foreign('id_estado')->references('id_estado')->on('estados')->onDelete('set null');
            $table->foreign('id_municipio')->references('id_municipio')->on('municipios')->onDelete('set null');
            $table->foreign('id_parroquia')->references('id')->on('parroquias')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('personal', function (Blueprint $table) {
            $table->dropForeign(['id_estado']);
            $table->dropForeign(['id_municipio']);
            $table->dropForeign(['id_parroquia']);
            $table->dropColumn(['codigo_trabajador', 'fecha_ingreso', 'id_estado', 'id_municipio', 'id_parroquia']);
        });
    }
};