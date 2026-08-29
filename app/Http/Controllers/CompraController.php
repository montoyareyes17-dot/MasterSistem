<?php

namespace App\Http\Controllers;

use App\Models\Almacen;
use App\Models\Compra;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Services\CompraService;
use App\Services\ComprobanteXmlService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use InvalidArgumentException;
use RuntimeException;

class CompraController extends Controller
{
    public function index(): View
    {
        $compras = Compra::with(['proveedor', 'almacen', 'usuario'])->latest()->get();

        return view('compras.index', compact('compras'));
    }

    public function create(): View
    {
        return view('compras.create', [
            'proveedores' => Proveedor::where('activo', true)->orderBy('razon_social')->get(),
            'almacenes' => Almacen::where('activo', true)->orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'proveedor_id' => ['required', 'exists:proveedores,id'],
            'almacen_id' => ['required', 'exists:almacenes,id'],
            'tipo_documento_proveedor' => ['required', 'in:FACTURA,BOLETA,GUIA'],
            'numero_documento' => ['required', 'string', 'max:50'],
            'fecha' => ['required', 'date'],
            'observaciones' => ['nullable', 'string', 'max:200'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.producto_id' => ['required', 'exists:productos,id'],
            'items.*.cantidad' => ['required', 'numeric', 'min:0.01'],
            'items.*.costo_unitario' => ['required', 'numeric', 'min:0'],
        ]);

        if ($validator->fails()) {
            return redirect()->route('compras.create')->withErrors($validator)->withInput();
        }

        $data = $validator->validated();

        CompraService::registrar($data, $data['items'], $request->user());

        return redirect()->route('compras.index')->with('status', 'Compra registrada correctamente. El stock ya fue actualizado.');
    }

    public function edit(Request $request, Compra $compra): View|RedirectResponse
    {
        if (! $request->header('HX-Request')) {
            return redirect()->route('compras.index');
        }

        return view('compras._modal', compact('compra'));
    }

    /**
     * Solo permite editar datos no críticos (número de documento, fecha,
     * observaciones). Proveedor, almacén, productos, cantidades y costos ya
     * afectaron stock y costos de referencia; para corregirlos hay que anular
     * la compra y registrar una nueva.
     */
    public function update(Request $request, Compra $compra): RedirectResponse
    {
        if ($compra->anulada) {
            return redirect()->route('compras.index')->with('status_error', 'No se puede editar una compra anulada.');
        }

        $validator = Validator::make($request->all(), [
            'numero_documento' => ['required', 'string', 'max:50'],
            'fecha' => ['required', 'date'],
            'observaciones' => ['nullable', 'string', 'max:200'],
        ]);

        if ($validator->fails()) {
            return redirect()->route('compras.index')->withErrors($validator)->withInput();
        }

        $compra->update($validator->validated());

        return redirect()->route('compras.index')->with('status', 'Compra actualizada correctamente.');
    }

    /**
     * "Eliminar" una compra = anularla: revierte el stock que había
     * ingresado y la marca como anulada, conservando el registro para
     * auditoría. Se bloquea si el stock ya fue consumido y quedaría negativo.
     */
    public function destroy(Request $request, Compra $compra): RedirectResponse
    {
        try {
            CompraService::anular($compra, $request->user());
        } catch (InvalidArgumentException $e) {
            return redirect()->route('compras.index')->with('status_error', $e->getMessage());
        }

        return redirect()->route('compras.index')->with('status', 'Compra anulada correctamente. El stock fue revertido.');
    }

    public function pdf(Compra $compra): Response
    {
        $compra->load(['proveedor', 'almacen', 'usuario', 'items.producto']);

        $pdf = Pdf::loadView('compras.pdf', compact('compra'));

        return $pdf->stream("compra-{$compra->id}.pdf");
    }

    /**
     * Lee el XML del comprobante electrónico (Factura/Boleta UBL 2.1) subido por el usuario
     * y devuelve la cabecera y el detalle de ítems para prellenar el formulario de compra.
     */
    public function importarXml(Request $request, ComprobanteXmlService $service): JsonResponse
    {
        $request->validate([
            'xml' => ['required', 'file', 'max:5120', 'mimes:xml'],
        ]);

        try {
            $datos = $service->leer($request->file('xml')->get());
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        $proveedor = Proveedor::where('documento', $datos['ruc_emisor'])->first();

        $items = collect($datos['items'])->map(function (array $item) {
            $producto = $this->buscarProductoPorDescripcion($item['descripcion'])
                ?? ($item['codigo'] ? Producto::where('sku', $item['codigo'])->first() : null);

            return [
                'numero_linea' => $item['numero_linea'],
                'codigo' => $item['codigo'],
                'descripcion' => $item['descripcion'],
                'cantidad' => $item['cantidad'],
                'precio_unitario' => $item['precio_unitario'],
                'producto_id' => $producto?->id,
            ];
        })->values();

        return response()->json([
            'ruc_emisor' => $datos['ruc_emisor'],
            'razon_social_emisor' => $datos['razon_social_emisor'],
            'direccion_emisor' => $datos['direccion_emisor'],
            'proveedor_id' => $proveedor?->id,
            'proveedor_encontrado' => $proveedor !== null,
            'tipo_documento' => $datos['tipo_documento'],
            'numero_documento' => $datos['numero_documento'],
            'fecha_emision' => $datos['fecha_emision'],
            'moneda' => $datos['moneda'],
            'observaciones' => $datos['observaciones'],
            'igv' => $datos['igv'],
            'total' => $datos['total'],
            'items' => $items,
        ]);
    }

    /**
     * Busca un producto del catálogo cuyo nombre coincida con la descripción
     * del ítem del comprobante (comparación exacta, sin distinguir mayúsculas
     * ni espacios sobrantes).
     */
    private function buscarProductoPorDescripcion(string $descripcion): ?Producto
    {
        $descripcion = trim($descripcion);

        if ($descripcion === '') {
            return null;
        }

        return Producto::whereRaw('UPPER(TRIM(nombre)) = ?', [mb_strtoupper($descripcion)])->first();
    }
}
