<?php

namespace App\Services;

use App\Models\Almacen;
use App\Models\Compra;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class CompraService
{
    private const IGV = 0.18;

    /**
     * Registra una compra con sus items: crea la cabecera, el detalle, y
     * genera el ingreso de stock correspondiente por cada línea (además de
     * actualizar el costo de referencia del producto al de esta compra).
     * Una vez registrada, la compra no se edita ni se borra.
     *
     * @param  array<int, array{producto_id:int, cantidad:float, costo_unitario:float}>  $items
     */
    public static function registrar(array $datos, array $items, User $usuario): Compra
    {
        return DB::transaction(function () use ($datos, $items, $usuario) {
            $proveedor = Proveedor::findOrFail($datos['proveedor_id']);
            $almacen = Almacen::findOrFail($datos['almacen_id']);

            $subtotal = 0;
            $igv = 0;

            foreach ($items as $item) {
                $producto = Producto::findOrFail($item['producto_id']);
                $lineaSubtotal = round($item['cantidad'] * $item['costo_unitario'], 2);
                $subtotal += $lineaSubtotal;

                if ($producto->afecto_igv) {
                    $igv += round($lineaSubtotal * self::IGV, 2);
                }
            }

            $compra = Compra::create([
                'company_id' => $proveedor->company_id,
                'proveedor_id' => $proveedor->id,
                'almacen_id' => $almacen->id,
                'user_id' => $usuario->id,
                'tipo_documento_proveedor' => $datos['tipo_documento_proveedor'],
                'numero_documento' => $datos['numero_documento'],
                'fecha' => $datos['fecha'],
                'subtotal' => $subtotal,
                'igv' => $igv,
                'total' => $subtotal + $igv,
                'observaciones' => $datos['observaciones'] ?? null,
            ]);

            foreach ($items as $item) {
                $producto = Producto::findOrFail($item['producto_id']);
                $lineaSubtotal = round($item['cantidad'] * $item['costo_unitario'], 2);

                $compra->items()->create([
                    'producto_id' => $producto->id,
                    'cantidad' => $item['cantidad'],
                    'costo_unitario' => $item['costo_unitario'],
                    'subtotal' => $lineaSubtotal,
                ]);

                InventarioService::registrarMovimiento(
                    producto: $producto,
                    almacen: $almacen,
                    tipo: 'ingreso',
                    cantidad: (float) $item['cantidad'],
                    origen: 'compra',
                    origenId: $compra->id,
                    motivo: "Compra #{$compra->id} - {$proveedor->razon_social}",
                    usuario: $usuario,
                );

                $producto->update(['precio_costo' => $item['costo_unitario']]);
            }

            return $compra;
        });
    }

    /**
     * Anula una compra: revierte el stock que había ingresado (una salida por
     * cada línea) y marca la cabecera como anulada. No borra el registro ni
     * sus items, para conservar el historial. Si el stock ya fue consumido
     * después (p. ej. por una venta) y la reversión dejaría el stock en
     * negativo, InventarioService lanza una excepción y toda la operación
     * se revierte (no queda una anulación a medias).
     */
    public static function anular(Compra $compra, User $usuario, ?string $motivo = null): void
    {
        DB::transaction(function () use ($compra, $usuario, $motivo) {
            // Se relee con lockForUpdate dentro de la transacción para que dos
            // anulaciones concurrentes de la misma compra no revientan el
            // stock dos veces: la segunda espera a la primera y luego ve
            // anulada=true.
            $actual = Compra::whereKey($compra->id)->lockForUpdate()->firstOrFail();

            if ($actual->anulada) {
                throw new InvalidArgumentException('Esta compra ya está anulada.');
            }

            $almacen = $compra->almacen;

            foreach ($compra->items as $item) {
                InventarioService::registrarMovimiento(
                    producto: $item->producto,
                    almacen: $almacen,
                    tipo: 'salida',
                    cantidad: -1 * (float) $item->cantidad,
                    origen: 'compra',
                    origenId: $compra->id,
                    motivo: $motivo ?? "Anulación de compra #{$compra->id}",
                    usuario: $usuario,
                );
            }

            $actual->update([
                'anulada' => true,
                'anulada_at' => now(),
                'motivo_anulacion' => $motivo,
            ]);
        });
    }
}
