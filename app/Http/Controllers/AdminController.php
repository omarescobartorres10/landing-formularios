<?php

namespace App\Http\Controllers;

use App\Models\Declaracion;
use App\Models\Tramite;
use App\Models\EstadoCuenta;
use App\Models\HistorialDeclaracion;
use App\Mail\EstadoActualizado;
use App\Mail\EnvioArchivosMailable;
use App\Mail\DeclaracionFinalizadaMailable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Dashboard con estadísticas y gráficas
     */
    public function dashboard()
    {
        // Estadísticas generales
        $stats = [
            'total' => Declaracion::count(),
            'pendientes' => Declaracion::where('estado', 'pendiente')->count(),
            'aprobadas' => Declaracion::where('estado', 'aprobado')->count(),
            'observadas' => Declaracion::where('estado', 'observado')->count(),
            'denegadas' => Declaracion::where('estado', 'rechazado')->count(),
            'monto_total' => Declaracion::sum('monto_activo'),
            'monto_promedio' => Declaracion::avg('monto_activo') ?? 0,
            'monto_aprobado' => Declaracion::where('estado', 'aprobado')->sum('monto_activo'),
        ];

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
            'notifDeclaraciones',
            'notifTramites',
            'notifEstadosCuenta',
            'tramitesStats',
            'tramitesChartEstados',
            'tramitesPorMes',
            'tramitesPorTipo',
            'tramitesRecientes',
            'tramitesTipos'
        ));
    }

    /**
     * Listado de declaraciones con filtros
     */
    public function index(Request $request)
    {
        $query = Declaracion::with('historial.user')->orderBy('created_at', 'desc');

        // Filtro por estado
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        // Filtro por año
        if ($request->filled('anio')) {
            $query->where('anio', $request->anio);
        }

        // Filtro por municipio
        if ($request->filled('municipio')) {
            $query->where('municipio_residencia_fiscal', $request->municipio);
        }

        // Filtro por rango de fechas
        if ($request->filled('fecha_rango')) {
            $rango = $request->fecha_rango;
            if ($rango == '24h') {
                $query->where('created_at', '>=', now()->subDay());
            } elseif ($rango == '7d') {
                $query->where('created_at', '>=', now()->subDays(7));
            } elseif ($rango == '30d') {
                $query->where('created_at', '>=', now()->subDays(30));
            }
        }

        // Búsqueda por texto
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

        // Cargar respuestas y correcciones
        $query->with(['respuestas', 'correcciones']);

        // Paginación de 15 declaraciones por página
        $declaraciones = $query->paginate(15)->withQueryString();

        // Años disponibles para filtro
        $aniosDisponibles = Declaracion::selectRaw('DISTINCT anio')
            ->orderBy('anio', 'desc')
            ->pluck('anio');

        return view('declaracion.admin-list', compact(
            'declaraciones', 
            'aniosDisponibles'
        ))->with([
            'notifDeclaraciones'  => Declaracion::whereIn('estado', ['pendiente', 'subsanado', 'emision_recibos'])->count(),
            'notifTramites'       => Tramite::whereIn('estado', ['pendiente', 'subsanado', 'emision_recibos'])->count(),
            'notifEstadosCuenta'  => EstadoCuenta::whereIn('estado', ['pendiente', 'subsanado', 'emision_recibos'])->count(),
        ]);
    }

    /**
     * Módulo de Reportería — listado de declaraciones con acceso a PDF
     * Obs #6
     */
    public function reportes(Request $request)
    {
        $query = Declaracion::query();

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

        if ($request->filled('anio')) {
            $query->where('anio', $request->anio);
        }

        $declaraciones = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        $stats = [
            'total'       => Declaracion::count(),
            'finalizadas' => Declaracion::where('estado', 'finalizado')->count(),
            'aprobadas'   => Declaracion::where('estado', 'aprobado')->count(),
            'monto_total' => Declaracion::sum('monto_activo'),
        ];

        return view('declaracion.admin-reportes', compact('declaraciones', 'stats'))->with([
            'notifDeclaraciones'  => Declaracion::whereIn('estado', ['pendiente', 'subsanado', 'emision_recibos'])->count(),
            'notifTramites'       => Tramite::whereIn('estado', ['pendiente', 'subsanado', 'emision_recibos'])->count(),
            'notifEstadosCuenta'  => EstadoCuenta::whereIn('estado', ['pendiente', 'subsanado', 'emision_recibos'])->count(),
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|in:pendiente,en_proceso,aprobado,rechazado,observado,subsanado,emision_recibos,envio_recibos,finalizado',
            'observaciones' => 'nullable|string|max:1000',
            'archivo_adjunto' => 'nullable|file|mimes:pdf|max:10240', // 10MB max
        ]);

        $declaracion = Declaracion::findOrFail($id);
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
        ]);

        // Enviar notificación por correo
        try {
            $copias = explode(',', env('MAIL_JEFES', env('MAIL_USERNAME')));
            $copias = array_map('trim', $copias);
            
            $mail = Mail::to($declaracion->correo);
            $rutaArchivo = $archivoPath ? storage_path('app/public/' . $archivoPath) : null;

            if ($declaracion->estado === 'envio_recibos' || $declaracion->estado === 'emision_recibos') {
                // Correo de envío de archivos (Factura/Recibo)
                $mail->bcc($copias)->send(new \App\Mail\EnvioArchivosMailable($declaracion, $rutaArchivo));
            } elseif ($declaracion->estado === 'finalizado') {
                // Correo de finalización
                $mail->bcc($copias)->send(new \App\Mail\DeclaracionFinalizadaMailable($declaracion, $rutaArchivo));
            } else {
                // Correo genérico de actualización
                $mail->bcc($copias)->send(new EstadoActualizado($declaracion, $rutaArchivo));
            }
        } catch (\Exception $e) {
            \Log::error("Error enviando email de actualización de declaración: " . $e->getMessage());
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

        // Sanitize filename
        $safeName = preg_replace('/[^a-zA-Z0-9\s]/', '', $declaracion->nombre_contribuyente);
        $extension = pathinfo($path, PATHINFO_EXTENSION);
        $filename = "{$label} ({$safeName}) - {$declaracion->anio}.{$extension}";

        return Storage::response($path, $filename, [
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
            'Content-Type' => 'application/pdf',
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
     * Exportar declaraciones a CSV
     */
    public function exportCsv(Request $request)
    {
        $query = Declaracion::orderBy('created_at', 'desc');

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }
        if ($request->filled('anio')) {
            $query->where('anio', $request->anio);
        }
        if ($request->filled('municipio')) {
            $query->where('municipio_residencia_fiscal', $request->municipio);
        }

        $declaraciones = $query->get();
        $filename = 'declaraciones_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($declaraciones) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, [
                'ID', 'Código', 'Contribuyente', 'Razón Social', 'NIT/DUI', 'NRC',
                'Municipio', 'Año', 'Monto', 'Estado', 'Fecha'
            ]);

            foreach ($declaraciones as $d) {
                fputcsv($file, [
                    $d->id, $d->codigo_seguimiento, $d->nombre_contribuyente,
                    $d->razon_social, $d->nit_dui, $d->nrc,
                    $d->municipio_residencia_fiscal, $d->anio, $d->monto_activo,
                    $d->estado, $d->created_at->format('d/m/Y H:i')
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
