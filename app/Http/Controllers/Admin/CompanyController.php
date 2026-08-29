<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use App\Services\CompanyProvisioner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\PermissionRegistrar;

class CompanyController extends Controller
{
    public function index(): View
    {
        $companies = Company::withCount('users')->orderBy('razon_social')->paginate(15);

        return view('admin.companies.index', compact('companies'));
    }

    public function create(): View
    {
        return view('admin.companies.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'razon_social' => ['required', 'string', 'max:150'],
            'ruc' => ['required', 'string', 'regex:/^(10|15|17|20)\d{9}$/', 'unique:companies,ruc'],
            'admin_name' => ['required', 'string', 'max:100'],
            'admin_username' => ['required', 'string', 'max:50', 'alpha_dash'],
            'admin_email' => ['required', 'email', 'max:150'],
            'admin_password' => ['required', 'string', 'min:8'],
        ], [
            'ruc.regex' => 'El RUC debe tener 11 dígitos y empezar con 10, 15, 17 o 20.',
        ]);

        CompanyProvisioner::provision(
            companyData: [
                'razon_social' => $data['razon_social'],
                'ruc' => $data['ruc'],
            ],
            adminData: [
                'name' => $data['admin_name'],
                'username' => $data['admin_username'],
                'email' => $data['admin_email'],
                'password' => $data['admin_password'],
            ],
        );

        return redirect()->route('admin.companies.index')->with('status', 'Empresa creada correctamente.');
    }

    public function edit(Company $company): View
    {
        // Los roles se guardan por team (company_id); para listar los roles
        // de los usuarios de ESTA empresa hay que ubicarse en su contexto.
        app(PermissionRegistrar::class)->setPermissionsTeamId($company->id);

        $company->load('users');

        return view('admin.companies.edit', compact('company'));
    }

    public function update(Request $request, Company $company): RedirectResponse
    {
        $data = $request->validate([
            'razon_social' => ['required', 'string', 'max:150'],
            'ruc' => ['required', 'string', 'regex:/^(10|15|17|20)\d{9}$/', 'unique:companies,ruc,'.$company->id],
        ], [
            'ruc.regex' => 'El RUC debe tener 11 dígitos y empezar con 10, 15, 17 o 20.',
        ]);

        $data['activo'] = $request->boolean('activo');

        $company->update($data);

        return redirect()->route('admin.companies.index')->with('status', 'Empresa actualizada correctamente.');
    }

    /**
     * Permite al superadmin restablecer la contraseña de cualquier usuario
     * de una empresa (p. ej. si el administrador de esa empresa la olvidó).
     */
    public function updateUserPassword(Request $request, Company $company, User $user): RedirectResponse
    {
        abort_if($user->company_id !== $company->id, 404);

        $data = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->update(['password' => $data['password']]);

        return redirect()->route('admin.companies.edit', $company)->with('status', "Contraseña de {$user->name} actualizada correctamente.");
    }
}
