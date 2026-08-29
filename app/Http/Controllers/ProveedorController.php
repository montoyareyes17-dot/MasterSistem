<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class ProveedorController extends Controller
{
    public function index(): View
    {
        $proveedores = Proveedor::orderBy('razon_social')->get();

        return view('proveedores.index', compact('proveedores'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        if (! $request->header('HX-Request')) {
            return redirect()->route('proveedores.index');
        }

        return view('proveedores._modal', ['proveedor' => null]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $data = $this->validateData($request, null);

        if ($data instanceof RedirectResponse) {
            return $data;
        }

        if ($data instanceof JsonResponse) {
            return $data;
        }

        $proveedor = Proveedor::create($data);

        if ($request->expectsJson()) {
            return response()->json($proveedor, 201);
        }

        return redirect()->route('proveedores.index')->with('status', 'Proveedor creado correctamente.');
    }

    public function edit(Request $request, Proveedor $proveedor): View|RedirectResponse
    {
        if (! $request->header('HX-Request')) {
            return redirect()->route('proveedores.index');
        }

        return view('proveedores._modal', compact('proveedor'));
    }

    public function update(Request $request, Proveedor $proveedor): RedirectResponse
    {
        $data = $this->validateData($request, $proveedor);

        if ($data instanceof RedirectResponse) {
            return $data;
        }

        $proveedor->update($data);

        return redirect()->route('proveedores.index')->with('status', 'Proveedor actualizado correctamente.');
    }

    /**
     * No se borra físicamente: las compras (por construir) van a referenciar
     * proveedores por id. En su lugar se desactiva.
     */
    public function destroy(Proveedor $proveedor): RedirectResponse
    {
        $proveedor->update(['activo' => false]);

        return redirect()->route('proveedores.index')->with('status', 'Proveedor desactivado.');
    }

    private function validateData(Request $request, ?Proveedor $proveedor): array|RedirectResponse|JsonResponse
    {
        $companyId = $request->user()->company_id;
        $digitosDocumento = $request->input('tipo_documento') === 'RUC' ? 'digits:11' : 'digits:8';
        $documentoUniqueRule = $proveedor
            ? 'unique:proveedores,documento,'.$proveedor->id.',id,company_id,'.$companyId
            : 'unique:proveedores,documento,NULL,id,company_id,'.$companyId;

        $validator = Validator::make($request->all(), [
            'tipo_documento' => ['required', 'in:DNI,RUC'],
            'documento' => ['required', 'string', $digitosDocumento, $documentoUniqueRule],
            'razon_social' => ['required', 'string', 'max:150'],
            'contacto' => ['nullable', 'string', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'direccion' => ['nullable', 'string', 'max:200'],
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Datos inválidos.', 'errors' => $validator->errors()], 422);
            }

            return redirect()->route('proveedores.index')->withErrors($validator)->withInput();
        }

        $data = $validator->validated();

        if ($proveedor) {
            $data['activo'] = $request->boolean('activo');
        }

        return $data;
    }
}
