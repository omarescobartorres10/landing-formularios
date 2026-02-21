<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tramite extends Model
{
    use HasFactory;

    protected $table = 'tramites';

    protected $fillable = [
        'codigo_seguimiento',
        'tipo',
        'estado',
        // Comunes
        'nombre_solicitante',
        'correo',
        'distrito',
        'direccion',
        // Lógica declaraciones
        'razon_social',
        'nombre_comercial',
        'nit_dui',
        'nrc',
        'actividad_economica',
        // Catastro
        'matricula_inmueble',
        // Vallas
        'alto',
        'ancho',
        'metros_cuadrados',
        'cantidad_caras',
        // Postes
        'cantidad_postes',
        'metros_lineales_cable',
        // Archivos
        'archivo_dui',
        'archivo_escritura',
        'archivo_solvencia_municipal',
        'archivo_solvencia_policial',
        'archivo_antecedentes_penales',
        'archivo_solicitud_consejo',
        'archivo_fotomontaje',
        'archivo_plano',
        'archivo_nrc',
        // Admin
        'observaciones',
        'comprobante_pago',
        'estado_pago',
    ];

    protected $casts = [
        'alto' => 'decimal:2',
        'ancho' => 'decimal:2',
        'metros_cuadrados' => 'decimal:2',
        'metros_lineales_cable' => 'decimal:2',
        'cantidad_caras' => 'integer',
        'cantidad_postes' => 'integer',
    ];

    /**
     * Mapa de tipos con nombres legibles
     */
    public const TIPOS = [
        'acta_catastral' => 'Acta Catastral',
        'constancia_no_jurisdiccion' => 'Constancia de No Jurisdicción',
        'licencia_funcionamiento' => 'Licencia de Funcionamiento de Empresas',
        'licencia_bebidas' => 'Licencia de Bebidas Alcohólicas',
        'licencia_tragamonedas' => 'Licencia de Máquinas Tragamonedas',
        'permiso_vallas' => 'Permiso de Vallas Publicitarias',
        'permiso_postes' => 'Permiso de Postes y Fibra Óptica',
    ];

    /**
     * Categorías de trámites
     */
    public const CATEGORIAS = [
        'catastro' => [
            'nombre' => 'Catastro',
            'tipos' => ['acta_catastral', 'constancia_no_jurisdiccion'],
        ],
        'licencias' => [
            'nombre' => 'Licencias y Permisos',
            'tipos' => ['licencia_funcionamiento', 'licencia_bebidas', 'licencia_tragamonedas'],
        ],
        'permisos' => [
            'nombre' => 'Permisos',
            'tipos' => ['permiso_vallas', 'permiso_postes'],
        ],
    ];

    /**
     * Historial de cambios de estado
     */
    public function historial()
    {
        return $this->hasMany(HistorialTramite::class)->orderByDesc('created_at');
    }

    /**
     * Correcciones realizadas al trámite
     */
    public function correcciones()
    {
        return $this->hasMany(CorreccionTramite::class)->orderByDesc('created_at');
    }

    /**
     * Respuestas del contribuyente
     */
    public function respuestas()
    {
        return $this->hasMany(RespuestaTramite::class)->orderByDesc('created_at');
    }

    /**
     * Obtener nombre legible del tipo
     */
    public function getNombreTipoAttribute(): string
    {
        return self::TIPOS[$this->tipo] ?? $this->tipo;
    }

    /**
     * Generar código de seguimiento único
     */
    public static function generarCodigo(): string
    {
        do {
            $codigo = 'TR-' . strtoupper(substr(md5(uniqid()), 0, 8));
        } while (self::where('codigo_seguimiento', $codigo)->exists());

        return $codigo;
    }

    /**
     * Archivos disponibles según el tipo de trámite
     */
    public static function archivosRequeridos(string $tipo): array
    {
        return match ($tipo) {
            'acta_catastral' => ['archivo_dui', 'archivo_escritura'],
            'constancia_no_jurisdiccion' => ['archivo_dui', 'archivo_escritura', 'archivo_solvencia_municipal'],
            'licencia_funcionamiento' => ['archivo_dui', 'archivo_nrc'],
            'licencia_bebidas', 'licencia_tragamonedas' => [
                'archivo_solvencia_policial',
                'archivo_antecedentes_penales',
                'archivo_solicitud_consejo',
                'archivo_solvencia_municipal',
            ],
            'permiso_vallas' => ['archivo_fotomontaje'],
            'permiso_postes' => ['archivo_plano'],
            default => [],
        };
    }

    /**
     * Etiquetas legibles para los campos de archivo
     */
    public static function etiquetaArchivo(string $campo): string
    {
        return match ($campo) {
            'archivo_dui' => 'Copia de DUI',
            'archivo_escritura' => 'Copia de Escritura',
            'archivo_solvencia_municipal' => 'Solvencia Municipal',
            'archivo_solvencia_policial' => 'Solvencia Policial',
            'archivo_antecedentes_penales' => 'Antecedentes Penales',
            'archivo_solicitud_consejo' => 'Solicitud al Consejo Municipal',
            'archivo_fotomontaje' => 'Fotomontaje del Elemento Publicitario',
            'archivo_plano' => 'Plano de la Instalación',
            'archivo_nrc' => 'NRC (si aplica)',
            default => $campo,
        };
    }
}
