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
        Schema::table('clientes', function (Blueprint $table) {
            $table->string('tipo_documento', 10)->default('DNI')->after('company_id');
            $table->string('contacto')->nullable()->after('nombre');
            $table->string('whatsapp')->nullable()->after('telefono');
            $table->boolean('es_agente_retencion')->default(false)->after('direccion');
            $table->string('tipo_cobranza', 10)->default('CONTADO')->after('es_agente_retencion');
            $table->decimal('linea_credito', 12, 2)->nullable()->after('tipo_cobranza');
            $table->unsignedInteger('dias_credito')->nullable()->after('linea_credito');
            $table->boolean('activo')->default(true)->after('dias_credito');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clientes', function (Blueprint $table) {
            $table->dropColumn([
                'tipo_documento', 'contacto', 'whatsapp', 'es_agente_retencion',
                'tipo_cobranza', 'linea_credito', 'dias_credito', 'activo',
            ]);
        });
    }
};
