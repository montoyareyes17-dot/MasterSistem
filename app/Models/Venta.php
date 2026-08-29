<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Venta extends Model
{
    use BelongsToCompany, HasFactory;

    protected $table = 'ventas';

    protected $fillable = [
        'company_id',
        'cliente_id',
        'almacen_id',
        'cotizacion_id',
        'user_id',
        'tipo_documento',
        'numero',
        'serie',
        'correlativo',
        'fecha',
        'subtotal',
        'igv',
        'total',
        'observaciones',
        'estado_sunat',
        'sunat_codigo_respuesta',
        'sunat_descripcion_respuesta',
        'hash_cdr',
        'xml_path',
        'cdr_path',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'subtotal' => 'decimal:2',
            'igv' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function almacen(): BelongsTo
    {
        return $this->belongsTo(Almacen::class);
    }

    public function cotizacion(): BelongsTo
    {
        return $this->belongsTo(Cotizacion::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(VentaItem::class);
    }
}
