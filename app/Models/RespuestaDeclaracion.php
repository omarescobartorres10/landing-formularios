<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RespuestaDeclaracion extends Model
{
    protected $table = 'respuestas_declaraciones';

    protected $fillable = [
        'declaracion_id',
        'respuesta_texto',
        'archivo_adjunto',
    ];

    /**
     * Relación con Declaracion
     */
    public function declaracion(): BelongsTo
    {
        return $this->belongsTo(Declaracion::class);
    }
}
