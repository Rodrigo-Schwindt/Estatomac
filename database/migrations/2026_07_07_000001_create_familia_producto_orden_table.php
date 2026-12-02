<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('familia_producto_orden', function (Blueprint $table) {
            $table->unsignedBigInteger('familia_id');
            $table->unsignedBigInteger('producto_id');
            $table->unsignedInteger('orden')->nullable();
            $table->primary(['familia_id', 'producto_id']);
            $table->foreign('familia_id')->references('id')->on('familias')->onDelete('cascade');
            $table->foreign('producto_id')->references('id')->on('productos_todotex')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('familia_producto_orden');
    }
};
