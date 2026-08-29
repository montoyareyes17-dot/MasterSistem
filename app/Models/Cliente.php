<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use BelongsToCompany, HasFactory;

    protected $fillable = [
        'company_id',
        'tipo_documento',
        'documento',
        'nombre',
        'contacto',
        'telefono',
        'whatsapp',
        'email',
        'direccion',
        'es_agente_retencion',
        'tipo_cobranza',
        'linea_credito',
        'dias_credito',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'es_agente_retencion' => 'boolean',
            'linea_credito' => 'decimal:2',
            'activo' => 'boolean',
        ];
    }
}
