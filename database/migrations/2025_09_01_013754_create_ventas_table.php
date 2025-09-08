<?php
// 2025_09_01_013754_create_ventas_table.php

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
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained('tickets')->onDelete('cascade');
            $table->string('numero_venta')->unique();
            $table->date('fecha_venta');
            $table->time('hora_venta');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('propina', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->enum('forma_pago', ['efectivo', 'tarjeta', 'mixto']);
            $table->decimal('pago_efectivo', 10, 2)->default(0);
            $table->decimal('pago_tarjeta', 10, 2)->default(0);
            $table->decimal('cambio', 10, 2)->default(0);
            $table->foreignId('mesa_id')->nullable()->constrained('mesas')->onDelete('set null');
            $table->enum('tipo_venta', ['mesa', 'para_llevar']);
            $table->enum('estado', ['completada', 'anulada'])->default('completada');
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};