<?php

namespace App\Http\Controllers;

use App\Models\Tramite;
use App\Models\HistorialTramite;
use App\Mail\TramiteRecibido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class TramiteController extends Controller
{
    /**
     * Mostrar formulario público de trámites
     */
    public function create()
    {
        return view('declaracion.tramites');
    }

    /**
     * Procesar y guardar el trámite
     */
    public function store(Request $request)
    {
        // Validación base (común a todos)
        $rules = [
            'tipo' => 'required|in:acta_catastral,constancia_no_jurisdiccion,licencia_funcionamiento,licencia_bebidas,licencia_tragamonedas,permiso_vallas,permiso_postes',
            'nombre_solicitante' => 'required|string|max:255',
            'correo' => 'required|email|max:255',
            'distrito' => 'required|in:San Rafael Obrajuelo,San Juan Nonualco,Zacatecoluca',
        ];

        $mensajes = [
            'tipo.required' => 'Debe seleccionar un tipo de trámite.',
            'tipo.in' => 'El tipo de trámite seleccionado no es válido.',
            'nombre_solicitante.required' => 'El nombre del solicitante es obligatorio.',
            'correo.required' => 'El correo electrónico es obligatorio.',
            'correo.email' => 'Ingrese un correo electrónico válido.',
            'distrito.required' => 'Debe seleccionar un distrito.',
            'distrito.in' => 'Seleccione un distrito válido.',
        ];

        // Validación condicional según tipo
        $tipo = $request->tipo;

        switch ($tipo) {
            case 'acta_catastral':
                $rules['nit_dui'] = 'required|string|max:20';
                $rules['direccion'] = 'required|string|max:500';
                $rules['matricula_inmueble'] = 'required|string|max:100';
                $rules['archivo_dui'] = 'required|file|mimes:pdf|max:5120';
                $rules['archivo_escritura'] = 'required|file|mimes:pdf|max:5120';
                $mensajes['nit_dui.required'] = 'El NIT/DUI es obligatorio.';
                $mensajes['direccion.required'] = 'La dirección del inmueble es obligatoria.';
                $mensajes['matricula_inmueble.required'] = 'La matrícula del inmueble es obligatoria.';
                $mensajes['archivo_dui.required'] = 'La copia del DUI es obligatoria.';
                $mensajes['archivo_escritura.required'] = 'La copia de la escritura es obligatoria.';
                break;

            case 'constancia_no_jurisdiccion':
                $rules['nit_dui'] = 'required|string|max:20';
                $rules['direccion'] = 'required|string|max:500';
                $rules['matricula_inmueble'] = 'required|string|max:100';
                $rules['archivo_dui'] = 'required|file|mimes:pdf|max:5120';
                $rules['archivo_escritura'] = 'required|file|mimes:pdf|max:5120';
                $rules['archivo_solvencia_municipal'] = 'required|file|mimes:pdf|max:5120';
                $mensajes['nit_dui.required'] = 'El NIT/DUI es obligatorio.';
                $mensajes['direccion.required'] = 'La dirección del inmueble es obligatoria.';
                $mensajes['matricula_inmueble.required'] = 'La matrícula del inmueble es obligatoria.';
                $mensajes['archivo_dui.required'] = 'La copia del DUI es obligatoria.';
                $mensajes['archivo_escritura.required'] = 'La copia de la escritura es obligatoria.';
                $mensajes['archivo_solvencia_municipal.required'] = 'La solvencia municipal es obligatoria.';
                break;

            case 'licencia_funcionamiento':
                $rules['direccion'] = 'required|string|max:500';
                $rules['nit_dui'] = 'required|string|max:20';
                $rules['razon_social'] = 'required|string|max:200';
                $rules['actividad_economica'] = 'required|string|max:255';
                $rules['archivo_dui'] = 'required|file|mimes:pdf|max:5120';
                $rules['nrc'] = 'nullable|string|max:50';
                $rules['archivo_nrc'] = 'nullable|file|mimes:pdf|max:5120';
                $rules['nombre_comercial'] = 'nullable|string|max:150';
                $mensajes['direccion.required'] = 'La dirección del establecimiento es obligatoria.';
                $mensajes['nit_dui.required'] = 'El NIT/DUI es obligatorio.';
                $mensajes['razon_social.required'] = 'La razón social es obligatoria.';
                $mensajes['actividad_economica.required'] = 'La actividad económica es obligatoria.';
                $mensajes['archivo_dui.required'] = 'La copia del DUI es obligatoria.';
                break;

            case 'licencia_bebidas':
            case 'licencia_tragamonedas':
                $rules['direccion'] = 'required|string|max:500';
                $rules['nit_dui'] = 'required|string|max:20';
                $rules['razon_social'] = 'required|string|max:200';
                $rules['nombre_comercial'] = 'nullable|string|max:150';
                $rules['nrc'] = 'nullable|string|max:50';
                $rules['archivo_solvencia_policial'] = 'required|file|mimes:pdf|max:5120';
                $rules['archivo_antecedentes_penales'] = 'required|file|mimes:pdf|max:5120';
                $rules['archivo_solicitud_consejo'] = 'required|file|mimes:pdf|max:5120';
                $rules['archivo_solvencia_municipal'] = 'required|file|mimes:pdf|max:5120';
                $mensajes['direccion.required'] = 'La dirección del establecimiento es obligatoria.';
                $mensajes['nit_dui.required'] = 'El NIT/DUI es obligatorio.';
                $mensajes['razon_social.required'] = 'La razón social es obligatoria.';
                $mensajes['archivo_solvencia_policial.required'] = 'La solvencia policial es obligatoria.';
                $mensajes['archivo_antecedentes_penales.required'] = 'Los antecedentes penales son obligatorios.';
                $mensajes['archivo_solicitud_consejo.required'] = 'La solicitud al consejo municipal es obligatoria.';
                $mensajes['archivo_solvencia_municipal.required'] = 'La solvencia municipal es obligatoria.';
                break;

            case 'permiso_vallas':
                $rules['direccion'] = 'required|string|max:500';
                $rules['nit_dui'] = 'required|string|max:20';
                $rules['razon_social'] = 'required|string|max:200';
                $rules['nombre_comercial'] = 'nullable|string|max:150';
                $rules['nrc'] = 'nullable|string|max:50';
                $rules['alto'] = 'required|numeric|min:0.01';
                $rules['ancho'] = 'required|numeric|min:0.01';
                $rules['metros_cuadrados'] = 'required|numeric|min:0.01';
                $rules['cantidad_caras'] = 'required|integer|min:1';
                $rules['archivo_fotomontaje'] = 'required|file|mimes:pdf|max:5120';
                $mensajes['direccion.required'] = 'La dirección es obligatoria.';
                $mensajes['nit_dui.required'] = 'El NIT/DUI es obligatorio.';
                $mensajes['razon_social.required'] = 'La razón social es obligatoria.';
                $mensajes['alto.required'] = 'El alto es obligatorio.';
                $mensajes['ancho.required'] = 'El ancho es obligatorio.';
                $mensajes['metros_cuadrados.required'] = 'Los metros cuadrados son obligatorios.';
                $mensajes['cantidad_caras.required'] = 'La cantidad de caras es obligatoria.';
                $mensajes['archivo_fotomontaje.required'] = 'El fotomontaje es obligatorio.';
                break;

            case 'permiso_postes':
                $rules['direccion'] = 'required|string|max:500';
                $rules['nit_dui'] = 'required|string|max:20';
                $rules['razon_social'] = 'required|string|max:200';
                $rules['nombre_comercial'] = 'nullable|string|max:150';
                $rules['nrc'] = 'nullable|string|max:50';
                $rules['cantidad_postes'] = 'nullable|integer|min:1|required_without:metros_lineales_cable';
                $rules['metros_lineales_cable'] = 'nullable|numeric|min:0.01|required_without:cantidad_postes';
                $rules['archivo_plano'] = 'required|file|mimes:pdf|max:5120';
                $mensajes['direccion.required'] = 'La dirección de instalación es obligatoria.';
                $mensajes['nit_dui.required'] = 'El NIT/DUI es obligatorio.';
                $mensajes['razon_social.required'] = 'La razón social es obligatoria.';
                $mensajes['cantidad_postes.required_without'] = 'Debe indicar la cantidad de postes o los metros lineales de cable (al menos uno).';
                $mensajes['metros_lineales_cable.required_without'] = 'Debe indicar los metros lineales de cable o la cantidad de postes (al menos uno).';
                $mensajes['archivo_plano.required'] = 'El plano de instalación es obligatorio.';
                break;
        }

        // Mensajes comunes para archivos
        $mensajes['archivo_dui.mimes'] = 'El DUI debe ser formato PDF.';
        $mensajes['archivo_dui.max'] = 'El archivo no debe pesar más de 5MB.';
        $mensajes['archivo_escritura.mimes'] = 'La escritura debe ser formato PDF.';
        $mensajes['archivo_escritura.max'] = 'El archivo no debe pesar más de 5MB.';
        $mensajes['archivo_solvencia_municipal.mimes'] = 'La solvencia municipal debe ser formato PDF.';
        $mensajes['archivo_solvencia_policial.mimes'] = 'La solvencia policial debe ser formato PDF.';
        $mensajes['archivo_antecedentes_penales.mimes'] = 'Los antecedentes penales deben ser formato PDF.';
        $mensajes['archivo_solicitud_consejo.mimes'] = 'La solicitud al consejo debe ser formato PDF.';
        $mensajes['archivo_fotomontaje.mimes'] = 'El fotomontaje debe ser formato PDF.';
        $mensajes['archivo_plano.mimes'] = 'El plano debe ser formato PDF.';
        $mensajes['archivo_nrc.mimes'] = 'El NRC debe ser formato PDF.';

        $request->validate($rules, $mensajes);

        try {
            // Generar código de seguimiento
            $codigo = Tramite::generarCodigo();

            // Preparar datos base
            $data = [
                'codigo_seguimiento' => $codigo,
                'tipo' => $tipo,
                'estado' => 'pendiente',
                'nombre_solicitante' => $request->nombre_solicitante,
                'correo' => $request->correo,
                'distrito' => $request->distrito,
            ];

            // Campos opcionales comunes
            $camposTexto = [
                'direccion', 'razon_social', 'nombre_comercial',
                'nit_dui', 'nrc', 'actividad_economica', 'matricula_inmueble',
            ];
            foreach ($camposTexto as $campo) {
                if ($request->filled($campo)) {
                    $data[$campo] = $request->$campo;
                }
            }

            // Campos numéricos
            $camposNumericos = [
                'alto', 'ancho', 'metros_cuadrados', 'cantidad_caras',
                'cantidad_postes', 'metros_lineales_cable',
            ];
            foreach ($camposNumericos as $campo) {
                if ($request->filled($campo)) {
                    $data[$campo] = $request->$campo;
                }
            }

            // Procesar archivos
            $camposArchivo = [
                'archivo_dui', 'archivo_escritura', 'archivo_solvencia_municipal',
                'archivo_solvencia_policial', 'archivo_antecedentes_penales',
                'archivo_solicitud_consejo', 'archivo_fotomontaje', 'archivo_plano',
                'archivo_nrc',
            ];
            foreach ($camposArchivo as $campo) {
                if ($request->hasFile($campo)) {
                    $data[$campo] = $request->file($campo)->store("tramites/{$tipo}", 'public');
                }
            }

            // Crear registro
            $tramite = Tramite::create($data);

            // Enviar email de confirmación
            try {
                $copias = explode(',', env('MAIL_JEFES', env('MAIL_USERNAME')));
                $copias = array_map('trim', $copias);
                
                Mail::to($tramite->correo)
                    ->bcc($copias)
                    ->send(new TramiteRecibido($tramite));
            } catch (\Exception $e) {
                Log::error("Error enviando email de trámite: " . $e->getMessage());
            }

            return redirect()->route('tramites.create')
                ->with('success', "Su trámite ha sido recibido exitosamente. Código de seguimiento: {$codigo}");

        } catch (\Exception $e) {
            Log::error("Error guardando trámite: " . $e->getMessage());
            return back()->withInput()->with('error', 'Error del sistema al guardar: ' . $e->getMessage());
        }
    }

    /**
     * Panel admin - listar trámites
     */
    public function adminIndex(Request $request)
    {
        $query = Tramite::query()->with('historial.user')->orderByDesc('created_at');

        // Filtro por tipo
        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        // Filtro por estado
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        // Filtro por búsqueda
        if ($request->filled('buscar')) {
            $search = $request->buscar;
            $query->where(function ($q) use ($search) {
                $q->where('nombre_solicitante', 'like', "%{$search}%")
                  ->orWhere('codigo_seguimiento', 'like', "%{$search}%")
                  ->orWhere('correo', 'like', "%{$search}%")
                  ->orWhere('nit_dui', 'like', "%{$search}%");
            });
        }

        // Filtro por distrito (si usuario es delegado)
        $user = auth()->user();
        if ($user->rol === 'delegado' && $user->distrito) {
            $query->where('distrito', $user->distrito);
        }

        $tramites = $query->paginate(20);
        $tipos = Tramite::TIPOS;

        return view('declaracion.admin-tramites', compact('tramites', 'tipos'))->with([
            'notifDeclaraciones' => \App\Models\Declaracion::whereIn('estado', ['pendiente', 'subsanado'])->count(),
            'notifTramites' => Tramite::whereIn('estado', ['pendiente', 'subsanado', 'emision_recibos'])->count(),
            'notifEstadosCuenta' => \App\Models\EstadoCuenta::whereIn('estado', ['pendiente', 'subsanado', 'emision_recibos'])->count(),
        ]);
    }

    /**
     * Actualizar estado del trámite
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|in:pendiente,en_proceso,aprobado,rechazado,observado,subsanado,emision_recibos,envio_recibos,finalizado',
            'observaciones' => 'nullable|string|max:1000',
            'archivo_adjunto' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $tramite = Tramite::findOrFail($id);
        $estadoAnterior = $tramite->estado;

        $tramite->update([
            'estado' => $request->estado,
            'observaciones' => $request->observaciones,
        ]);

        // Registrar en historial
        HistorialTramite::create([
            'tramite_id' => $tramite->id,
            'user_id' => Auth::id(),
            'estado_anterior' => $estadoAnterior,
            'estado_nuevo' => $request->estado,
            'observaciones' => $request->observaciones,
        ]);

        // Enviar email de notificación
        try {
            $archivoAdjunto = null;
            if ($request->hasFile('archivo_adjunto')) {
                $archivoAdjunto = $request->file('archivo_adjunto')->getRealPath();
            }

            $copias = explode(',', env('MAIL_JEFES', env('MAIL_USERNAME')));
            $copias = array_map('trim', $copias);

            Mail::to($tramite->correo)
                ->bcc($copias)
                ->send(new \App\Mail\TramiteEstadoActualizado($tramite, $archivoAdjunto));
        } catch (\Exception $e) {
            \Log::error("Error enviando email de actualización de trámite: " . $e->getMessage());
        }

        return back()->with('success', 'Estado del trámite actualizado correctamente.');
    }

    /**
     * Reenviar recibo al contribuyente
     */
    public function reenviarRecibo($id)
    {
        $tramite = Tramite::findOrFail($id);

        if (!$tramite->comprobante_pago) {
            return response()->json(['message' => 'Este trámite no tiene comprobante de pago.'], 400);
        }

        try {
            $comprobantePath = storage_path('app/public/' . $tramite->comprobante_pago);

            $copias = explode(',', env('MAIL_JEFES', env('MAIL_USERNAME')));
            $copias = array_map('trim', $copias);

            // Update status to envio_recibos
            $estadoAnterior = $tramite->estado;
            $tramite->estado = 'envio_recibos';
            $tramite->save();

            // Log status change
            HistorialTramite::create([
                'tramite_id' => $tramite->id,
                'user_id' => Auth::id(),
                'estado_anterior' => $estadoAnterior,
                'estado_nuevo' => 'envio_recibos',
                'observaciones' => 'Recibo reenviado al contribuyente',
            ]);

            Mail::to($tramite->correo)
                ->bcc($copias)
                ->send(new \App\Mail\TramiteEstadoActualizado($tramite, file_exists($comprobantePath) ? $comprobantePath : null));

            return response()->json(['message' => 'Recibo reenviado exitosamente a ' . $tramite->correo]);
        } catch (\Exception $e) {
            \Log::error("Error reenviando recibo: " . $e->getMessage());
            return response()->json(['message' => 'Error al reenviar: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Descargar archivo adjunto
     */
    public function download($id, $tipo)
    {
        $tramite = Tramite::findOrFail($id);

        $camposPermitidos = [
            'archivo_dui', 'archivo_escritura', 'archivo_solvencia_municipal',
            'archivo_solvencia_policial', 'archivo_antecedentes_penales',
            'archivo_solicitud_consejo', 'archivo_fotomontaje', 'archivo_plano',
            'archivo_nrc',
        ];

        if (!in_array($tipo, $camposPermitidos) || !$tramite->$tipo) {
            abort(404, 'Archivo no encontrado');
        }

        $path = $tramite->$tipo;

        if (!Storage::disk('public')->exists($path)) {
            abort(404, 'Archivo no encontrado en el servidor');
        }

        $fileName = Tramite::etiquetaArchivo($tipo) . '_' . $tramite->codigo_seguimiento . '.pdf';

        return response()->file(
            Storage::disk('public')->path($path),
            ['Content-Disposition' => 'inline; filename="' . $fileName . '"']
        );
    }

    /**
     * Dashboard con estadísticas y gráficas
     */
    public function dashboard()
    {
        // Estadísticas generales
        $stats = [
            'total' => Tramite::count(),
            'pendientes' => Tramite::where('estado', 'pendiente')->count(),
            'en_proceso' => Tramite::where('estado', 'en_proceso')->count(),
            'observados' => Tramite::where('estado', 'observado')->count(),
            'finalizados' => Tramite::where('estado', 'finalizado')->count(),
            // Agrupamos otros estados como "En Trámite" o similar si se desea, 
            // pero para los cards principales usaremos estos.
            'hoy' => Tramite::whereDate('created_at', today())->count(),
        ];

        // Datos para gráfica de estados (pie chart)
        $chartEstados = [
            'labels' => ['Pendiente', 'En Proceso', 'Observado', 'Finalizado', 'Rechazado'],
            'data' => [
                $stats['pendientes'], 
                $stats['en_proceso'], 
                $stats['observados'], 
                $stats['finalizados'],
                Tramite::where('estado', 'rechazado')->count()
            ],
            'colors' => ['#f59e0b', '#3b82f6', '#f97316', '#10b981', '#ef4444']
        ];

        // Trámites por mes (últimos 6 meses)
        $porMes = Tramite::selectRaw('MONTH(created_at) as mes, YEAR(created_at) as anio, COUNT(*) as total')
            ->whereRaw('created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)')
            ->groupByRaw('YEAR(created_at), MONTH(created_at)')
            ->orderByRaw('YEAR(created_at), MONTH(created_at)')
            ->get();

        // Tipos más solicitados
        $porTipo = Tramite::selectRaw('tipo, COUNT(*) as total')
            ->groupBy('tipo')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        // Últimos 5 trámites recientes
        $recientes = Tramite::orderBy('created_at', 'desc')->take(5)->get();

        // Conteos para notification badges (mismos que en adminIndex)
        $notifDeclaraciones = \App\Models\Declaracion::whereIn('estado', ['pendiente', 'subsanado'])->count();
        $notifTramites = Tramite::whereIn('estado', ['pendiente', 'subsanado', 'emision_recibos'])->count();
        $notifEstadosCuenta = \App\Models\EstadoCuenta::whereIn('estado', ['pendiente', 'subsanado', 'emision_recibos'])->count();

        $tipos = Tramite::TIPOS;

        return view('declaracion.admin-tramites-dashboard', compact(
            'stats', 
            'chartEstados', 
            'porMes',
            'porTipo',
            'recientes',
            'tipos',
            'notifDeclaraciones',
            'notifTramites',
            'notifEstadosCuenta'
        ));
    }

    /**
     * Exportar trámites a CSV
     */
    public function exportCsv(Request $request)
    {
        $filename = "tramites_" . date('Y-m-d_His') . ".csv";
        
        $query = Tramite::query()->orderByDesc('created_at');

        if ($request->filled('tipo')) $query->where('tipo', $request->tipo);
        if ($request->filled('estado')) $query->where('estado', $request->estado);
        if ($request->filled('buscar')) {
            $search = $request->buscar;
            $query->where(function ($q) use ($search) {
                $q->where('nombre_solicitante', 'like', "%{$search}%")
                  ->orWhere('codigo_seguimiento', 'like', "%{$search}%")
                  ->orWhere('nit_dui', 'like', "%{$search}%");
            });
        }

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = [
            'Código', 'Tipo', 'Solicitante', 'Correo', 'Teléfono', 
            'NIT/DUI', 'Distrito', 'Dirección', 'Estado', 'Fecha Creación'
        ];

        $callback = function() use ($query, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $query->chunk(100, function($tramites) use ($file) {
                foreach ($tramites as $t) {
                    fputcsv($file, [
                        $t->codigo_seguimiento,
                        $t->nombre_tipo,
                        $t->nombre_solicitante,
                        $t->correo,
                        $t->telefono ?? 'N/A',
                        $t->nit_dui,
                        $t->distrito,
                        $t->direccion ?? 'N/A',
                        ucfirst(str_replace('_', ' ', $t->estado)),
                        $t->created_at->format('Y-m-d H:i:s')
                    ]);
                }
            });
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
