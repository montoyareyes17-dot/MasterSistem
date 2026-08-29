<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->unsignedInteger('correlativo_nota_venta')->default(0);
        });

        // Backfill: que el contador arranque donde ya iban las Notas de Venta
        // existentes de cada empresa, para no reutilizar números ya emitidos.
        DB::table('ventas')
            ->select('company_id', DB::raw('COUNT(*) as total'))
            ->where('tipo_documento', 'NOTA_VENTA')
            ->groupBy('company_id')
            ->get()
            ->each(function ($fila) {
                DB::table('companies')
                    ->where('id', $fila->company_id)
                    ->update(['correlativo_nota_venta' => $fila->total]);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn('correlativo_nota_venta');
        });
    }
};
