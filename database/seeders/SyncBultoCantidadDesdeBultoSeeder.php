<?php

namespace Database\Seeders;

use App\Models\ProductoTodotex;
use Illuminate\Database\Seeder;

/**
 * Corrige `bulto_cantidad` (multiplicador del precio por bulto) tomando el número
 * del texto de la columna `bulto`:
 *   "4 Cajas" → 4, "8" → 8, "Rollo" / "Kilogramo" / vacío → 1.
 * El texto de `bulto` no se modifica. Se puede correr más de una vez.
 *
 *   php artisan db:seed --class=SyncBultoCantidadDesdeBultoSeeder --force
 */
class SyncBultoCantidadDesdeBultoSeeder extends Seeder
{
    public function run(): void
    {
        $actualizados = ProductoTodotex::recalcularBultoCantidades();

        $this->command?->info("Productos con bulto_cantidad corregido: {$actualizados}");
    }
}
