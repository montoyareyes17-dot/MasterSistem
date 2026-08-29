<?php

namespace App\Services;

use App\Models\Almacen;
use App\Models\MovimientoStock;
use App\Models\Producto;
use App\Models\Stock;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class InventarioService
{
    /**
     * Registra un movimiento de stock para un producto en un almacén
     * específico, actualiza el stock por almacén y recalcula el total del
     * producto. Todo dentro de una transacción con bloqueo de fila para
     * evitar condiciones de carrera si dos movimientos llegan a la vez.
     *
     * @param  string  $tipo  'ingreso' (cantidad positiva) o 'salida' (cantidad negativa)
     * @param  string  $origen  'compra', 'venta' o 'ajuste' (manual)
     */
    public static function registrarMovimiento(
        Producto $producto,
        Almacen $almacen,
        string $tipo,
        float $cantidad,
        string $origen,
        ?int $origenId,
        ?string $motivo,
        ?User $usuario,
    ): MovimientoStock {
        if ($tipo === 'ingreso' && $cantidad <= 0) {
            throw new InvalidArgumentException('La cantidad de un ingreso debe ser mayor a cero.');
        }

        if ($tipo === 'salida' && $cantidad >= 0) {
            throw new InvalidArgumentException('La cantidad de una salida debe ser negativa.');
        }

        return DB::transaction(function () use ($producto, $almacen, $tipo, $cantidad, $origen, $origenId, $motivo, $usuario) {
            $buscarStock = fn () => Stock::where('producto_id', $producto->id)
                ->where('almacen_id', $almacen->id)
                ->lockForUpdate()
                ->first();

            $stock = $buscarStock();

            if (! $stock) {
                try {
                    $stock = Stock::create([
                        'company_id' => $producto->company_id,
                        'producto_id' => $producto->id,
                        'almacen_id' => $almacen->id,
                        'cantidad' => 0,
                    ]);
                } catch (QueryException $e) {
                    // Otra transacción concurrente creó la fila (producto,almacen)
                    // justo antes que esta (choque contra el unique de stocks).
                    // Se vuelve a leer con lock: ya existe, se continúa con ella.
                    if ((int) $e->getCode() !== 23000) {
                        throw $e;
                    }

                    $stock = $buscarStock();
                }
            }

            $nuevaCantidad = (float) $stock->cantidad + $cantidad;

            if ($nuevaCantidad < 0) {
                throw new InvalidArgumentException("Stock insuficiente de \"{$producto->nombre}\" en el almacén \"{$almacen->nombre}\".");
            }

            $stock->update(['cantidad' => $nuevaCantidad]);

            $movimiento = MovimientoStock::create([
                'company_id' => $producto->company_id,
                'producto_id' => $producto->id,
                'almacen_id' => $almacen->id,
                'user_id' => $usuario?->id,
                'tipo' => $tipo,
                'origen' => $origen,
                'origen_id' => $origenId,
                'cantidad' => $cantidad,
                'stock_resultante' => $nuevaCantidad,
                'motivo' => $motivo,
            ]);

            $producto->recalcularStock();

            return $movimiento;
        });
    }
}
