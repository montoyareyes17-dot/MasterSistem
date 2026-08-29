<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class ClienteController extends Controller
{
    public function index(): View
    {
        $clientes = Cliente::orderBy('nombre')->get();

        return view('clientes.index', compact('clientes'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        if (! $request->header('HX-Request')) {
            return redirect()->route('clientes.index');
        }

        return view('clientes._modal', ['cliente' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request, null);

        if ($data instanceof RedirectResponse) {
            return $data;
        }

        try {
            Cliente::create($data);
        } catch (QueryException $e) {
            if ((int) $e->getCode() === 23000) {
                return redirect()->route('clientes.index')
                    ->withErrors(['documento' => 'Ya existe un cliente con ese documento.'])
                    ->withInput();
            }

            throw $e;
        }

        return redirect()->route('clientes.index')->with('status', 'Cliente creado correctamente.');
    }

    public function edit(Request $request, Cliente $cliente): View|RedirectResponse
    {
        if (! $request->header('HX-Request')) {
            return redirect()->route('clientes.index');
        }

        return view('clientes._modal', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente): RedirectResponse
    {
        $data = $this->validateData($request, $cliente);

        if ($data instanceof RedirectResponse) {
            return $data;
        }

        try {
            $cliente->update($data);
        } catch (QueryException $e) {
            if ((int) $e->getCode() === 23000) {
                return redirect()->route('clientes.index')
                    ->withErrors(['documento' => 'Ya existe un cliente con ese documento.'])
                    ->withInput();
            }

            throw $e;
        }

        return redirect()->route('clientes.index')->with('status', 'Cliente actualizado correctamente.');
    }

    /**
     * No se borra físicamente: las cotizaciones y ventas (aún por construir)
     * van a referenciar clientes por id, y un delete real dejaría esas
     * referencias rotas. En su lugar se desactiva.
     */
    public function destroy(Cliente $cliente): RedirectResponse
    {
        $cliente->update(['activo' => false]);

        return redirect()->route('clientes.index')->with('status', 'Cliente desactivado.');
    }

    /**
     * Valida los datos del formulario. En caso de error, redirige explícitamente
     * al listado (en vez de usar back(), que apuntaría al endpoint del
     * fragmento del modal si esa fue la última petición GET registrada).
     */
    private function validateData(Request $request, ?Cliente $cliente): array|RedirectResponse
    {
        $companyId = $request->user()->company_id;
        $digitosDocumento = $request->input('tipo_documento') === 'RUC' ? 'digits:11' : 'digits:8';
        $documentoUniqueRule = $cliente
            ? 'unique:clientes,documento,'.$cliente->id.',id,company_id,'.$companyId
            : 'unique:clientes,documento,NULL,id,company_id,'.$companyId;

        $validator = Validator::make($request->all(), [
            'tipo_documento' => ['required', 'in:DNI,RUC'],
            'documento' => ['required', 'string', $digitosDocumento, $documentoUniqueRule],
            'nombre' => ['required', 'string', 'max:150'],
            'contacto' => ['nullable', 'string', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'direccion' => ['nullable', 'string', 'max:200'],
            'tipo_cobranza' => ['required', 'in:CONTADO,CREDITO'],
            'linea_credito' => ['required_if:tipo_cobranza,CREDITO', 'nullable', 'numeric', 'min:0'],
            'dias_credito' => ['required_if:tipo_cobranza,CREDITO', 'nullable', 'integer', 'min:0'],
        ]);

        if ($validator->fails()) {
            return redirect()->route('clientes.index')->withErrors($validator)->withInput();
        }

        $data = $validator->validated();
        $data['es_agente_retencion'] = $request->boolean('es_agente_retencion');

        if ($data['tipo_cobranza'] === 'CONTADO') {
            $data['linea_credito'] = null;
            $data['dias_credito'] = null;
        }

        if ($cliente) {
            $data['activo'] = $request->boolean('activo');
        }

        return $data;
    }
}
