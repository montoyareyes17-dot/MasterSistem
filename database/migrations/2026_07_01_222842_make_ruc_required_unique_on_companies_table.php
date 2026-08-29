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
        foreach (DB::table('companies')->whereNull('ruc')->orWhere('ruc', '')->get() as $company) {
            DB::table('companies')->where('id', $company->id)->update([
                'ruc' => 'PENDIENTE-'.$company->id,
            ]);
        }

        DB::statement('ALTER TABLE companies MODIFY ruc VARCHAR(20) NOT NULL');

        Schema::table('companies', function (Blueprint $table) {
            $table->unique('ruc');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropUnique(['ruc']);
        });

        DB::statement('ALTER TABLE companies MODIFY ruc VARCHAR(20) NULL');
    }
};
