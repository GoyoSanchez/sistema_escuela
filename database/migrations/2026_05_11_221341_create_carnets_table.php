<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Crea la tabla 'carnets' para registrar cada carnet emitido.
     */
    public function up(): void
    {
        Schema::create('carnets', function (Blueprint $table) {
            $table->id();                               // ID único del carnet
            $table->enum('tipo', ['estudiante', 'personal']); // Tipo de carnet
            $table->string('cedula', 20);               // Cédula de la persona
            $table->string('numero_carnet', 50)->unique(); // Número único del carnet
            $table->string('foto')->nullable();          // Ruta de la foto
            $table->date('fecha_emision');               // Fecha de emisión
            $table->date('fecha_vencimiento')->nullable(); // Vencimiento (opcional)
            $table->unsignedBigInteger('emitido_por')->nullable(); // ID del usuario que emitió
            $table->boolean('activo')->default(true);     // Carnet activo (true) o anulado
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carnets');
    }
};