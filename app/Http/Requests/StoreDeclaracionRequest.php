<?php

namespace App\Http\Requests;

use App\Services\ActividadEconomicaCatalog;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDeclaracionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Formulario público
    }

    public function rules(): array
    {
        $rules = [
            'nombre_contribuyente'        => 'required|string|max:255',
            'direccion_establecimiento'   => 'required|string|max:255',
            'razon_social'                => 'required|string|min:5|max:200',
            'nombre_comercial'            => ['required', 'string', 'max:150', 'regex:/^[\pL\pN ]+$/u', 'different:razon_social'],
            'actividad_economica'         => ['required', 'string', 'max:255', Rule::in(app(ActividadEconomicaCatalog::class)->all())],
            'tipo_contribuyente'          => 'required|in:persona_natural,persona_juridica',
            'nit_dui'                     => ['required', 'string', 'regex:/^(\d{4}-\d{6}-\d{3}-\d{1})|(\d{8}-\d{1})$/'],
            'nrc'                         => 'nullable|string|max:50',
            'distrito_fiscal'             => 'required|string',
            'municipio_residencia_fiscal' => 'required|in:San Rafael Obrajuelo,San Juan Nonualco,Zacatecoluca',
            'anio'                        => 'required|digits:4|integer|min:2000|max:2100',
            'monto_activo'                => 'required|numeric|min:0.01|max:999999999.99',
            'correo'                      => 'required|email|max:255',
            'correo_confirmation'          => 'required|same:correo',
            'archivo_pdf'                 => 'required|file|mimes:pdf|max:5120',
            'tipo_solicitante'            => 'required|in:propietario,representante,apoderado',
        ];

        // Reglas adicionales para apoderado
        if ($this->input('tipo_solicitante') === 'apoderado') {
            $rules['archivo_dui_apoderado'] = 'required|file|mimes:pdf,jpeg,png,jpg|max:5120';
            $rules['archivo_poder']         = 'required_without:archivo_autorizacion|nullable|file|mimes:pdf|max:5120';
            $rules['archivo_autorizacion']  = 'required_without:archivo_poder|nullable|file|mimes:pdf|max:5120';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'nit_dui.regex'                         => 'El formato del NIT (0000-000000-000-0) o DUI (00000000-0) es inválido.',
            'nombre_contribuyente.required'          => 'El nombre del contribuyente es obligatorio.',
            'direccion_establecimiento.required'     => 'La dirección del establecimiento es obligatoria.',
            'razon_social.required'                  => 'La razón social es obligatoria.',
            'razon_social.min'                       => 'La razón social debe tener al menos 5 caracteres.',
            'nombre_comercial.required'              => 'El nombre comercial es obligatorio.',
            'nombre_comercial.regex'                 => 'El nombre comercial solo puede contener letras, números y espacios.',
            'nombre_comercial.different'             => 'El nombre comercial debe ser diferente a la razón social.',
            'actividad_economica.required'           => 'Debe seleccionar una actividad económica.',
            'actividad_economica.in'                 => 'Seleccione una actividad económica válida del listado.',
            'tipo_contribuyente.required'             => 'Debe seleccionar el tipo de contribuyente.',
            'tipo_contribuyente.in'                   => 'Seleccione un tipo de contribuyente válido.',
            'municipio_residencia_fiscal.required'   => 'Debe seleccionar un municipio.',
            'municipio_residencia_fiscal.in'         => 'Seleccione un municipio válido.',
            'anio.required'                          => 'El año es obligatorio.',
            'monto_activo.required'                  => 'El monto es obligatorio.',
            'monto_activo.min'                       => 'El monto debe ser mayor a $0.00.',
            'monto_activo.max'                       => 'El monto máximo permitido es $999,999,999.99.',
            'correo.required'                        => 'El correo es obligatorio.',
            'correo.email'                           => 'Ingrese un correo electrónico válido.',
            'correo_confirmation.required'           => 'Debe confirmar su correo electrónico.',
            'correo_confirmation.same'               => 'Los correos electrónicos no coinciden.',
            'archivo_pdf.required'                   => 'Debe adjuntar el archivo PDF de la declaración.',
            'archivo_pdf.mimes'                      => 'El archivo de declaración debe ser formato PDF.',
            'archivo_pdf.max'                        => 'El archivo no debe pesar más de 5MB.',
            'archivo_dui_apoderado.required'         => 'El DUI del apoderado es obligatorio.',
            'archivo_dui_apoderado.mimes'            => 'El DUI debe ser PDF o imagen.',
            'archivo_poder.required_without'         => 'Debe subir el Poder Legal o la Autorización notarial.',
            'archivo_autorizacion.required_without'  => 'Debe subir la Autorización notarial o el Poder Legal.',
        ];
    }
}
