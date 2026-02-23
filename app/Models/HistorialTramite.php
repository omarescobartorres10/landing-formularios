<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialTramite extends Model
{
    protected $table = 'historial_tramites';

    protected $fillable = [
        'tramite_id',
        'user_id',
        'estado_anterior',
        'estado_nuevo',
        'observaciones',
        'archivo_adjunto',
    ];

    public function tramite()
    {
        return $this->belongsTo(Tramite::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
