<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    use BelongsToCompany, HasFactory;

    protected $table = 'proveedores';

    protected $fillable = [
        'company_id',
        'tipo_documento',
        'documento',
        'razon_social',
        'contacto',
        'telefono',
        'whatsapp',
        'email',
        'direccion',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }
}
