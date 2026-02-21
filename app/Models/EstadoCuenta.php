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
        'observaciones',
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
        'comprobante_pago',
        'estado_pago',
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

    /**
     * Historial de cambios de estado
     */
    public function historial()
    {
        return $this->hasMany(HistorialEstadoCuenta::class)->orderByDesc('created_at');
    }

    /**
     * Correcciones realizadas
     */
    public function correcciones()
    {
        return $this->hasMany(CorreccionEstadoCuenta::class)->orderByDesc('created_at');
    }

    /**
     * Respuestas del contribuyente
     */
    public function respuestas()
    {
        return $this->hasMany(RespuestaEstadoCuenta::class)->orderByDesc('created_at');
    }
}
