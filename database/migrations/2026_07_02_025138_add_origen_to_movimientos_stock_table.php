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
        Schema::table('movimientos_stock', function (Blueprint $table) {
            $table->string('origen', 20)->default('ajuste')->after('tipo');
            $table->unsignedBigInteger('origen_id')->nullable()->after('origen');
        });

        // 'tipo' pasa de ingreso/ajuste a ser pura dirección: ingreso/salida.
        // Todo lo existente hasta ahora fue manual, así que su origen es 'ajuste'.
        DB::table('movimientos_stock')
            ->where('tipo', 'ajuste')
            ->where('cantidad', '<', 0)
            ->update(['tipo' => 'salida']);

        DB::table('movimientos_stock')
            ->where('tipo', 'ajuste')
            ->where('cantidad', '>=', 0)
            ->update(['tipo' => 'ingreso']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('movimientos_stock', function (Blueprint $table) {
            $table->dropColumn(['origen', 'origen_id']);
        });
    }
};
