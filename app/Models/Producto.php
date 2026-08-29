<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    use BelongsToCompany, HasFactory;

    protected $fillable = [
        'company_id',
        'sku',
        'nombre',
        'categoria',
        'codigo_barras',
        'unidad_medida',
        'precio_venta',
        'precio_costo',
        'stock_actual',
        'stock_minimo',
        'activo',
        'afecto_igv',
    ];

    protected function casts(): array
    {
        return [
            'precio_venta' => 'decimal:2',
            'precio_costo' => 'decimal:2',
            'stock_actual' => 'decimal:2',
            'stock_minimo' => 'decimal:2',
            'activo' => 'boolean',
            'afecto_igv' => 'boolean',
        ];
    }

    /**
     * Siguiente código correlativo por empresa, formato PROD0001.
     *
     * No es una operación atómica por sí sola (dos llamadas concurrentes
     * pueden calcular el mismo número): la unicidad real la garantiza el
     * índice unique(company_id, sku) en la base de datos, y el llamador
     * (ProductoController::store) reintenta ante una colisión.
     */
    public static function generarCodigo(int $companyId): string
    {
        $ultimoNumero = static::where('company_id', $companyId)
            ->where('sku', 'like', 'PROD%')
            ->get()
            ->map(fn (self $producto) => (int) substr($producto->sku, 4))
            ->max();

        return 'PROD'.str_pad((string) ($ultimoNumero + 1), 4, '0', STR_PAD_LEFT);
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class);
    }

    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoStock::class)->latest();
    }

    /**
     * Recalcula stock_actual como la suma del stock en todos los almacenes.
     * Se llama cada vez que se registra un movimiento de inventario.
     */
    public function recalcularStock(): void
    {
        $this->update(['stock_actual' => $this->stocks()->sum('cantidad')]);
    }
}
