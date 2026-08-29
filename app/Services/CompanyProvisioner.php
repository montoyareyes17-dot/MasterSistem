<?php

namespace App\Services;

use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Crea una empresa nueva junto con su primer usuario administrador
 * (acceso total a todos los módulos), tanto desde el auto-registro
 * como desde el panel del superadmin.
 */
class CompanyProvisioner
{
    public static function provision(array $companyData, array $adminData): User
    {
        return DB::transaction(function () use ($companyData, $adminData) {
            $company = Company::create($companyData);

            app(PermissionRegistrar::class)->setPermissionsTeamId($company->id);

            $adminRole = Role::create(['name' => 'admin', 'guard_name' => 'web', 'company_id' => $company->id]);
            $adminRole->givePermissionTo(array_keys(config('module_permissions')));

            $user = User::create([
                'company_id' => $company->id,
                'name' => $adminData['name'],
                'username' => $adminData['username'],
                'email' => $adminData['email'],
                'password' => Hash::make($adminData['password']),
            ]);

            $user->assignRole('admin');

            return $user;
        });
    }
}
