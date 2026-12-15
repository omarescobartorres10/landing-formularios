<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Declaracion extends Model
{
    use HasFactory;

    protected $table = 'declaraciones';

    protected $fillable = [
        'codigo_seguimiento',
        'nombre_contribuyente',
        'direccion_establecimiento',
        'razon_social',
        'nombre_comercial',
        'actividad_economica',
        'tipo_contribuyente',
        'nit_dui',
        'nrc',
        'distrito_fiscal',
        'municipio_residencia_fiscal',
        'anio',
        'monto_activo',
        'correo',
        'archivo_pdf',
        'estado',
        'observaciones',
        'tipo_solicitante',
        'archivo_dui_apoderado',
        'archivo_poder',
        'archivo_autorizacion',
        'comprobante_pago',
        'estado_pago',
    ];

    protected $casts = [
        'monto_activo' => 'decimal:2',
        'anio' => 'integer',
    ];

    /**
     * Relación con respuestas del contribuyente
     */
    public function respuestas(): HasMany
    {
        return $this->hasMany(RespuestaDeclaracion::class);
    }

    /**
     * Relación con historial de cambios
     */
    public function historial(): HasMany
    {
        return $this->hasMany(HistorialDeclaracion::class);
    }

    /**
     * Relación con correcciones del contribuyente
     */
    public function correcciones(): HasMany
    {
        return $this->hasMany(CorreccionDeclaracion::class);
    }
}
