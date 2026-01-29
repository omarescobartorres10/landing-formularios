<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CorreccionDeclaracion extends Model
{
    use HasFactory;

    protected $table = 'correcciones_declaraciones';

    protected $fillable = [
        'declaracion_id',
        'campo',
        'valor_anterior',
        'valor_nuevo',
    ];

    /**
     * Relación con Declaracion
     */
    public function declaracion(): BelongsTo
    {
        return $this->belongsTo(Declaracion::class);
    }
}
