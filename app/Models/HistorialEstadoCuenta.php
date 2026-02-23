<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialEstadoCuenta extends Model
{
    protected $table = 'historial_estados_cuenta';

    protected $fillable = [
        'estado_cuenta_id',
        'user_id',
        'estado_anterior',
        'estado_nuevo',
        'observaciones',
        'archivo_adjunto',
    ];

    public function estadoCuenta()
    {
        return $this->belongsTo(EstadoCuenta::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
