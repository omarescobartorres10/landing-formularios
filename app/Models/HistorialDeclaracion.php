<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialDeclaracion extends Model
{
    protected $table = 'historial_declaraciones';

    protected $fillable = [
        'declaracion_id',
        'user_id',
        'accion',
        'estado_anterior',
        'estado_nuevo',
        'descripcion',
        'archivo_adjunto',
    ];

    public function declaracion()
    {
        return $this->belongsTo(Declaracion::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
