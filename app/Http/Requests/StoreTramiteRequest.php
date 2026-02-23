<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTramiteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Formulario público
    }

    public function rules(): array
    {
        $tipo = $this->input('tipo');

        $rules = [
            'tipo'              => 'required|in:acta_catastral,constancia_no_jurisdiccion,licencia_funcionamiento,licencia_bebidas,licencia_tragamonedas,permiso_vallas,permiso_postes',
            'nombre_solicitante'=> 'required|string|max:255',
            'correo'            => 'required|email|max:255',
            'correo_confirmation'=> 'required|same:correo',
            'distrito'          => 'required|in:San Rafael Obrajuelo,San Juan Nonualco,Zacatecoluca',
        ];

        match ($tipo) {
            'acta_catastral' => array_merge($rules, [
                'nit_dui'            => 'required|string|max:20',
                'direccion'          => 'required|string|max:500',
                'matricula_inmueble' => 'required|string|max:100',
                'archivo_dui'        => 'required|file|mimes:pdf|max:5120',
                'archivo_escritura'  => 'required|file|mimes:pdf|max:5120',
            ]),
            'constancia_no_jurisdiccion' => array_merge($rules, [
                'nit_dui'                   => 'required|string|max:20',
                'direccion'                 => 'required|string|max:500',
                'matricula_inmueble'        => 'required|string|max:100',
                'archivo_dui'               => 'required|file|mimes:pdf|max:5120',
                'archivo_escritura'         => 'required|file|mimes:pdf|max:5120',
                'archivo_solvencia_municipal'=> 'required|file|mimes:pdf|max:5120',
            ]),
            'licencia_funcionamiento' => array_merge($rules, [
                'direccion'          => 'required|string|max:500',
                'nit_dui'            => 'required|string|max:20',
                'razon_social'       => 'required|string|max:200',
                'actividad_economica'=> 'required|string|max:255',
                'archivo_dui'        => 'required|file|mimes:pdf|max:5120',
                'nrc'                => 'nullable|string|max:50',
                'archivo_nrc'        => 'nullable|file|mimes:pdf|max:5120',
                'nombre_comercial'   => 'nullable|string|max:150',
            ]),
            'licencia_bebidas', 'licencia_tragamonedas' => array_merge($rules, [
                'direccion'                     => 'required|string|max:500',
                'nit_dui'                       => 'required|string|max:20',
                'razon_social'                  => 'required|string|max:200',
                'nombre_comercial'              => 'nullable|string|max:150',
                'nrc'                           => 'nullable|string|max:50',
                'archivo_solvencia_policial'    => 'required|file|mimes:pdf|max:5120',
                'archivo_antecedentes_penales'  => 'required|file|mimes:pdf|max:5120',
                'archivo_solicitud_consejo'     => 'required|file|mimes:pdf|max:5120',
                'archivo_solvencia_municipal'   => 'required|file|mimes:pdf|max:5120',
            ]),
            'permiso_vallas' => array_merge($rules, [
                'direccion'          => 'required|string|max:500',
                'nit_dui'            => 'required|string|max:20',
                'razon_social'       => 'required|string|max:200',
                'nombre_comercial'   => 'nullable|string|max:150',
                'nrc'                => 'nullable|string|max:50',
                'alto'               => 'required|numeric|min:0.01',
                'ancho'              => 'required|numeric|min:0.01',
                'metros_cuadrados'   => 'required|numeric|min:0.01',
                'cantidad_caras'     => 'required|integer|min:1',
                'archivo_fotomontaje'=> 'required|file|mimes:pdf|max:5120',
            ]),
            'permiso_postes' => array_merge($rules, [
                'direccion'              => 'required|string|max:500',
                'nit_dui'               => 'required|string|max:20',
                'razon_social'          => 'required|string|max:200',
                'nombre_comercial'      => 'nullable|string|max:150',
                'nrc'                   => 'nullable|string|max:50',
                'cantidad_postes'       => 'required|integer|min:1',
                'metros_lineales_cable' => 'required|numeric|min:0.01',
                'archivo_plano'         => 'required|file|mimes:pdf|max:5120',
            ]),
            default => [],
        };

        // Reglas adicionales por tipo (aplicadas directamente al array $rules)
        if (in_array($tipo, ['acta_catastral', 'constancia_no_jurisdiccion'])) {
            $rules['nit_dui']            = 'required|string|max:20';
            $rules['direccion']          = 'required|string|max:500';
            $rules['matricula_inmueble'] = 'required|string|max:100';
            $rules['archivo_dui']        = 'required|file|mimes:pdf|max:5120';
            $rules['archivo_escritura']  = 'required|file|mimes:pdf|max:5120';
            if ($tipo === 'constancia_no_jurisdiccion') {
                $rules['archivo_solvencia_municipal'] = 'required|file|mimes:pdf|max:5120';
            }
        } elseif ($tipo === 'licencia_funcionamiento') {
            $rules['direccion']          = 'required|string|max:500';
            $rules['nit_dui']            = 'required|string|max:20';
            $rules['razon_social']       = 'required|string|max:200';
            $rules['actividad_economica']= 'required|string|max:255';
            $rules['archivo_dui']        = 'required|file|mimes:pdf|max:5120';
            $rules['nrc']                = 'nullable|string|max:50';
            $rules['archivo_nrc']        = 'nullable|file|mimes:pdf|max:5120';
            $rules['nombre_comercial']   = 'nullable|string|max:150';
        } elseif (in_array($tipo, ['licencia_bebidas', 'licencia_tragamonedas'])) {
            $rules['direccion']                     = 'required|string|max:500';
            $rules['nit_dui']                       = 'required|string|max:20';
            $rules['razon_social']                  = 'required|string|max:200';
            $rules['nombre_comercial']              = 'nullable|string|max:150';
            $rules['nrc']                           = 'nullable|string|max:50';
            $rules['archivo_solvencia_policial']    = 'required|file|mimes:pdf|max:5120';
            $rules['archivo_antecedentes_penales']  = 'required|file|mimes:pdf|max:5120';
            $rules['archivo_solicitud_consejo']     = 'required|file|mimes:pdf|max:5120';
            $rules['archivo_solvencia_municipal']   = 'required|file|mimes:pdf|max:5120';
        } elseif ($tipo === 'permiso_vallas') {
            $rules['direccion']          = 'required|string|max:500';
            $rules['nit_dui']            = 'required|string|max:20';
            $rules['razon_social']       = 'required|string|max:200';
            $rules['nombre_comercial']   = 'nullable|string|max:150';
            $rules['nrc']                = 'nullable|string|max:50';
            $rules['alto']               = 'required|numeric|min:0.01';
            $rules['ancho']              = 'required|numeric|min:0.01';
            $rules['metros_cuadrados']   = 'required|numeric|min:0.01';
            $rules['cantidad_caras']     = 'required|integer|min:1';
            $rules['archivo_fotomontaje']= 'required|file|mimes:pdf|max:5120';
        } elseif ($tipo === 'permiso_postes') {
            $rules['direccion']              = 'required|string|max:500';
            $rules['nit_dui']               = 'required|string|max:20';
            $rules['razon_social']          = 'required|string|max:200';
            $rules['nombre_comercial']      = 'nullable|string|max:150';
            $rules['nrc']                   = 'nullable|string|max:50';
            $rules['cantidad_postes']       = 'required|integer|min:1';
            $rules['metros_lineales_cable'] = 'required|numeric|min:0.01';
            $rules['archivo_plano']         = 'required|file|mimes:pdf|max:5120';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'tipo.required'              => 'Debe seleccionar un tipo de trámite.',
            'tipo.in'                    => 'El tipo de trámite seleccionado no es válido.',
            'nombre_solicitante.required'=> 'El nombre del solicitante es obligatorio.',
            'correo.required'            => 'El correo electrónico es obligatorio.',
            'correo.email'               => 'Ingrese un correo electrónico válido.',
            'correo_confirmation.required'=> 'Debe confirmar su correo electrónico.',
            'correo_confirmation.same'   => 'Los correos electrónicos no coinciden.',
            'distrito.required'          => 'Debe seleccionar un distrito.',
            'distrito.in'                => 'Seleccione un distrito válido.',
            'nit_dui.required'           => 'El NIT/DUI es obligatorio.',
            'direccion.required'         => 'La dirección es obligatoria.',
            'matricula_inmueble.required'=> 'La matrícula del inmueble es obligatoria.',
            'razon_social.required'      => 'La razón social es obligatoria.',
            'actividad_economica.required'=> 'La actividad económica es obligatoria.',
            'alto.required'              => 'El alto es obligatorio.',
            'ancho.required'             => 'El ancho es obligatorio.',
            'cantidad_caras.required'    => 'La cantidad de caras es obligatoria.',
            'cantidad_postes.required'   => 'La cantidad de postes es obligatoria.',
            'metros_lineales_cable.required' => 'Los metros lineales de cable son obligatorios.',
            'archivo_dui.required'               => 'La copia del DUI es obligatoria.',
            'archivo_escritura.required'         => 'La copia de la escritura es obligatoria.',
            'archivo_solvencia_municipal.required'=> 'La solvencia municipal es obligatoria.',
            'archivo_solvencia_policial.required' => 'La solvencia policial es obligatoria.',
            'archivo_antecedentes_penales.required'=> 'Los antecedentes penales son obligatorios.',
            'archivo_solicitud_consejo.required'  => 'La solicitud al consejo municipal es obligatoria.',
            'archivo_fotomontaje.required'        => 'El fotomontaje es obligatorio.',
            'archivo_plano.required'              => 'El plano de instalación es obligatorio.',
        ];
    }
}
