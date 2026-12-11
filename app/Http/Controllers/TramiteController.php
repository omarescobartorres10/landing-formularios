<?php

namespace App\Http\Controllers;

use App\Models\Tramite;
use App\Models\HistorialTramite;
use App\Mail\TramiteRecibido;
use App\Http\Requests\StoreTramiteRequest;
use App\Jobs\SendMailJob;
use App\Services\NotifBadgesService;
use App\Services\StyledSpreadsheetExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
    public function store(StoreTramiteRequest $request)
    {
        // La validación completa ya fue ejecutada por StoreTramiteRequest.
        // No se necesita re-validar aquí.
        $tipo = $request->tipo;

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

            // Enviar email de confirmación (asíncrono via queue)
            try {
                $copias = array_filter(array_map('trim', explode(',', config('mail.notificaciones_admin'))));
                SendMailJob::dispatch(new TramiteRecibido($tramite), $tramite->correo, $copias);
            } catch (\Exception $e) {
                Log::error("Error despachando job de email de trámite: " . $e->getMessage());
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

        $year = $request->input('anio');
        if (!is_scalar($year) || filter_var($year, FILTER_VALIDATE_INT) === false) {
            $year = now()->year;
        } else {
            $year = (int) $year;
        }

        // Filtro por tipo
        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        // Filtro por estado
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $query->whereYear('created_at', $year);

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

        $tramites = $query->paginate(20)->appends(array_merge($request->query(), ['anio' => $year]));
        $tipos = Tramite::TIPOS;

        return view('declaracion.admin-tramites', compact('tramites', 'tipos', 'year'))
            ->with(NotifBadgesService::get());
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

        // Guardar archivo adjunto si existe
        $archivoPath = null;
        if ($request->hasFile('archivo_adjunto')) {
            $archivo = $request->file('archivo_adjunto');
            $nombreArchivo = 'adjunto_tramite_' . $id . '_' . time() . '.pdf';
            $archivoPath = $archivo->storeAs('adjuntos', $nombreArchivo, 'public');
        }

        // Registrar en historial
        HistorialTramite::create([
            'tramite_id'     => $tramite->id,
            'user_id'        => Auth::id(),
            'estado_anterior' => $estadoAnterior,
            'estado_nuevo'   => $request->estado,
            'observaciones'  => $request->observaciones,
            'archivo_adjunto' => $archivoPath,
        ]);

            // Enviar email de notificación (asíncrono vía queue)
            try {
                $copias = array_filter(array_map('trim', explode(',', config('mail.notificaciones_admin'))));
                SendMailJob::dispatch(
                    new \App\Mail\TramiteEstadoActualizado($tramite, $archivoAdjunto),
                    $tramite->correo,
                    $copias,
                );
            } catch (\Exception $e) {
                \Log::error("Error despachando job de actualización de trámite: " . $e->getMessage());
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

            $copias = array_filter(array_map('trim', explode(',', config('mail.jefes'))));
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

            // Send email (async via queue)
            try {
                $copias = array_filter(array_map('trim', explode(',', config('mail.notificaciones_admin'))));
                SendMailJob::dispatch(
                    new \App\Mail\TramiteEstadoActualizado($tramite, file_exists($comprobantePath) ? $comprobantePath : null),
                    $tramite->correo,
                    $copias,
                );
            } catch (\Exception $e) {
                \Log::error("Error despachando job de reenvío de recibo: " . $e->getMessage());
            }

            return response()->json(['message' => 'Recibo reenviado exitosamente a ' . $tramite->correo]);
        } catch (\Exception $e) {
            \Log::error("Error reenviando recibo: " . $e->getMessage());
            return response()->json(['message' => 'Error al reenviar: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Servir archivo adjunto del admin (para usuario externo en seguimiento y admin panel)
     */
    public function verAdjuntoAdminTramite(Request $request, $id)
    {
        $historial = HistorialTramite::findOrFail($id);

        if (!$historial->archivo_adjunto) {
            abort(404, 'No hay archivo adjunto en este registro.');
        }

        $path = $historial->archivo_adjunto;

        if (!Storage::disk('public')->exists($path)) {
            abort(404, 'El archivo no existe en el servidor.');
        }

        $fullPath = Storage::disk('public')->path($path);
        $extension = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        $mime = $extension === 'pdf' ? 'application/pdf' : 'application/octet-stream';

        return response()->file($fullPath, [
            'Content-Type'        => $mime,
            'Content-Disposition' => 'inline; filename="' . basename($fullPath) . '"',
        ]);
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
     * Exportar trámites a Excel
     */
    public function exportExcel(Request $request, StyledSpreadsheetExport $spreadsheet)
    {
        $query = Tramite::query()->orderByDesc('created_at');

        $year = $request->input('anio');
        if (!is_scalar($year) || filter_var($year, FILTER_VALIDATE_INT) === false) {
            $year = now()->year;
        } else {
            $year = (int) $year;
        }

        if ($request->filled('tipo')) $query->where('tipo', $request->tipo);
        if ($request->filled('estado')) $query->where('estado', $request->estado);
        $query->whereYear('created_at', $year);
        if ($request->filled('buscar')) {
            $search = $request->buscar;
            $query->where(function ($q) use ($search) {
                $q->where('nombre_solicitante', 'like', "%{$search}%")
                  ->orWhere('codigo_seguimiento', 'like', "%{$search}%")
                  ->orWhere('nit_dui', 'like', "%{$search}%");
            });
        }

        $columns = [
            'Código', 'Tipo', 'Solicitante', 'Correo', 'Teléfono', 
            'NIT/DUI', 'Distrito', 'Dirección', 'Estado', 'Fecha Creación'
        ];

        $writeRows = function (callable $appendRow) use ($query): void {
            $query->chunk(100, function ($tramites) use ($appendRow) {
                foreach ($tramites as $t) {
                    $appendRow([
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
        };

        return $spreadsheet->download(
            'tramites_' . date('Y-m-d_His') . '.xlsx',
            'Reporte de trámites municipales',
            $columns,
            $writeRows
        );
    }
}
