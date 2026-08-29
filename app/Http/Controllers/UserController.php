<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $usuarios = User::where('company_id', $request->user()->company_id)
            ->orderBy('name')
            ->get();

        return view('usuarios.index', compact('usuarios'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        if (! $request->header('HX-Request')) {
            return redirect()->route('usuarios.index');
        }

        return view('usuarios._modal', ['usuario' => null, 'permisos' => config('module_permissions')]);
    }

    public function store(Request $request): RedirectResponse
    {
        $companyId = $request->user()->company_id;

        $data = $this->validateData($request, $companyId, null);

        if ($data instanceof RedirectResponse) {
            return $data;
        }

        $usuario = User::create([
            'company_id' => $companyId,
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'] ?? null,
            'password' => Hash::make($data['password']),
        ]);

        if ($request->boolean('es_admin')) {
            $usuario->assignRole('admin');
        } else {
            $usuario->syncPermissions($data['permisos'] ?? []);
        }

        return redirect()->route('usuarios.index')->with('status', 'Usuario creado correctamente.');
    }

    public function edit(Request $request, User $usuario): View|RedirectResponse
    {
        $this->ensureSameCompany($request, $usuario);

        if (! $request->header('HX-Request')) {
            return redirect()->route('usuarios.index');
        }

        return view('usuarios._modal', [
            'usuario' => $usuario,
            'permisos' => config('module_permissions'),
        ]);
    }

    public function update(Request $request, User $usuario): RedirectResponse
    {
        $this->ensureSameCompany($request, $usuario);

        $data = $this->validateData($request, $request->user()->company_id, $usuario);

        if ($data instanceof RedirectResponse) {
            return $data;
        }

        $usuario->update([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'] ?? null,
            'activo' => $request->boolean('activo'),
            ...(filled($data['password'] ?? null) ? ['password' => Hash::make($data['password'])] : []),
        ]);

        if ($request->boolean('es_admin')) {
            $usuario->syncPermissions([]);
            $usuario->assignRole('admin');
        } else {
            $usuario->removeRole('admin');
            $usuario->syncPermissions($data['permisos'] ?? []);
        }

        return redirect()->route('usuarios.index')->with('status', 'Usuario actualizado correctamente.');
    }

    public function destroy(Request $request, User $usuario): RedirectResponse
    {
        $this->ensureSameCompany($request, $usuario);

        if ($usuario->id === $request->user()->id) {
            return redirect()->route('usuarios.index')->withErrors(['usuario' => 'No puedes eliminar tu propio usuario.']);
        }

        if ($usuario->hasRole('admin') && User::where('company_id', $usuario->company_id)->role('admin')->count() <= 1) {
            return redirect()->route('usuarios.index')->withErrors(['usuario' => 'No puedes eliminar al único administrador de la empresa.']);
        }

        $usuario->delete();

        return redirect()->route('usuarios.index')->with('status', 'Usuario eliminado.');
    }

    private function ensureSameCompany(Request $request, User $usuario): void
    {
        abort_unless($usuario->company_id === $request->user()->company_id, 404);
    }

    /**
     * Valida los datos del formulario. En caso de error, redirige explícitamente
     * al listado (en vez de usar back(), que apuntaría al endpoint del
     * fragmento del modal si esa fue la última petición GET registrada).
     */
    private function validateData(Request $request, int $companyId, ?User $usuario): array|RedirectResponse
    {
        $usernameUniqueRule = $usuario
            ? 'unique:users,username,'.$usuario->id.',id,company_id,'.$companyId
            : 'unique:users,username,NULL,id,company_id,'.$companyId;

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', $usernameUniqueRule],
            'email' => ['nullable', 'email', 'max:150'],
            'password' => [$usuario ? 'nullable' : 'required', 'string', 'min:8'],
            'es_admin' => ['sometimes', 'boolean'],
            'permisos' => ['array'],
            'permisos.*' => ['string', 'in:'.implode(',', array_keys(config('module_permissions')))],
        ]);

        if ($validator->fails()) {
            return redirect()->route('usuarios.index')->withErrors($validator)->withInput();
        }

        return $validator->validated();
    }
}
