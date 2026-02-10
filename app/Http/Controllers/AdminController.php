<?php

namespace App\Http\Controllers;

use App\Models\Declaracion;
use App\Models\HistorialDeclaracion;
use App\Mail\EstadoActualizado;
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
            'pendientes' => Declaracion::where('estado', 'Pendiente')->count(),
            'aprobadas' => Declaracion::where('estado', 'Aprobado')->count(),
            'observadas' => Declaracion::where('estado', 'Observado')->count(),
            'denegadas' => Declaracion::where('estado', 'Denegado')->count(),
            'monto_total' => Declaracion::sum('monto_activo'),
            'monto_promedio' => Declaracion::avg('monto_activo') ?? 0,
            'monto_aprobado' => Declaracion::where('estado', 'Aprobado')->sum('monto_activo'),
        ];

        // Datos para gráfica de estados (pie chart)
        $chartEstados = [
            'labels' => ['Pendientes', 'Aprobadas', 'Observadas', 'Denegadas'],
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

        return view('declaracion.admin-dashboard', compact(
            'stats', 
            'chartEstados', 
            'porMunicipio', 
            'porMes',
            'recientes'
        ));
    }

    /**
     * Listado de declaraciones con filtros
     */
    public function index(Request $request)
    {
        $query = Declaracion::orderBy('created_at', 'desc');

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

        // Cargar respuestas para indicador visual
        $query->with('respuestas');

        // Paginación de 15 declaraciones por página
        $declaraciones = $query->paginate(15)->withQueryString();

        // Años disponibles para filtro
        $aniosDisponibles = Declaracion::selectRaw('DISTINCT anio')
            ->orderBy('anio', 'desc')
            ->pluck('anio');

        return view('declaracion.admin-list', compact(
            'declaraciones', 
            'aniosDisponibles'
        ));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|in:Pendiente,Aprobado,Observado,Denegado,En Revisión,Subsanado',
            'observaciones' => 'nullable|string|max:1000',
            'archivo_adjunto' => 'nullable|file|mimes:pdf|max:5120', // 5MB max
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

        // Enviar notificación por correo con archivo adjunto opcional
        $copias = explode(',', env('MAIL_JEFES', env('MAIL_USERNAME')));
        $copias = array_map('trim', $copias);

        // SIEMPRE se envía correo, en todos los estados
        $mail = Mail::to($declaracion->correo);
        
        if ($archivoPath) {
            $mail->bcc($copias)->send(new EstadoActualizado($declaracion, storage_path('app/public/' . $archivoPath)));
        } else {
            $mail->bcc($copias)->send(new EstadoActualizado($declaracion));
        }

        // Mensaje diferente para el admin según el estado
        $mensaje = 'Estado actualizado correctamente. Se ha enviado una notificación al contribuyente.';
        if ($declaracion->estado === 'Observado') {
            $mensaje .= ' El contribuyente podrá editar y corregir su declaración.';
        } elseif ($declaracion->estado === 'Denegado') {
            $mensaje .= ' La declaración ha sido denegada. El proceso ha finalizado y el contribuyente deberá iniciar una nueva declaración desde cero.';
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
