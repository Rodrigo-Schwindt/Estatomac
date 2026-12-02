<?php

use App\Models\ProductoTodotex;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('productos_todotex', function (Blueprint $table) {
            $table->boolean('solo_bulto')->default(false)->after('bulto_cantidad');
        });

        // Carga inicial: los productos con presentación "Termo de ..." quedan como solo bulto.
        $ids = [];
        DB::table('productos_todotex')
            ->select('id', 'presentacion')
            ->where('presentacion', 'like', '%termo%')
            ->orderBy('id')
            ->each(function ($p) use (&$ids) {
                if (ProductoTodotex::esSoloPorBulto($p->presentacion)) {
                    $ids[] = $p->id;
                }
            });

        foreach (array_chunk($ids, 500) as $chunk) {
            DB::table('productos_todotex')->whereIn('id', $chunk)->update(['solo_bulto' => true]);
        }
    }

    public function down(): void
    {
        Schema::table('productos_todotex', function (Blueprint $table) {
            $table->dropColumn('solo_bulto');
        });
    }
};
