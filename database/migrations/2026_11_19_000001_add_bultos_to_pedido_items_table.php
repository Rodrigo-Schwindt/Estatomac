<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Guarda en cada ítem del pedido cuántos bultos y cuántas presentaciones sueltas
 * se compraron, y cuántas presentaciones trae el bulto, para informarlo al ERP.
 * `cantidad` sigue siendo el total de presentaciones (no cambia).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pedido_items', function (Blueprint $table) {
            $table->integer('cantidad_presentacion')->nullable()->after('cantidad');
            $table->integer('cantidad_bultos')->nullable()->after('cantidad_presentacion');
            $table->integer('presentaciones_por_bulto')->nullable()->after('cantidad_bultos');
        });
    }

    public function down(): void
    {
        Schema::table('pedido_items', function (Blueprint $table) {
            $table->dropColumn(['cantidad_presentacion', 'cantidad_bultos', 'presentaciones_por_bulto']);
        });
    }
};
