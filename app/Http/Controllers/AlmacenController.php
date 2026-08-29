<?php

namespace App\Http\Controllers;

use App\Models\Almacen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class AlmacenController extends Controller
{
    public function index(): View
    {
        $almacenes = Almacen::orderBy('nombre')->get();

        return view('almacenes.index', compact('almacenes'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        if (! $request->header('HX-Request')) {
            return redirect()->route('almacenes.index');
        }

        return view('almacenes._modal', ['almacen' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);

        if ($data instanceof RedirectResponse) {
            return $data;
        }

        Almacen::create($data);

        return redirect()->route('almacenes.index')->with('status', 'Almacén creado correctamente.');
    }

    public function edit(Request $request, Almacen $almacen): View|RedirectResponse
    {
        if (! $request->header('HX-Request')) {
            return redirect()->route('almacenes.index');
        }

        return view('almacenes._modal', compact('almacen'));
    }

    public function update(Request $request, Almacen $almacen): RedirectResponse
    {
        $data = $this->validateData($request);

        if ($data instanceof RedirectResponse) {
            return $data;
        }

        $almacen->update($data);

        return redirect()->route('almacenes.index')->with('status', 'Almacén actualizado correctamente.');
    }

    /**
     * No se borra físicamente: Compras, Ventas y movimientos de stock
     * referencian almacenes por id, y un delete real dejaría esas
     * referencias rotas (o borraría en cascada su historial de stock).
     * En su lugar se desactiva.
     */
    public function destroy(Almacen $almacen): RedirectResponse
    {
        $almacen->update(['activo' => false]);

        return redirect()->route('almacenes.index')->with('status', 'Almacén desactivado.');
    }

    /**
     * Valida los datos del formulario. En caso de error, redirige explícitamente
     * al listado (en vez de usar back(), que apuntaría al endpoint del
     * fragmento del modal si esa fue la última petición GET registrada).
     */
    private function validateData(Request $request): array|RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'nombre' => ['required', 'string', 'max:150'],
            'direccion' => ['nullable', 'string', 'max:200'],
        ]);

        if ($validator->fails()) {
            return redirect()->route('almacenes.index')->withErrors($validator)->withInput();
        }

        $data = $validator->validated();
        $data['es_principal'] = $request->boolean('es_principal');
        $data['activo'] = $request->boolean('activo');

        return $data;
    }
}
