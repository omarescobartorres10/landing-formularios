<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CorreccionTramite extends Model
{
    protected $table = 'correcciones_tramites';

    protected $fillable = [
        'tramite_id',
        'campo',
        'valor_anterior',
        'valor_nuevo',
    ];

    public function tramite(): BelongsTo
    {
        return $this->belongsTo(Tramite::class);
    }
}
