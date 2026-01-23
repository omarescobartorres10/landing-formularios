<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Declaracion extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre_contribuyente',
        'direccion_establecimiento',
        'nit_dui',
        'nrc',
        'anio',
        'monto_activo',
        'correo',
        'archivo_pdf',
        'estado'
    ];
}
