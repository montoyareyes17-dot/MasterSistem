<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    public function create()
    {
        return view('login');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'ruc' => ['required', 'string'],
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $company = Company::where('ruc', $request->ruc)->first();

        if (! $company) {
            throw ValidationException::withMessages([
                'ruc' => __('No encontramos ninguna empresa con ese RUC.'),
            ]);
        }

        if (! $company->activo) {
            throw ValidationException::withMessages([
                'ruc' => __('El acceso de esta empresa ha sido suspendido. Contacta al administrador del sistema.'),
            ]);
        }

        if (! Auth::attempt([
            'username' => $request->username,
            'company_id' => $company->id,
            'password' => $request->password,
            'activo' => true,
        ], $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'username' => __('El usuario o la contraseña no coinciden con nuestros registros.'),
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended('/');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
