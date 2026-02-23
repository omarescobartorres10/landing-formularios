<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEstadoCuentaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Formulario público
    }

    public function rules(): array
    {
        $rules = [
            'tipo_consulta' => 'required|in:empresa,inmueble',
            'distrito'      => 'required|in:San Rafael Obrajuelo,San Juan Nonualco,Zacatecoluca',
            'correo'        => 'required|email|max:255',
            'correo_confirmation' => 'required|same:correo',
        ];

        if ($this->input('tipo_consulta') === 'empresa') {
            $rules['nombre_contribuyente']    = 'required|string|max:255';
            $rules['tipo_persona']            = 'required|in:propietario,representante,apoderado';
            $rules['direccion']               = 'required|string|max:500';
            $rules['denominacion_comercial']  = 'required|string|max:255';
            $rules['nit_dui']                 = 'required|string|max:20';
            $rules['matricula_inmueble']      = 'nullable|string|max:50';

            if ($this->input('tipo_persona') === 'apoderado') {
                $rules['archivo_dui'] = 'required|file|mimes:pdf,jpg,jpeg,png|max:5120';
            }
        } else {
            $rules['nombre_propietario'] = 'required|string|max:255';
            $rules['dui_nit']            = 'required|string|max:20';
            $rules['direccion_inmueble'] = 'required|string|max:500';
            $rules['matricula_inmueble'] = 'required|string|max:50';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'tipo_consulta.required'         => 'Debe seleccionar el tipo de consulta.',
            'tipo_consulta.in'               => 'Tipo de consulta inválido.',
            'distrito.required'              => 'Debe seleccionar un distrito.',
            'distrito.in'                    => 'Seleccione un distrito válido.',
            'correo.required'                => 'El correo electrónico es obligatorio.',
            'correo.email'                   => 'Ingrese un correo electrónico válido.',
            'correo_confirmation.required'   => 'Debe confirmar su correo electrónico.',
            'correo_confirmation.same'       => 'Los correos electrónicos no coinciden.',
            'nombre_contribuyente.required'  => 'El nombre del contribuyente es obligatorio.',
            'tipo_persona.required'          => 'Debe seleccionar el tipo de persona.',
            'direccion.required'             => 'La dirección es obligatoria.',
            'denominacion_comercial.required'=> 'La denominación comercial es obligatoria.',
            'nit_dui.required'               => 'El NIT/DUI es obligatorio.',
            'nombre_propietario.required'    => 'El nombre del propietario es obligatorio.',
            'dui_nit.required'               => 'El DUI/NIT es obligatorio.',
            'direccion_inmueble.required'    => 'La dirección del inmueble es obligatoria.',
            'matricula_inmueble.required'    => 'La matrícula del inmueble es obligatoria.',
            'archivo_dui.required'           => 'El DUI del apoderado es obligatorio.',
        ];
    }
}
