<?php

// 5. Actualización de la tabla detalle_tickets
// 2025_09_07_000005_update_detalle_tickets_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detalle_tickets', function (Blueprint $table) {
            $table->enum('estado', ['pendiente', 'servido', 'cancelado'])->default('pendiente')->change();
            $table->text('observaciones')->nullable()->after('estado');
        });
    }

    public function down(): void
    {
        Schema::table('detalle_tickets', function (Blueprint $table) {
            $table->enum('estado', ['pendiente', 'vendido'])->default('pendiente')->change();
            $table->dropColumn('observaciones');
        });
    }
};