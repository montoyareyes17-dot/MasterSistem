<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $now = now();

        $productos = DB::table('productos')->where('stock_actual', '>', 0)->get();

        $almacenPorEmpresa = [];

        foreach ($productos as $producto) {
            $companyId = $producto->company_id;

            if (! isset($almacenPorEmpresa[$companyId])) {
                $almacen = DB::table('almacenes')->where('company_id', $companyId)->orderByDesc('es_principal')->first();

                if (! $almacen) {
                    $almacenId = DB::table('almacenes')->insertGetId([
                        'company_id' => $companyId,
                        'nombre' => 'Almacén Principal',
                        'es_principal' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                } else {
                    $almacenId = $almacen->id;
                }

                $almacenPorEmpresa[$companyId] = $almacenId;
            }

            $almacenId = $almacenPorEmpresa[$companyId];

            DB::table('stocks')->insert([
                'company_id' => $companyId,
                'producto_id' => $producto->id,
                'almacen_id' => $almacenId,
                'cantidad' => $producto->stock_actual,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('movimientos_stock')->insert([
                'company_id' => $companyId,
                'producto_id' => $producto->id,
                'almacen_id' => $almacenId,
                'user_id' => null,
                'tipo' => 'ingreso',
                'cantidad' => $producto->stock_actual,
                'stock_resultante' => $producto->stock_actual,
                'motivo' => 'Saldo inicial (migración a control de stock por almacén)',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('movimientos_stock')->where('motivo', 'like', 'Saldo inicial%')->delete();
        DB::table('stocks')->truncate();
    }
};
