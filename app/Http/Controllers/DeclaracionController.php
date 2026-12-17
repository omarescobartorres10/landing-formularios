<?php

namespace App\Http\Controllers;

use App\Models\Declaracion;
use App\Mail\DeclaracionRecibida;
use App\Http\Requests\StoreDeclaracionRequest;
use App\Services\ActividadEconomicaCatalog;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DeclaracionController extends Controller
{
    public function create(ActividadEconomicaCatalog $catalog)
    {
        return view('declaracion.create', [
            'actividadesEconomicas' => $catalog->all(),
        ]);
    }

    public function success(string $token)
    {
        $declaracionId = session()->get('declaracion_success.' . $token);
        abort_unless($declaracionId, 404);

        $declaracion = Declaracion::findOrFail($declaracionId);

        return view('declaracion.success', compact('declaracion'));
    }

    public function store(StoreDeclaracionRequest $request)
    {
        try {
            $dbName = DB::connection()->getDatabaseName();
            Log::info("Intento de guardar en BD: {$dbName}");

            // Guardar archivos ANTES de la transacción para no bloquear disco
            $pathPrincipal = $request->file('archivo_pdf')->store('declaraciones');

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

            // Transacción con bloqueo pesimista para evitar códigos duplicados
            $declaracion = DB::transaction(function () use (
                $request, $pathPrincipal, $pathDui, $pathPoder, $pathAutorizacion
            ) {
                $year = now()->year;
                // lockForUpdate() previene race condition en inserciones concurrentes
                $lastDeclaracion = Declaracion::whereYear('created_at', $year)
                    ->lockForUpdate()
                    ->latest('id')
                    ->first();
                $sequence = $lastDeclaracion ? ($lastDeclaracion->id + 1) : 1;
                $codigoSeguimiento = sprintf('DECL-%s-%05d', $year, $sequence);

                $nombreContribuyente = $request->filled('nombre_contribuyente')
                    ? $request->nombre_contribuyente
                    : $request->razon_social;

                return Declaracion::create([
                    'codigo_seguimiento'   => $codigoSeguimiento,
                    'nombre_contribuyente' => $nombreContribuyente,
                    'direccion_establecimiento' => $request->direccion_establecimiento,
                    'razon_social'         => $request->razon_social,
                    'nombre_comercial'     => $request->nombre_comercial,
                    'actividad_economica'  => $request->actividad_economica,
                    'tipo_contribuyente'   => $request->tipo_contribuyente,
                    'nit_dui'              => $request->nit_dui,
                    'nrc'                  => $request->nrc,
                    'distrito_fiscal'      => $request->distrito_fiscal,
                    'municipio_residencia_fiscal' => $request->municipio_residencia_fiscal,
                    'anio'                 => $request->anio,
                    'monto_activo'         => $request->monto_activo,
                    'correo'               => $request->correo,
                    'archivo_pdf'          => $pathPrincipal,
                    'tipo_solicitante'     => $request->tipo_solicitante,
                    'archivo_dui_apoderado'=> $pathDui,
                    'archivo_poder'        => $pathPoder,
                    'archivo_autorizacion' => $pathAutorizacion,
                ]);
            });

            $msg = "¡Declaración enviada exitosamente!";

            // Enviar correo asincronamente (queued)
            try {
                $copias = array_filter(array_map('trim', explode(',', (string) config('mail.notificaciones_admin', ''))));

                $mail = Mail::to($declaracion->correo);
                if ($copias !== []) {
                    $mail->bcc($copias);
                }
                $mail->queue(new DeclaracionRecibida($declaracion));
            } catch (\Exception $e) {
                Log::error("Fallo encolando correo DeclaracionRecibida: " . $e->getMessage());
            }

            $confirmationToken = Str::random(64);
            $request->session()->put('declaracion_success.' . $confirmationToken, $declaracion->id);

            return redirect()->route('declaracion.success', ['token' => $confirmationToken]);

        } catch (\Exception $e) {
            Log::error('Error crítico guardando declaración.', [
                'exception' => $e,
            ]);
            return back()->withInput()->with('error',
                'Ocurrió un error interno al procesar su declaración. Por favor inténtelo nuevamente o contacte al administrador.'
            );
        }
    }
}
