<?php
// 2025_09_01_013755_create_tickets_table.php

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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('numero_ticket')->unique(); // Número único del ticket
            $table->foreignId('mesa_id')->nullable()->constrained('mesas')->onDelete('set null'); // NULL para ventas para llevar
            $table->enum('tipo_venta', ['mesa', 'para_llevar'])->default('mesa');
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('propina', 10, 2)->default(0); // Propina agregada
            $table->decimal('total', 10, 2)->default(0); // Subtotal + propina
            $table->decimal('pago_efectivo', 10, 2)->default(0);
            $table->decimal('pago_tarjeta', 10, 2)->default(0);
            $table->enum('estado', ['abierto', 'cerrado', 'anulado'])->default('abierto');
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};