<?php

namespace App\Http\Controllers;

use App\Models\Declaracion;
use App\Mail\DeclaracionRecibida;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class DeclaracionController extends Controller
{
    public function create()
    {
        return view('declaracion.create');
    }

    public function store(Request $request)
    {
        $reglas = [
            'nombre_contribuyente' => 'required|string|max:255',
            'direccion_establecimiento' => 'required|string|max:255',
            'razon_social' => 'required|string|min:5|max:200',
            'nombre_comercial' => 'nullable|string|max:150|different:razon_social',
            'nit_dui' => ['required', 'string', 'regex:/^(\d{4}-\d{6}-\d{3}-\d{1})|(\d{8}-\d{1})$/'],
            'nrc' => 'required|string|max:50',
            'distrito_fiscal' => 'required|string',
            'municipio_residencia_fiscal' => 'required|in:San Rafael Obrajuelo,San Juan Nonualco,Zacatecoluca',
            'anio' => 'required|digits:4|integer|min:2000|max:2100',
            'monto_activo' => 'required|numeric|min:0.01|max:999999999.99',
            'correo' => 'required|email|max:255',
            'archivo_pdf' => 'required|file|mimes:pdf|max:5120',
            'tipo_solicitante' => 'required|in:propietario,representante,apoderado',
        ];

        // Reglas condicionales para apoderado
        if ($request->tipo_solicitante === 'apoderado') {
            $reglas['archivo_dui_apoderado'] = 'required|file|mimes:pdf,jpeg,png,jpg|max:5120';
            $reglas['archivo_poder'] = 'required_without:archivo_autorizacion|nullable|file|mimes:pdf|max:5120';
            $reglas['archivo_autorizacion'] = 'required_without:archivo_poder|nullable|file|mimes:pdf|max:5120';
        }

        $mensajes = [
            'nit_dui.regex' => 'El formato del NIT (0000-000000-000-0) o DUI (00000000-0) es inválido.',
            'nombre_contribuyente.required' => 'El nombre del contribuyente es obligatorio.',
            'direccion_establecimiento.required' => 'La dirección del establecimiento es obligatoria.',
            'razon_social.required' => 'La razón social es obligatoria.',
            'razon_social.min' => 'La razón social debe tener al menos 5 caracteres.',
            'razon_social.max' => 'La razón social no puede exceder 200 caracteres.',
            'nombre_comercial.different' => 'El nombre comercial debe ser diferente a la razón social.',
            'nombre_comercial.max' => 'El nombre comercial no puede exceder 150 caracteres.',
            'nit_dui.required' => 'El NIT/DUI es obligatorio.',
            'nrc.required' => 'El NRC es obligatorio.',
            'municipio_residencia_fiscal.required' => 'Debe seleccionar un municipio.',
            'municipio_residencia_fiscal.in' => 'Seleccione un municipio válido.',
            'anio.required' => 'El año es obligatorio.',
            'monto_activo.required' => 'El monto es obligatorio.',
            'monto_activo.min' => 'El monto debe ser mayor a $0.00.',
            'monto_activo.max' => 'El monto máximo permitido es $999,999,999.99.',
            'correo.required' => 'El correo es obligatorio.',
            'archivo_pdf.required' => 'Debe adjuntar el archivo PDF de la declaración.',
            'archivo_pdf.mimes' => 'El archivo de declaración debe ser formato PDF.',
            'archivo_pdf.max' => 'El archivo no debe pesar más de 5MB.',
            
            // Mensajes nuevos
            'archivo_dui_apoderado.required' => 'El DUI del apoderado es obligatorio.',
            'archivo_dui_apoderado.mimes' => 'El DUI debe ser PDF o imagen.',
            'archivo_poder.required_without' => 'Debe subir el Poder Legal o la Autorización notarial.',
            'archivo_poder.mimes' => 'El Poder debe ser PDF.',
            'archivo_autorizacion.required_without' => 'Debe subir la Autorización notarial o el Poder Legal.',
            'archivo_autorizacion.mimes' => 'La autorización debe ser PDF.',
        ];

        $request->validate($reglas, $mensajes);

        try {
            $dbName = DB::connection()->getDatabaseName();
            Log::info("Intento de guardar en BD: {$dbName}");

            // Guardar archivo principal
            $pathPrincipal = $request->file('archivo_pdf')->store('declaraciones');
            
            // Guardar archivos de apoderado si existen
            $pathDui = null;
            $pathPoder = null;
            $pathAutorizacion = null;

            if ($request->tipo_solicitante === 'apoderado') {
                if ($request->hasFile('archivo_dui_apoderado')) {
                    $pathDui = $request->file('archivo_dui_apoderado')->store('documentos_legales');
                }
                if ($request->hasFile('archivo_poder')) {
                    $pathPoder = $request->file('archivo_poder')->store('documentos_legales');
                }
                if ($request->hasFile('archivo_autorizacion')) {
                    $pathAutorizacion = $request->file('archivo_autorizacion')->store('documentos_legales');
                }
            }

            // Generar código de seguimiento único
            $year = date('Y');
            $lastDeclaracion = Declaracion::whereYear('created_at', $year)->latest('id')->first();
            $sequence = $lastDeclaracion ? ($lastDeclaracion->id + 1) : 1;
            $codigoSeguimiento = sprintf('DECL-%s-%05d', $year, $sequence);

            $declaracion = Declaracion::create([
                'codigo_seguimiento' => $codigoSeguimiento,
                'nombre_contribuyente' => $request->nombre_contribuyente,
                'direccion_establecimiento' => $request->direccion_establecimiento,
                'razon_social' => $request->razon_social,
                'nombre_comercial' => $request->nombre_comercial,
                'nit_dui' => $request->nit_dui,
                'nrc' => $request->nrc,
                'distrito_fiscal' => $request->distrito_fiscal,
                'municipio_residencia_fiscal' => $request->municipio_residencia_fiscal,
                'anio' => $request->anio,
                'monto_activo' => $request->monto_activo,
                'correo' => $request->correo,
                'archivo_pdf' => $pathPrincipal,
                
                // Nuevos campos
                'tipo_solicitante' => $request->tipo_solicitante,
                'archivo_dui_apoderado' => $pathDui,
                'archivo_poder' => $pathPoder,
                'archivo_autorizacion' => $pathAutorizacion,
            ]);

            $msg = "¡Declaración enviada exitosamente!";

            // Intentar enviar correo
            try {
                $copias = explode(',', env('MAIL_JEFES', env('MAIL_USERNAME')));
                $copias = array_map('trim', $copias); // Limpiar espacios
                
                Mail::to($declaracion->correo)
                    ->bcc($copias)
                    ->send(new DeclaracionRecibida($declaracion));
            } catch (\Exception $e) {
                Log::error("Fallo envío correo DeclaracionRecibida: " . $e->getMessage());
            }

            return view('declaracion.success', compact('declaracion'));

        } catch (\Exception $e) {
            Log::error("Error crítico guardando declaración: " . $e->getMessage());
            return back()->withInput()->with('error', 'Error del sistema al guardar: ' . $e->getMessage());
        }
    }
}
