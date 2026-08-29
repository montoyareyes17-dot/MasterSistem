<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class ProductoController extends Controller
{
    public function index(): View
    {
        $productos = Producto::orderBy('nombre')->get();

        return view('productos.index', compact('productos'));
    }

    /**
     * Búsqueda liviana para los selectores de producto en formularios de
     * Compra/Cotización/Venta/Movimiento: evita tener que precargar el
     * catálogo completo (con precios) en cada página, especialmente en
     * empresas con muchos productos.
     */
    public function buscar(Request $request): JsonResponse
    {
        $termino = trim((string) $request->query('q', ''));

        $productos = Producto::where('activo', true)
            ->when($termino !== '', function ($query) use ($termino) {
                $query->where(function ($q) use ($termino) {
                    $q->where('nombre', 'like', "%{$termino}%")
                        ->orWhere('sku', 'like', "%{$termino}%")
                        ->orWhere('codigo_barras', 'like', "%{$termino}%");
                });
            })
            ->orderBy('nombre')
            ->limit(20)
            ->get(['id', 'sku', 'nombre', 'precio_venta', 'precio_costo', 'unidad_medida']);

        return response()->json($productos->map(fn (Producto $p) => [
            'id' => $p->id,
            'sku' => $p->sku,
            'nombre' => $p->sku.' - '.$p->nombre,
            'precio_venta' => $p->precio_venta,
            'precio_costo' => $p->precio_costo,
            'unidad_medida' => $p->unidad_medida,
        ]));
    }

    public function create(Request $request): View|RedirectResponse
    {
        if (! $request->header('HX-Request')) {
            return redirect()->route('productos.index');
        }

        return view('productos._modal', ['producto' => null]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $data = $this->validateData($request);

        if ($data instanceof RedirectResponse || $data instanceof JsonResponse) {
            return $data;
        }

        $companyId = $request->user()->company_id;
        $intentosRestantes = 5;

        do {
            $data['sku'] = Producto::generarCodigo($companyId);

            try {
                $producto = Producto::create($data);
                break;
            } catch (QueryException $e) {
                if ((int) $e->getCode() !== 23000 || $intentosRestantes <= 1) {
                    throw $e;
                }
            }
        } while (--$intentosRestantes > 0);

        if ($request->expectsJson()) {
            return response()->json($producto, 201);
        }

        return redirect()->route('productos.index')->with('status', 'Producto creado correctamente.');
    }

    public function edit(Request $request, Producto $producto): View|RedirectResponse
    {
        if (! $request->header('HX-Request')) {
            return redirect()->route('productos.index');
        }

        return view('productos._modal', compact('producto'));
    }

    public function update(Request $request, Producto $producto): RedirectResponse
    {
        $data = $this->validateData($request);

        if ($data instanceof RedirectResponse) {
            return $data;
        }

        $producto->update($data);

        return redirect()->route('productos.index')->with('status', 'Producto actualizado correctamente.');
    }

    /**
     * No se borra físicamente: las cotizaciones, ventas y movimientos de
     * stock (aún por construir) van a referenciar productos por id, y un
     * delete real dejaría esas referencias rotas. En su lugar se desactiva.
     */
    public function destroy(Producto $producto): RedirectResponse
    {
        $producto->update(['activo' => false]);

        return redirect()->route('productos.index')->with('status', 'Producto desactivado.');
    }

    /**
     * Valida los datos del formulario. En caso de error, redirige explícitamente
     * al listado (en vez de usar back(), que apuntaría al endpoint del
     * fragmento del modal si esa fue la última petición GET registrada).
     */
    private function validateData(Request $request): array|RedirectResponse|JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'categoria' => ['nullable', 'string', 'max:100'],
            'codigo_barras' => ['nullable', 'string', 'max:50'],
            'nombre' => ['required', 'string', 'max:150'],
            'unidad_medida' => ['required', 'string', 'in:'.implode(',', array_keys(config('unidades_medida')))],
            'precio_venta' => ['required', 'numeric', 'min:0'],
            'precio_costo' => ['nullable', 'numeric', 'min:0'],
            'stock_minimo' => ['required', 'numeric', 'min:0'],
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Datos inválidos.', 'errors' => $validator->errors()], 422);
            }

            return redirect()->route('productos.index')->withErrors($validator)->withInput();
        }

        $data = $validator->validated();
        $data['activo'] = $request->boolean('activo');
        $data['afecto_igv'] = $request->boolean('afecto_igv');

        return $data;
    }
}
