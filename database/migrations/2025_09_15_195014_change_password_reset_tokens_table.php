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
        Schema::table('password_reset_tokens', function (Blueprint $table) {
            // Elimina el campo 'email' si existe
            if (Schema::hasColumn('password_reset_tokens', 'email')) {
                $table->dropColumn('email');
            }
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('password_reset_tokens', function (Blueprint $table) {
            //Esto revierte el cambio
            if (Schema::hasColumn('password_reset_tokens', 'cedula')) {
                $table->dropColumn('cedula');
            }
            $table->string('email')->unique();
        });
    }
};
