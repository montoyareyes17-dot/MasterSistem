<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\PermissionRegistrar;
use Symfony\Component\HttpFoundation\Response;

class SetPermissionsTeamId
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user) {
            if (! $user->is_superadmin && $user->company && ! $user->company->activo) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->withErrors([
                    'email' => 'El acceso de tu empresa ha sido suspendido. Contacta al administrador del sistema.',
                ]);
            }

            if (! $user->is_superadmin && ! $user->activo) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->withErrors([
                    'username' => 'Tu usuario ha sido desactivado. Contacta al administrador de tu empresa.',
                ]);
            }

            app(PermissionRegistrar::class)->setPermissionsTeamId($user->company_id);
        }

        return $next($request);
    }
}
