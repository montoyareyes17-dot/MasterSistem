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
        $obsoleteRoleIds = DB::table('roles')
            ->whereIn('name', ['vendedor', 'almacenero'])
            ->pluck('id');

        DB::table('model_has_roles')->whereIn('role_id', $obsoleteRoleIds)->delete();
        DB::table('role_has_permissions')->whereIn('role_id', $obsoleteRoleIds)->delete();
        DB::table('roles')->whereIn('id', $obsoleteRoleIds)->delete();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Los roles vendedor/almacenero no se recrean; el modelo de permisos
        // por usuario reemplaza estos roles fijos.
    }
};
