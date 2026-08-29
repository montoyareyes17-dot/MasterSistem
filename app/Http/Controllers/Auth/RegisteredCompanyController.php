<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\CompanyProvisioner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisteredCompanyController extends Controller
{
    public function create()
    {
        return view('register');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'razon_social' => ['required', 'string', 'max:150'],
            'ruc' => ['required', 'string', 'regex:/^(10|15|17|20)\d{9}$/', 'unique:companies,ruc'],
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash'],
            'email' => ['required', 'email', 'max:150'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'ruc.regex' => 'El RUC debe tener 11 dígitos y empezar con 10, 15, 17 o 20.',
        ]);

        $user = CompanyProvisioner::provision(
            companyData: [
                'razon_social' => $data['razon_social'],
                'ruc' => $data['ruc'],
            ],
            adminData: [
                'name' => $data['name'],
                'username' => $data['username'],
                'email' => $data['email'],
                'password' => $data['password'],
            ],
        );

        Auth::login($user);

        $request->session()->regenerate();

        return redirect('/');
    }
}
