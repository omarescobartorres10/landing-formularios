<?php

namespace App\Http\Controllers;

use App\Models\Declaracion;
use App\Models\Tramite;
use App\Models\EstadoCuenta;
use App\Models\HistorialDeclaracion;
use App\Mail\EstadoActualizado;
use App\Mail\EnvioArchivosMailable;
use App\Mail\DeclaracionFinalizadaMailable;
use App\Jobs\SendMailJob;
use App\Services\NotifBadgesService;
use App\Services\StyledSpreadsheetExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Dashboard con estadísticas y gráficas
     */
    public function dashboard()
    {
        // Estadísticas generales (cacheadas 5 minutos para reducir carga en BD)
        $stats = Cache::remember('admin.dashboard.stats', 300, fn () => [
            'total'          => Declaracion::count(),
            'pendientes'     => Declaracion::where('estado', 'pendiente')->count(),
            'aprobadas'      => Declaracion::where('estado', 'aprobado')->count(),
            'observadas'     => Declaracion::where('estado', 'observado')->count(),
            'denegadas'      => Declaracion::where('estado', 'rechazado')->count(),
            'monto_total'    => Declaracion::sum('monto_activo'),
            'monto_promedio' => Declaracion::avg('monto_activo') ?? 0,
            'monto_aprobado' => Declaracion::where('estado', 'aprobado')->sum('monto_activo'),
        ]);

        // Datos para gráfica de estados (pie chart)
        $chartEstados = [
            'labels' => ['Pendientes', 'Aprobadas', 'Observadas', 'Rechazadas'],
            'data' => [$stats['pendientes'], $stats['aprobadas'], $stats['observadas'], $stats['denegadas']],
            'colors' => ['#f59e0b', '#10b981', '#3b82f6', '#ef4444']
        ];

        // Datos por municipio
        $porMunicipio = Declaracion::selectRaw('municipio_residencia_fiscal, COUNT(*) as total, SUM(monto_activo) as monto')
            ->whereNotNull('municipio_residencia_fiscal')
            ->groupBy('municipio_residencia_fiscal')
            ->get();

        // Declaraciones por mes (últimos 6 meses)
        $porMes = Declaracion::selectRaw('MONTH(created_at) as mes, YEAR(created_at) as anio, COUNT(*) as total')
            ->whereRaw('created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)')
            ->groupByRaw('YEAR(created_at), MONTH(created_at)')
            ->orderByRaw('YEAR(created_at), MONTH(created_at)')
            ->get();

        // Últimas 5 declaraciones recientes
        $recientes = Declaracion::orderBy('created_at', 'desc')->take(5)->get();

        // Conteos para notification badges
        $notifDeclaraciones = Declaracion::whereIn('estado', ['pendiente', 'subsanado', 'emision_recibos'])->count();
        $notifTramites = Tramite::whereIn('estado', ['pendiente', 'subsanado', 'emision_recibos'])->count();
        $notifEstadosCuenta = EstadoCuenta::whereIn('estado', ['pendiente', 'subsanado', 'emision_recibos'])->count();

        // --- TRÁMITES DATA ---

        // Estadísticas Trámites
        $tramitesStats = [
            'total'      => Tramite::count(),
            'pendientes' => Tramite::where('estado', 'pendiente')->count(),
            'en_proceso' => Tramite::where('estado', 'en_proceso')->count(),
            'observados' => Tramite::where('estado', 'observado')->count(),
            'finalizados'=> Tramite::where('estado', 'finalizado')->count(),
            'hoy'        => Tramite::whereDate('created_at', today())->count(),
        ];

        // Datos para gráfica de estados Trámites
        $tramitesChartEstados = [
            'labels' => ['Pendiente', 'En Proceso', 'Observado', 'Finalizado', 'Rechazado'],
            'data'   => [
                $tramitesStats['pendientes'],
                $tramitesStats['en_proceso'],
                $tramitesStats['observados'],
                $tramitesStats['finalizados'],
                Tramite::where('estado', 'rechazado')->count()
            ],
            'colors' => ['#f59e0b', '#3b82f6', '#f97316', '#10b981', '#ef4444']
        ];

        // Trámites por mes (últimos 6 meses)
        $tramitesPorMes = Tramite::selectRaw('MONTH(created_at) as mes, YEAR(created_at) as anio, COUNT(*) as total')
            ->whereRaw('created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)')
            ->groupByRaw('YEAR(created_at), MONTH(created_at)')
            ->orderByRaw('YEAR(created_at), MONTH(created_at)')
            ->get();

        // Tipos de trámite más solicitados
        $tramitesPorTipo = Tramite::selectRaw('tipo, COUNT(*) as total')
            ->groupBy('tipo')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        // Últimos 5 trámites recientes
        $tramitesRecientes = Tramite::orderBy('created_at', 'desc')->take(5)->get();
        $tramitesTipos = Tramite::TIPOS;

        return view('declaracion.admin-dashboard', compact(
            'stats',
            'chartEstados',
            'porMunicipio',
            'porMes',
            'recientes',
            'tramitesStats',
            'tramitesChartEstados',
            'tramitesPorMes',
            'tramitesPorTipo',
            'tramitesRecientes',
            'tramitesTipos'
        ))->with(NotifBadgesService::get());
    }

    public function index(Request $request)
    {
        $query = Declaracion::with(['historial.user', 'respuestas', 'correcciones'])
            ->orderBy('created_at', 'desc');

        $year = $request->input('anio');
        if (!is_scalar($year) || filter_var($year, FILTER_VALIDATE_INT) === false) {
            $year = now()->year;
        } else {
            $year = (int) $year;
        }
    
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }
    
        $query->where('anio', $year);
    
        // Filtro por municipio (lo mismo que muestras en tabla)
        if ($request->filled('distrito')) {
            $query->where('municipio_residencia_fiscal', $request->distrito);
        }
    
        if ($request->filled('fecha_rango')) {
            $rango = $request->fecha_rango;
    
            if ($rango === '24h') {
                $query->where('created_at', '>=', now()->subDay());
            } elseif ($rango === '7d') {
                $query->where('created_at', '>=', now()->subDays(7));
            } elseif ($rango === '30d') {
                $query->where('created_at', '>=', now()->subDays(30));
            }
        }
    
        if ($request->filled('search')) {
            $search = $request->search;
    
            $query->where(function ($q) use ($search) {
                $q->where('nombre_contribuyente', 'like', "%{$search}%")
                    ->orWhere('razon_social', 'like', "%{$search}%")
                    ->orWhere('nit_dui', 'like', "%{$search}%")
                    ->orWhere('nrc', 'like', "%{$search}%")
                    ->orWhere('codigo_seguimiento', 'like', "%{$search}%");
            });
        }
    
        $declaraciones = $query->paginate(15)->withQueryString()->appends(['anio' => $year]);
    
        $aniosDisponibles = Declaracion::selectRaw('DISTINCT anio')
            ->orderBy('anio', 'desc')
            ->pluck('anio');
    
        $distritosDisponibles = Declaracion::whereNotNull('municipio_residencia_fiscal')
            ->where('municipio_residencia_fiscal', '!=', '')
            ->select('municipio_residencia_fiscal')
            ->distinct()
            ->orderBy('municipio_residencia_fiscal')
            ->pluck('municipio_residencia_fiscal');
    
        return view('declaracion.admin-list', compact(
            'declaraciones',
            'aniosDisponibles',
            'distritosDisponibles',
            'year'
        ))->with(NotifBadgesService::get());
    }

    /**
     * Módulo de Reportería — listado de declaraciones con acceso a PDF
     * Obs #6
     */
    public function reportes(Request $request)
    {
        $query = Declaracion::query();

        $year = $request->input('anio');
        if (!is_scalar($year) || filter_var($year, FILTER_VALIDATE_INT) === false) {
            $year = now()->year;
        } else {
            $year = (int) $year;
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nombre_contribuyente', 'like', "%{$s}%")
                  ->orWhere('razon_social', 'like', "%{$s}%")
                  ->orWhere('nit_dui', 'like', "%{$s}%")
                  ->orWhere('codigo_seguimiento', 'like', "%{$s}%");
            });
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $query->where('anio', $year);

        $declaraciones = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString()->appends(['anio' => $year]);

        $stats = [
            'total'       => Declaracion::count(),
            'finalizadas' => Declaracion::where('estado', 'finalizado')->count(),
            'aprobadas'   => Declaracion::where('estado', 'aprobado')->count(),
            'monto_total' => Declaracion::sum('monto_activo'),
        ];

        return view('declaracion.admin-reportes', compact('declaraciones', 'stats', 'year'))
            ->with(NotifBadgesService::get());
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'estado'          => 'required|in:pendiente,en_revision,fiscalizacion,en_proceso,aprobado,rechazado,observado,subsanado,emision_recibos,envio_recibos,finalizado',
            'observaciones'   => 'nullable|string|max:1000',
            'archivo_adjunto' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $declaracion = Declaracion::findOrFail($id);

        // Verificar permisos via Policy
        $this->authorize('updateStatus', $declaracion);

        $declaracion->estado = $request->estado;
        $declaracion->observaciones = $request->observaciones;

        // Procesar archivo adjunto si existe
        $archivoPath = null;
        if ($request->hasFile('archivo_adjunto')) {
            $archivo = $request->file('archivo_adjunto');
            $nombreArchivo = 'adjunto_' . $id . '_' . time() . '.pdf';
            $archivoPath = $archivo->storeAs('adjuntos', $nombreArchivo, 'public');
        }

        // Guardar estado anterior para historial
        $estadoAnterior = $declaracion->getOriginal('estado');

        $declaracion->save();

        // Registrar en historial
        HistorialDeclaracion::create([
            'declaracion_id' => $declaracion->id,
            'user_id' => Auth::id(),
            'accion' => 'estado_cambiado',
            'estado_anterior' => $estadoAnterior,
            'estado_nuevo' => $declaracion->estado,
            'descripcion' => $request->observaciones,
            'archivo_adjunto' => $archivoPath,
        ]);

        // Enviar notificación por correo (asíncrono vía queue)
        try {
            $copias      = array_filter(array_map('trim', explode(',', config('mail.notificaciones_admin'))));
            $rutaArchivo = $archivoPath ? storage_path('app/public/' . $archivoPath) : null;

            $mailable = match (true) {
                in_array($declaracion->estado, ['envio_recibos', 'emision_recibos'])
                    => new EnvioArchivosMailable($declaracion, $rutaArchivo),
                $declaracion->estado === 'finalizado'
                    => new DeclaracionFinalizadaMailable($declaracion, $rutaArchivo),
                default
                    => new EstadoActualizado($declaracion, $rutaArchivo),
            };

            SendMailJob::dispatch($mailable, $declaracion->correo, $copias);
        } catch (\Exception $e) {
            \Log::error("Error despachando job de email para declaración: " . $e->getMessage());
        }

        // Mensaje diferente para el admin según el estado
        $mensaje = 'Estado actualizado correctamente. Se ha enviado una notificación al contribuyente.';
        if ($declaracion->estado === 'observado') {
            $mensaje .= ' El contribuyente podrá editar y corregir su declaración.';
        } elseif ($declaracion->estado === 'rechazado') {
            $mensaje .= ' La declaración ha sido rechazada. El proceso ha finalizado y el contribuyente deberá iniciar una nueva declaración desde cero.';
        }

        return back()->with('success', $mensaje);
    }

    /**
     * Ver correcciones realizadas por el contribuyente
     */
    public function verCorrecciones($id)
    {
        $declaracion = Declaracion::with('correcciones')->findOrFail($id);
        return response()->json([
            'correcciones' => $declaracion->correcciones
        ]);
    }

    public function download(Request $request, $id)
    {
        $declaracion = Declaracion::findOrFail($id);

        $this->authorize('download', $declaracion);
    
        $type = $request->query('type', 'declaracion');
        $column = 'archivo_pdf';
        $label = 'declaracion';
    
        switch ($type) {
            case 'dui':
                $column = 'archivo_dui_apoderado';
                $label = 'DUI';
                break;
            case 'poder':
                $column = 'archivo_poder';
                $label = 'Poder';
                break;
            case 'autorizacion':
                $column = 'archivo_autorizacion';
                $label = 'Autorizacion';
                break;
            default:
                $column = 'archivo_pdf';
                $label = 'declaracion';
                break;
        }
    
        $path = $declaracion->$column;
    
        if (!$path || !Storage::exists($path)) {
            return back()->with('error', 'El archivo no existe.');
        }
    
        $safeName = preg_replace('/[^a-zA-Z0-9\s]/', '', $declaracion->nombre_contribuyente);
        $extension = pathinfo($path, PATHINFO_EXTENSION);
        $filename = "{$label} ({$safeName}) - {$declaracion->anio}.{$extension}";
    
        return Storage::response($path, $filename, [
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
            'Content-Type' => 'application/pdf',
        ]);
    }

    /**
     * Servir archivo adjunto del administrador (guardados en disco 'public')
     */
    public function verAdjunto(Request $request, $id)
    {
        $path = $request->query('path');

        if (!$path || !Storage::disk('public')->exists($path)) {
            abort(404, 'El archivo no existe.');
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
     * Ver respuestas del contribuyente
     */
    public function verRespuesta($id)
    {
        $declaracion = Declaracion::with('respuestas')->findOrFail($id);
        return response()->json([
            'declaracion' => $declaracion,
            'respuestas' => $declaracion->respuestas
        ]);
    }

    /**
     * Exportar declaraciones a Excel o CSV
     */
    public function exportExcel(Request $request, StyledSpreadsheetExport $spreadsheet)
    {
        $request->validate([
            'formato' => 'sometimes|in:excel,csv',
        ]);

        $format = $request->query('formato', 'excel');
        $query = Declaracion::orderBy('created_at', 'desc');

        $year = $request->input('anio');
        if (!is_scalar($year) || filter_var($year, FILTER_VALIDATE_INT) === false) {
            $year = now()->year;
        } else {
            $year = (int) $year;
        }

        $search = $request->query('search');
        if (is_string($search) && $search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nombre_contribuyente', 'like', "%{$search}%")
                    ->orWhere('razon_social', 'like', "%{$search}%")
                    ->orWhere('nit_dui', 'like', "%{$search}%")
                    ->orWhere('nrc', 'like', "%{$search}%")
                    ->orWhere('codigo_seguimiento', 'like', "%{$search}%");
            });
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }
        $query->where('anio', $year);

        $municipio = $request->query('distrito', $request->query('municipio'));
        if (is_string($municipio) && $municipio !== '') {
            $query->where('municipio_residencia_fiscal', $municipio);
        }

        $dateRange = $request->query('fecha_rango');
        if (in_array($dateRange, ['24h', '7d', '30d'], true)) {
            $days = match ($dateRange) {
                '24h' => 1,
                '7d' => 7,
                '30d' => 30,
            };
            $query->where('created_at', '>=', now()->subDays($days));
        }

        $writeRows = function (callable $appendRow) use ($query): void {
            $query->chunk(200, function ($declaraciones) use ($appendRow) {
                foreach ($declaraciones as $d) {
                    $appendRow([
                        $d->id, $d->codigo_seguimiento, $d->nombre_contribuyente,
                        $d->razon_social, $d->nombre_comercial, $d->actividad_economica,
                        $d->nit_dui, $d->nrc,
                        $d->municipio_residencia_fiscal, $d->anio, $d->monto_activo,
                        $d->estado, $d->created_at->format('d/m/Y H:i'),
                    ]);
                }
            });
        };

        $headings = [
            'ID', 'Código', 'Contribuyente', 'Razón Social', 'Nombre Comercial', 'Actividad Económica', 'NIT/DUI', 'NRC',
            'Municipio', 'Año', 'Monto', 'Estado', 'Fecha',
        ];

        if ($format === 'csv') {
            return response()->streamDownload(function () use ($headings, $writeRows): void {
                $output = fopen('php://output', 'wb');
                fwrite($output, "\xEF\xBB\xBF");
                fputcsv($output, $headings, ',', '"', '');

                $writeRows(static function (array $row) use ($output): void {
                    $safeRow = array_map(static function ($value): string {
                        $value = (string) $value;

                        return preg_match('/^[\t\r ]*[=+\-@]/', $value) === 1
                            ? "'" . $value
                            : $value;
                    }, $row);

                    fputcsv($output, $safeRow, ',', '"', '');
                });

                fclose($output);
            }, 'declaraciones_' . date('Y-m-d_H-i-s') . '.csv', [
                'Content-Type' => 'text/csv; charset=UTF-8',
            ]);
        }

        return $spreadsheet->download(
            'declaraciones_' . date('Y-m-d_H-i-s') . '.xlsx',
            'Reporte de declaraciones municipales',
            $headings,
            $writeRows,
            [11]
        );
    }
}
