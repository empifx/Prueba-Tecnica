<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehiculos', function (Blueprint $table) {
            // Esto agrega las columnas 'created_at' y 'updated_at'
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::table('vehiculos', function (Blueprint $table) {
            // Esto elimina las columnas en caso de rollback
            $table->dropTimestamps(); 
        });
    }
};