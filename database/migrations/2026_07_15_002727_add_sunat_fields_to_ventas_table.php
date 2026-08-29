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
        Schema::table('ventas', function (Blueprint $table) {
            $table->string('serie', 4)->nullable();
            $table->unsignedInteger('correlativo')->nullable();
            $table->string('estado_sunat', 15)->default('NO_APLICA');
            $table->string('sunat_codigo_respuesta', 10)->nullable();
            $table->text('sunat_descripcion_respuesta')->nullable();
            $table->string('hash_cdr', 100)->nullable();
            $table->string('xml_path')->nullable();
            $table->string('cdr_path')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->dropColumn([
                'serie',
                'correlativo',
                'estado_sunat',
                'sunat_codigo_respuesta',
                'sunat_descripcion_respuesta',
                'hash_cdr',
                'xml_path',
                'cdr_path',
            ]);
        });
    }
};
