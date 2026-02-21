<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CorreccionEstadoCuenta extends Model
{
    protected $table = 'correcciones_estados_cuenta';

    protected $fillable = [
        'estado_cuenta_id',
        'campo',
        'valor_anterior',
        'valor_nuevo',
    ];

    public function estadoCuenta(): BelongsTo
    {
        return $this->belongsTo(EstadoCuenta::class);
    }
}
