<?php

namespace App\Http\Controllers;

use App\Models\Almacen;
use App\Models\Cliente;
use App\Models\Cotizacion;
use App\Models\Venta;
use App\Services\FacturacionElectronicaService;
use App\Services\VentaService;
use App\Support\NumeroALetras;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use InvalidArgumentException;

class VentaController extends Controller
{
    public function index(): View
    {
        $ventas = Venta::with(['cliente', 'almacen', 'usuario'])->latest()->get();

        return view('ventas.index', compact('ventas'));
    }

    public function create(Request $request): View
    {
        $cotizacion = null;

        if ($request->filled('cotizacion_id')) {
            $cotizacion = Cotizacion::with('items.producto')->findOrFail($request->input('cotizacion_id'));
        }

        return view('ventas.create', [
            'clientes' => Cliente::where('activo', true)->orderBy('nombre')->get(),
            'almacenes' => Almacen::where('activo', true)->orderBy('nombre')->get(),
            'cotizacion' => $cotizacion,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'cliente_id' => ['required', 'exists:clientes,id'],
            'almacen_id' => ['required', 'exists:almacenes,id'],
            'cotizacion_id' => ['nullable', 'exists:cotizaciones,id'],
            'tipo_documento' => ['required', 'in:NOTA_VENTA,BOLETA,FACTURA'],
            'fecha' => ['required', 'date'],
            'observaciones' => ['nullable', 'string', 'max:200'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.producto_id' => ['required', 'exists:productos,id'],
            'items.*.cantidad' => ['required', 'numeric', 'min:0.01'],
            'items.*.precio_unitario' => ['required', 'numeric', 'min:0'],
        ]);

        if ($validator->fails()) {
            return redirect()->route('ventas.create', $request->only('cotizacion_id'))
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();

        if ($data['tipo_documento'] === 'FACTURA') {
            $cliente = Cliente::find($data['cliente_id']);

            if (! $cliente || $cliente->tipo_documento !== 'RUC') {
                return redirect()->route('ventas.create', $request->only('cotizacion_id'))
                    ->withErrors(['cliente_id' => 'Para emitir una Factura, el cliente debe tener RUC.'])
                    ->withInput();
            }
        }

        try {
            VentaService::registrar($data, $data['items'], $request->user());
        } catch (InvalidArgumentException $e) {
            return redirect()->route('ventas.create', $request->only('cotizacion_id'))
                ->withErrors(['items' => $e->getMessage()])
                ->withInput();
        }

        return redirect()->route('ventas.index')->with('status', 'Venta registrada correctamente. El stock ya fue actualizado.');
    }

    public function show(Venta $venta): View
    {
        $venta->load(['cliente', 'almacen', 'usuario', 'items.producto']);

        return view('ventas.show', compact('venta'));
    }

    public function pdf(Venta $venta): Response
    {
        $venta->load(['cliente', 'almacen', 'usuario', 'items.producto', 'company']);

        $qr = null;

        if (in_array($venta->tipo_documento, ['BOLETA', 'FACTURA'], true)) {
            $contenido = implode('|', [
                $venta->company->ruc,
                $venta->tipo_documento === 'FACTURA' ? '01' : '03',
                $venta->serie,
                $venta->correlativo,
                number_format((float) $venta->igv, 2, '.', ''),
                number_format((float) $venta->total, 2, '.', ''),
                $venta->fecha->format('Y-m-d'),
                $venta->cliente->tipo_documento === 'RUC' ? '6' : '1',
                $venta->cliente->documento,
            ]);

            $renderer = new ImageRenderer(new RendererStyle(160, 0), new SvgImageBackEnd());
            $svg = (new Writer($renderer))->writeString($contenido);
            $qr = 'data:image/svg+xml;base64,'.base64_encode($svg);
        }

        $desglose = FacturacionElectronicaService::calcularTotales($venta);
        $moneda = $venta->company->moneda === 'USD' ? 'DOLARES' : 'SOLES';
        $sonLetras = NumeroALetras::convertir((float) $venta->total, $moneda);

        $formato = $venta->company->formato_impresion;
        $esTicket = in_array($formato, ['TICKET_80MM', 'TICKET_58MM'], true);
        $vista = $esTicket ? 'ventas.pdf-ticket' : 'ventas.pdf';

        $pdf = Pdf::loadView($vista, compact('venta', 'qr', 'desglose', 'sonLetras'));

        if ($esTicket) {
            $anchoPt = $formato === 'TICKET_58MM' ? 164.4 : 226.8;
            $pdf->setPaper([0, 0, $anchoPt, 1500], 'portrait');
        }

        return $pdf->stream("venta-{$venta->numero}.pdf");
    }

    public function reenviar(Venta $venta): RedirectResponse
    {
        if (! in_array($venta->estado_sunat, ['RECHAZADO', 'ERROR'], true)) {
            return back()->with('status_error', 'Esta venta no requiere reenvío a SUNAT.');
        }

        FacturacionElectronicaService::emitir($venta->fresh(['cliente', 'items.producto', 'company']));

        return back()->with('status', 'Comprobante reenviado a SUNAT.');
    }
}
