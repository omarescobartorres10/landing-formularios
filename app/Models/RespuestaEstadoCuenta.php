<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RespuestaEstadoCuenta extends Model
{
    protected $table = 'respuestas_estados_cuenta';

    protected $fillable = [
        'estado_cuenta_id',
        'respuesta_texto',
        'archivo_adjunto',
    ];

    public function estadoCuenta(): BelongsTo
    {
        return $this->belongsTo(EstadoCuenta::class);
    }
}
