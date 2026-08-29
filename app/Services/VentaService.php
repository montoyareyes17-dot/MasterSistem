<?php

namespace App\Services;

use App\Models\Almacen;
use App\Models\Cliente;
use App\Models\Company;
use App\Models\Cotizacion;
use App\Models\Producto;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class VentaService
{
    private const IGV = 0.18;

    private const TIPOS_SUNAT = ['BOLETA', 'FACTURA'];

    /**
     * Registra una venta con sus items: crea la cabecera, el detalle, y
     * genera la salida de stock correspondiente por cada línea. Si el stock
     * no alcanza en el almacén elegido, InventarioService rechaza la
     * operación completa (transacción revertida). Si la venta proviene de
     * una cotización, esta pasa a estado CONVERTIDA. Una vez registrada, la
     * venta no se edita ni se borra.
     *
     * Para Boleta/Factura, la emisión a SUNAT ocurre después de que la
     * transacción confirma (nunca dentro): un rechazo o error de SUNAT no
     * debe revertir la venta ni el stock ya descontado.
     *
     * @param  array<int, array{producto_id:int, cantidad:float, precio_unitario:float}>  $items
     */
    public static function registrar(array $datos, array $items, User $usuario): Venta
    {
        $venta = DB::transaction(function () use ($datos, $items, $usuario) {
            $cliente = Cliente::findOrFail($datos['cliente_id']);
            $almacen = Almacen::findOrFail($datos['almacen_id']);
            $tipoDocumento = $datos['tipo_documento'];

            $cotizacion = null;

            if (! empty($datos['cotizacion_id'])) {
                // lockForUpdate evita que dos peticiones concurrentes conviertan
                // la misma cotización en dos ventas distintas (doble venta,
                // doble descuento de stock).
                $cotizacion = Cotizacion::whereKey($datos['cotizacion_id'])->lockForUpdate()->firstOrFail();

                if ($cotizacion->estado !== 'APROBADA') {
                    throw new InvalidArgumentException('Esta cotización ya no está en estado Aprobada (puede que ya se haya convertido en otra venta, o su estado cambió). Actualiza la página e inténtalo de nuevo.');
                }
            }

            $subtotal = 0;
            $igv = 0;

            foreach ($items as $item) {
                $producto = Producto::findOrFail($item['producto_id']);
                $lineaSubtotal = round($item['cantidad'] * $item['precio_unitario'], 2);
                $subtotal += $lineaSubtotal;

                if ($producto->afecto_igv) {
                    $igv += round($lineaSubtotal * self::IGV, 2);
                }
            }

            $serie = null;
            $correlativo = null;

            // Se bloquea la fila de Company para CUALQUIER tipo de documento
            // (no solo Boleta/Factura): así se evita que dos Notas de Venta
            // concurrentes de la misma empresa calculen el mismo número.
            $company = Company::where('id', $cliente->company_id)->lockForUpdate()->first();

            if (in_array($tipoDocumento, self::TIPOS_SUNAT, true)) {
                $campoSerie = $tipoDocumento === 'BOLETA' ? 'serie_boleta' : 'serie_factura';
                $campoCorrelativo = $tipoDocumento === 'BOLETA' ? 'correlativo_boleta' : 'correlativo_factura';

                $serie = $company->{$campoSerie};
                $correlativo = $company->{$campoCorrelativo} + 1;
                $company->update([$campoCorrelativo => $correlativo]);

                $numero = $serie.'-'.str_pad((string) $correlativo, 8, '0', STR_PAD_LEFT);
            } else {
                $siguienteNotaVenta = $company->correlativo_nota_venta + 1;
                $company->update(['correlativo_nota_venta' => $siguienteNotaVenta]);

                $numero = 'NV-'.str_pad((string) $siguienteNotaVenta, 6, '0', STR_PAD_LEFT);
            }

            $venta = Venta::create([
                'company_id' => $cliente->company_id,
                'cliente_id' => $cliente->id,
                'almacen_id' => $almacen->id,
                'cotizacion_id' => $cotizacion?->id,
                'user_id' => $usuario->id,
                'tipo_documento' => $tipoDocumento,
                'numero' => $numero,
                'serie' => $serie,
                'correlativo' => $correlativo,
                'estado_sunat' => in_array($tipoDocumento, self::TIPOS_SUNAT, true) ? 'PENDIENTE' : 'NO_APLICA',
                'fecha' => $datos['fecha'],
                'subtotal' => $subtotal,
                'igv' => $igv,
                'total' => $subtotal + $igv,
                'observaciones' => $datos['observaciones'] ?? null,
            ]);

            foreach ($items as $item) {
                $producto = Producto::findOrFail($item['producto_id']);
                $lineaSubtotal = round($item['cantidad'] * $item['precio_unitario'], 2);
                $lineaIgv = $producto->afecto_igv ? round($lineaSubtotal * self::IGV, 2) : 0;

                $venta->items()->create([
                    'producto_id' => $producto->id,
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio_unitario'],
                    'subtotal' => $lineaSubtotal,
                    'igv' => $lineaIgv,
                ]);

                InventarioService::registrarMovimiento(
                    producto: $producto,
                    almacen: $almacen,
                    tipo: 'salida',
                    cantidad: -1 * (float) $item['cantidad'],
                    origen: 'venta',
                    origenId: $venta->id,
                    motivo: "Venta {$venta->numero} - {$cliente->nombre}",
                    usuario: $usuario,
                );
            }

            if ($cotizacion) {
                $cotizacion->update(['estado' => 'CONVERTIDA']);
            }

            return $venta;
        });

        if (in_array($venta->tipo_documento, self::TIPOS_SUNAT, true)) {
            FacturacionElectronicaService::emitir($venta->fresh(['cliente', 'items.producto', 'company']));
        }

        return $venta->fresh();
    }
}
