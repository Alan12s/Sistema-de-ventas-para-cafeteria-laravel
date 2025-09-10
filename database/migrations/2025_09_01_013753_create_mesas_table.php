<?php

// ===============================================
// 1. 2025_09_01_013753_create_mesas_table.php
// ===============================================
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mesas', function (Blueprint $table) {
            $table->id();
            $table->integer('numero')->unique();
            $table->integer('capacidad')->default(4);
            $table->boolean('activa')->default(true);
            $table->enum('estado', ['libre', 'ocupada', 'reservada'])->default('libre');
            $table->timestamps();
        });

        // Insertar las 5 mesas iniciales
        DB::table('mesas')->insert([
            ['numero' => 1, 'capacidad' => 4, 'activa' => true, 'estado' => 'libre', 'created_at' => now(), 'updated_at' => now()],
            ['numero' => 2, 'capacidad' => 4, 'activa' => true, 'estado' => 'libre', 'created_at' => now(), 'updated_at' => now()],
            ['numero' => 3, 'capacidad' => 4, 'activa' => true, 'estado' => 'libre', 'created_at' => now(), 'updated_at' => now()],
            ['numero' => 4, 'capacidad' => 4, 'activa' => true, 'estado' => 'libre', 'created_at' => now(), 'updated_at' => now()],
            ['numero' => 5, 'capacidad' => 4, 'activa' => true, 'estado' => 'libre', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('mesas');
    }
};