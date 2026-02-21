<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RespuestaTramite extends Model
{
    protected $table = 'respuestas_tramites';

    protected $fillable = [
        'tramite_id',
        'respuesta_texto',
        'archivo_adjunto',
    ];

    public function tramite(): BelongsTo
    {
        return $this->belongsTo(Tramite::class);
    }
}
