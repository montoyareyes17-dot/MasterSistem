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
        Schema::table('companies', function (Blueprint $table) {
            $table->string('modo_sunat', 10)->default('beta');
            $table->string('certificado_path')->nullable();
            $table->text('certificado_clave')->nullable();
            $table->string('usuario_sol', 20)->nullable();
            $table->text('clave_sol')->nullable();
            $table->string('serie_boleta', 4)->default('B001');
            $table->unsignedInteger('correlativo_boleta')->default(0);
            $table->string('serie_factura', 4)->default('F001');
            $table->unsignedInteger('correlativo_factura')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn([
                'modo_sunat',
                'certificado_path',
                'certificado_clave',
                'usuario_sol',
                'clave_sol',
                'serie_boleta',
                'correlativo_boleta',
                'serie_factura',
                'correlativo_factura',
            ]);
        });
    }
};
