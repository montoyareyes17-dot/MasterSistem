<?php

namespace App\Http\Controllers;

use App\Models\Almacen;
use App\Models\MovimientoStock;
use App\Models\Producto;
use App\Services\InventarioService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use InvalidArgumentException;

class MovimientoStockController extends Controller
{
    public function index(): View
    {
        $movimientos = MovimientoStock::with(['producto', 'almacen', 'usuario'])
            ->latest()
            ->get();

        $almacenes = Almacen::orderBy('nombre')->get();

        return view('inventario.index', compact('movimientos', 'almacenes'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        if (! $request->header('HX-Request')) {
            return redirect()->route('inventario.index');
        }

        return view('inventario._modal', [
            'almacenes' => Almacen::where('activo', true)->orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'producto_id' => ['required', 'exists:productos,id'],
            'almacen_id' => ['required', 'exists:almacenes,id'],
            'tipo' => ['required', 'in:ingreso,ajuste'],
            'cantidad' => ['required', 'numeric', 'not_in:0'],
            'motivo' => ['nullable', 'string', 'max:200'],
        ]);

        if ($validator->fails()) {
            return redirect()->route('inventario.index')->withErrors($validator)->withInput();
        }

        $data = $validator->validated();

        $producto = Producto::findOrFail($data['producto_id']);
        $almacen = Almacen::findOrFail($data['almacen_id']);

        // El formulario habla de "ingreso"/"ajuste" (lo que el usuario elige);
        // el servicio guarda la dirección real (ingreso/salida) según el signo.
        $cantidad = $data['tipo'] === 'ingreso' ? abs((float) $data['cantidad']) : (float) $data['cantidad'];
        $tipoMovimiento = $cantidad >= 0 ? 'ingreso' : 'salida';

        try {
            InventarioService::registrarMovimiento(
                producto: $producto,
                almacen: $almacen,
                tipo: $tipoMovimiento,
                cantidad: $cantidad,
                origen: 'ajuste',
                origenId: null,
                motivo: $data['motivo'] ?? null,
                usuario: $request->user(),
            );
        } catch (InvalidArgumentException $e) {
            return redirect()->route('inventario.index')->withErrors(['cantidad' => $e->getMessage()])->withInput();
        }

        return redirect()->route('inventario.index')->with('status', 'Movimiento de stock registrado correctamente.');
    }

    public function kardex(Request $request, Producto $producto): View|RedirectResponse
    {
        if (! $request->header('HX-Request')) {
            return redirect()->route('productos.index');
        }

        $producto->load(['stocks.almacen', 'movimientos.almacen', 'movimientos.usuario']);

        return view('productos._kardex', compact('producto'));
    }
}
