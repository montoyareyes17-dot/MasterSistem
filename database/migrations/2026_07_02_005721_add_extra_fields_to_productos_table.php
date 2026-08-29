<?php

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
        Schema::table('productos', function (Blueprint $table) {
            $table->string('categoria')->nullable()->after('nombre');
            $table->string('codigo_barras')->nullable()->after('sku');
            $table->decimal('stock_minimo', 12, 2)->default(0)->after('stock_actual');
            $table->boolean('afecto_igv')->default(true)->after('activo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->dropColumn(['categoria', 'codigo_barras', 'stock_minimo', 'afecto_igv']);
        });
    }
};
