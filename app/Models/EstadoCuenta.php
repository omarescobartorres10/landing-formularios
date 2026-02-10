<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadoCuenta extends Model
{
    use HasFactory;
    
    protected $table = 'estados_cuenta';

    protected $fillable = [
        'tipo_consulta',
        'distrito',
        'correo',
        'codigo_seguimiento',
        'estado',
        // Campos empresa
        'nombre_contribuyente',
        'tipo_persona',
        'direccion',
        'denominacion_comercial',
        'nit_dui',
        // Campos inmueble
        'nombre_propietario',
        'dui_nit_inmueble',
        'direccion_inmueble',
        'matricula_inmueble',
        // Archivos apoderado
        'archivo_dui',
        'archivo_poder',
        'archivo_autorizacion',
    ];

    /**
     * Generar código de seguimiento único
     */
    public static function generarCodigo(): string
    {
        do {
            $codigo = 'EC-' . strtoupper(substr(md5(uniqid()), 0, 8));
        } while (self::where('codigo_seguimiento', $codigo)->exists());

        return $codigo;
    }
}
