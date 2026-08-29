<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Cotizacion;
use App\Models\Producto;
use App\Models\Venta;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class CotizacionController extends Controller
{
    private const IGV = 0.18;

    public function index(): View
    {
        $cotizaciones = Cotizacion::with(['cliente', 'usuario'])->latest()->get();

        return view('cotizaciones.index', compact('cotizaciones'));
    }

    public function create(Request $request): View
    {
        return view('cotizaciones.create', [
            'clientes' => Cliente::where('activo', true)->orderBy('nombre')->get(),
            'diasVigencia' => $request->user()->company->dias_vigencia_cotizacion ?? 7,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'cliente_id' => ['required', 'exists:clientes,id'],
            'fecha' => ['required', 'date'],
            'fecha_vencimiento' => ['nullable', 'date', 'after_or_equal:fecha'],
            'observaciones' => ['nullable', 'string', 'max:200'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.producto_id' => ['required', 'exists:productos,id'],
            'items.*.cantidad' => ['required', 'numeric', 'min:0.01'],
            'items.*.precio_unitario' => ['required', 'numeric', 'min:0'],
        ]);

        if ($validator->fails()) {
            return redirect()->route('cotizaciones.create')->withErrors($validator)->withInput();
        }

        $data = $validator->validated();

        DB::transaction(function () use ($data, $request) {
            [$subtotal, $igv, $lineas] = $this->calcularLineas($data['items']);

            $cotizacion = Cotizacion::create([
                'company_id' => $request->user()->company_id,
                'cliente_id' => $data['cliente_id'],
                'user_id' => $request->user()->id,
                'fecha' => $data['fecha'],
                'fecha_vencimiento' => $data['fecha_vencimiento'] ?? null,
                'estado' => 'BORRADOR',
                'subtotal' => $subtotal,
                'igv' => $igv,
                'total' => $subtotal + $igv,
                'observaciones' => $data['observaciones'] ?? null,
            ]);

            $cotizacion->items()->createMany($lineas);
        });

        return redirect()->route('cotizaciones.index')->with('status', 'Cotización creada correctamente.');
    }

    public function show(Cotizacion $cotizacion): View
    {
        $cotizacion->load(['cliente', 'usuario', 'items.producto']);

        return view('cotizaciones.show', compact('cotizacion'));
    }

    public function edit(Cotizacion $cotizacion): View|RedirectResponse
    {
        if ($cotizacion->estado !== 'BORRADOR') {
            return redirect()->route('cotizaciones.index')->with('status_error', 'Solo se pueden editar cotizaciones en estado BORRADOR.');
        }

        $cotizacion->load('items.producto');

        return view('cotizaciones.edit', [
            'cotizacion' => $cotizacion,
            'clientes' => Cliente::where('activo', true)->orderBy('nombre')->get(),
        ]);
    }

    public function update(Request $request, Cotizacion $cotizacion): RedirectResponse
    {
        if ($cotizacion->estado !== 'BORRADOR') {
            return redirect()->route('cotizaciones.index')->with('status_error', 'Solo se pueden editar cotizaciones en estado BORRADOR.');
        }

        $validator = Validator::make($request->all(), [
            'cliente_id' => ['required', 'exists:clientes,id'],
            'fecha' => ['required', 'date'],
            'fecha_vencimiento' => ['nullable', 'date', 'after_or_equal:fecha'],
            'observaciones' => ['nullable', 'string', 'max:200'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.producto_id' => ['required', 'exists:productos,id'],
            'items.*.cantidad' => ['required', 'numeric', 'min:0.01'],
            'items.*.precio_unitario' => ['required', 'numeric', 'min:0'],
        ]);

        if ($validator->fails()) {
            return redirect()->route('cotizaciones.edit', $cotizacion)->withErrors($validator)->withInput();
        }

        $data = $validator->validated();

        DB::transaction(function () use ($data, $cotizacion) {
            [$subtotal, $igv, $lineas] = $this->calcularLineas($data['items']);

            $cotizacion->update([
                'cliente_id' => $data['cliente_id'],
                'fecha' => $data['fecha'],
                'fecha_vencimiento' => $data['fecha_vencimiento'] ?? null,
                'subtotal' => $subtotal,
                'igv' => $igv,
                'total' => $subtotal + $igv,
                'observaciones' => $data['observaciones'] ?? null,
            ]);

            $cotizacion->items()->delete();
            $cotizacion->items()->createMany($lineas);
        });

        return redirect()->route('cotizaciones.index')->with('status', 'Cotización actualizada correctamente.');
    }

    /**
     * No se permite eliminar una cotización ya convertida en venta (o
     * referenciada por alguna), para no perder la trazabilidad del origen
     * de esa venta.
     */
    public function destroy(Cotizacion $cotizacion): RedirectResponse
    {
        if ($cotizacion->estado === 'CONVERTIDA' || Venta::where('cotizacion_id', $cotizacion->id)->exists()) {
            return redirect()->route('cotizaciones.index')->with('status_error', 'No se puede eliminar una cotización ya convertida en venta.');
        }

        $cotizacion->delete();

        return redirect()->route('cotizaciones.index')->with('status', 'Cotización eliminada correctamente.');
    }

    public function pdf(Cotizacion $cotizacion): Response
    {
        $cotizacion->load(['cliente', 'usuario', 'items.producto', 'company']);

        $pdf = Pdf::loadView('cotizaciones.pdf', compact('cotizacion'));

        return $pdf->stream("cotizacion-{$cotizacion->id}.pdf");
    }

    public function enviar(Cotizacion $cotizacion): RedirectResponse
    {
        if (! $this->transicionarEstado($cotizacion, ['BORRADOR'], 'ENVIADA')) {
            return back()->with('status_error', 'Esta cotización ya no está en estado Borrador; no se puede marcar como enviada.');
        }

        return back()->with('status', 'Cotización marcada como enviada.');
    }

    public function aprobar(Cotizacion $cotizacion): RedirectResponse
    {
        if (! $this->transicionarEstado($cotizacion, ['BORRADOR', 'ENVIADA'], 'APROBADA')) {
            return back()->with('status_error', 'Esta cotización ya no se puede aprobar desde su estado actual.');
        }

        return back()->with('status', 'Cotización aprobada. Ya puedes convertirla en venta.');
    }

    public function rechazar(Cotizacion $cotizacion): RedirectResponse
    {
        if (! $this->transicionarEstado($cotizacion, ['BORRADOR', 'ENVIADA'], 'RECHAZADA')) {
            return back()->with('status_error', 'Esta cotización ya no se puede rechazar desde su estado actual.');
        }

        return back()->with('status', 'Cotización marcada como rechazada.');
    }

    /**
     * Cambia el estado de una cotización solo si su estado actual (leído con
     * bloqueo de fila, para evitar que dos peticiones concurrentes decidan
     * sobre el mismo estado ya obsoleto) está dentro de $estadosPermitidos.
     * Devuelve false sin hacer ningún cambio si la transición no es válida.
     */
    private function transicionarEstado(Cotizacion $cotizacion, array $estadosPermitidos, string $nuevoEstado): bool
    {
        return DB::transaction(function () use ($cotizacion, $estadosPermitidos, $nuevoEstado) {
            $actual = Cotizacion::whereKey($cotizacion->id)->lockForUpdate()->first();

            if (! $actual || ! in_array($actual->estado, $estadosPermitidos, true)) {
                return false;
            }

            $actual->update(['estado' => $nuevoEstado]);

            return true;
        });
    }

    /**
     * @param  array<int, array{producto_id:int, cantidad:float, precio_unitario:float}>  $items
     * @return array{0: float, 1: float, 2: array<int, array{producto_id:int, cantidad:float, precio_unitario:float, subtotal:float}>}
     */
    private function calcularLineas(array $items): array
    {
        $subtotal = 0;
        $igv = 0;
        $lineas = [];

        foreach ($items as $item) {
            $producto = Producto::findOrFail($item['producto_id']);
            $lineaSubtotal = round($item['cantidad'] * $item['precio_unitario'], 2);
            $subtotal += $lineaSubtotal;

            if ($producto->afecto_igv) {
                $igv += round($lineaSubtotal * self::IGV, 2);
            }

            $lineas[] = [
                'producto_id' => $producto->id,
                'cantidad' => $item['cantidad'],
                'precio_unitario' => $item['precio_unitario'],
                'subtotal' => $lineaSubtotal,
            ];
        }

        return [$subtotal, $igv, $lineas];
    }
}
