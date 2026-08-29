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
            $table->string('direccion')->nullable()->after('ruc');
            $table->string('telefono')->nullable()->after('direccion');
            $table->string('email')->nullable()->after('telefono');
            $table->string('web')->nullable()->after('email');
            $table->unsignedSmallInteger('dias_vigencia_cotizacion')->default(7)->after('web');
            $table->string('logo_posicion')->default('izquierda')->after('logo_path');
            $table->text('datos_bancarios')->nullable()->after('logo_posicion');
            $table->string('qr_pago_path')->nullable()->after('datos_bancarios');
            $table->text('terminos_condiciones')->nullable()->after('qr_pago_path');
            $table->string('firma_path')->nullable()->after('terminos_condiciones');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn([
                'direccion',
                'telefono',
                'email',
                'web',
                'dias_vigencia_cotizacion',
                'logo_posicion',
                'datos_bancarios',
                'qr_pago_path',
                'terminos_condiciones',
                'firma_path',
            ]);
        });
    }
};
