<?php

use App\Models\ProductoTodotex;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Reemplaza el flag `solo_bulto` por `modo_venta` (normal | caja | solo_bulto).
 *  - Los que ya estaban en solo_bulto = 1 quedan como "solo_bulto" (se respeta lo elegido en el admin).
 *  - Los que tienen presentación con "caja"/"cajas" quedan como "caja".
 *  - El resto queda "normal".
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('productos_todotex', function (Blueprint $table) {
            $table->string('modo_venta', 20)->default(ProductoTodotex::MODO_NORMAL)->after('bulto_cantidad');
        });

        DB::table('productos_todotex')
            ->where('solo_bulto', true)
            ->update(['modo_venta' => ProductoTodotex::MODO_SOLO_BULTO]);

        $cajaIds = [];
        DB::table('productos_todotex')
            ->select('id', 'presentacion')
            ->where('modo_venta', ProductoTodotex::MODO_NORMAL)
            ->where('presentacion', 'like', '%caja%')
            ->orderBy('id')
            ->each(function ($p) use (&$cajaIds) {
                if (ProductoTodotex::esCaja($p->presentacion)) {
                    $cajaIds[] = $p->id;
                }
            });

        foreach (array_chunk($cajaIds, 500) as $chunk) {
            DB::table('productos_todotex')->whereIn('id', $chunk)->update(['modo_venta' => ProductoTodotex::MODO_CAJA]);
        }

        Schema::table('productos_todotex', function (Blueprint $table) {
            $table->dropColumn('solo_bulto');
        });
    }

    public function down(): void
    {
        Schema::table('productos_todotex', function (Blueprint $table) {
            $table->boolean('solo_bulto')->default(false)->after('bulto_cantidad');
        });

        DB::table('productos_todotex')
            ->where('modo_venta', ProductoTodotex::MODO_SOLO_BULTO)
            ->update(['solo_bulto' => true]);

        Schema::table('productos_todotex', function (Blueprint $table) {
            $table->dropColumn('modo_venta');
        });
    }
};
