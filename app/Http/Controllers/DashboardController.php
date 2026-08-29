<?php

namespace App\Http\Controllers;

use App\Models\Almacen;
use App\Models\Cliente;
use App\Models\Producto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        if ($request->user()->is_superadmin) {
            return redirect()->route('admin.companies.index');
        }

        return view('dashboard', [
            'totalProductos' => Producto::count(),
            'totalClientes' => Cliente::count(),
            'totalAlmacenes' => Almacen::count(),
        ]);
    }
}
