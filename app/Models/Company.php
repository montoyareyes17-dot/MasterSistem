<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'razon_social',
        'ruc',
        'direccion',
        'telefono',
        'email',
        'web',
        'dias_vigencia_cotizacion',
        'logo_path',
        'logo_posicion',
        'color_primario',
        'color_secundario',
        'moneda',
        'datos_bancarios',
        'qr_pago_path',
        'metodo_pago_movil',
        'numero_pago_movil',
        'terminos_condiciones',
        'firma_path',
        'activo',
        'modo_sunat',
        'certificado_path',
        'certificado_clave',
        'usuario_sol',
        'clave_sol',
        'serie_boleta',
        'correlativo_boleta',
        'serie_factura',
        'correlativo_factura',
        'ubigeo',
        'formato_impresion',
        'correlativo_nota_venta',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
            'dias_vigencia_cotizacion' => 'integer',
            'certificado_clave' => 'encrypted',
            'clave_sol' => 'encrypted',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
