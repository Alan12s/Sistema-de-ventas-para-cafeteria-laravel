<?php
// 2025_09_01_013753_create_mesas_table.php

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
        Schema::create('mesas', function (Blueprint $table) {
            $table->id();
            $table->integer('numero')->unique(); // Número identificador de la mesa
            $table->integer('capacidad')->default(4); // Cantidad de personas
            $table->boolean('activa')->default(true); // Mesa disponible para uso
            $table->enum('estado', ['libre', 'ocupada', 'reservada'])->default('libre');
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mesas');
    }
};