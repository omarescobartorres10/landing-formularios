<?php

namespace App\Http\Controllers;

use App\Models\EstadoCuenta;
use App\Models\Declaracion;
use App\Models\Tramite;
use App\Mail\EstadoCuentaSolicitado;
use App\Http\Requests\StoreEstadoCuentaRequest;
use App\Jobs\SendMailJob;
use App\Services\NotifBadgesService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class EstadoCuentaController extends Controller
{
    /**
     * Mostrar formulario público de solicitud
     */
    public function create()
    {
        return view('declaracion.estados-cuenta');
    }

    /**
     * Procesar y guardar la solicitud
     */
    public function store(StoreEstadoCuentaRequest $request)
    {
        // Validación base
        $rules = [
            'tipo_consulta' => 'required|in:empresa,inmueble',
            'distrito' => 'required|in:San Rafael Obrajuelo,San Juan Nonualco,Zacatecoluca',
            'correo' => 'required|email',
        ];

        // Validación condicional según tipo
        if ($request->tipo_consulta === 'empresa') {
            $rules['nombre_contribuyente'] = 'required|string|max:255';
            $rules['tipo_persona'] = 'required|in:propietario,representante,apoderado';
            $rules['direccion'] = 'required|string|max:500';
            $rules['denominacion_comercial'] = 'required|string|max:255';
            $rules['nit_dui'] = 'required|string|max:20';
            $rules['matricula_inmueble'] = 'nullable|string|max:50';
            
            // Si es apoderado, validar archivos
            if ($request->tipo_persona === 'apoderado') {
                $rules['archivo_dui'] = 'required|file|mimes:pdf,jpg,jpeg,png|max:5120';
            }
        } else {
            $rules['nombre_propietario'] = 'required|string|max:255';
            $rules['dui_nit'] = 'required|string|max:20';
            $rules['direccion_inmueble'] = 'required|string|max:500';
            $rules['matricula_inmueble'] = 'required|string|max:50';
        }

        $validated = $request->validate($rules);

        // Generar código de seguimiento
        $codigo = EstadoCuenta::generarCodigo();

        // Preparar datos
        $data = [
            'tipo_consulta' => $request->tipo_consulta,
            'distrito' => $request->distrito,
            'correo' => $request->correo,
            'codigo_seguimiento' => $codigo,
            'estado' => 'pendiente',
        ];

        // Agregar campos según tipo
        if ($request->tipo_consulta === 'empresa') {
            $data['nombre_contribuyente'] = $request->nombre_contribuyente;
            $data['tipo_persona'] = $request->tipo_persona;
            $data['direccion'] = $request->direccion;
            $data['denominacion_comercial'] = $request->denominacion_comercial;
            $data['nit_dui'] = $request->nit_dui;
            $data['matricula_inmueble'] = $request->matricula_inmueble; // Opcional para empresa
        } else {
            $data['nombre_propietario'] = $request->nombre_propietario;
            $data['dui_nit_inmueble'] = $request->dui_nit;
            $data['direccion_inmueble'] = $request->direccion_inmueble;
            $data['matricula_inmueble'] = $request->matricula_inmueble; // Obligatorio para inmueble
        }

        // Procesar archivos de apoderado
        if ($request->hasFile('archivo_dui')) {
            $data['archivo_dui'] = $request->file('archivo_dui')->store('estados-cuenta/dui', 'public');
        }
        if ($request->hasFile('archivo_poder')) {
            $data['archivo_poder'] = $request->file('archivo_poder')->store('estados-cuenta/poder', 'public');
        }
        if ($request->hasFile('archivo_autorizacion')) {
            $data['archivo_autorizacion'] = $request->file('archivo_autorizacion')->store('estados-cuenta/autorizacion', 'public');
        }

        // Crear registro
        $estadoCuenta = EstadoCuenta::create($data);

        // Enviar email de confirmación (asíncrono vía queue)
        try {
            SendMailJob::dispatch(new EstadoCuentaSolicitado($estadoCuenta), $estadoCuenta->correo);
        } catch (\Exception $e) {
            \Log::error('Error despachando job de email de estado de cuenta: ' . $e->getMessage());
        }

        return redirect()->route('estados-cuenta.create')
            ->with('success', "Su solicitud ha sido recibida. Código de seguimiento: {$codigo}");
    }

    /**
     * Panel admin - listar estados de cuenta (filtrado por rol)
     */
    public function adminIndex(Request $request)
    {
        $user = auth()->user();
        
        $query = EstadoCuenta::query()->with('historial.user')->orderBy('created_at', 'desc');

        // Si es delegado, filtrar por su distrito
        if ($user->isDelegado()) {
            $query->where('distrito', $user->distrito);
        }

        // Filtros adicionales
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }
        if ($request->filled('tipo')) {
            $query->where('tipo_consulta', $request->tipo);
        }
        if ($request->filled('distrito') && $user->isAdmin()) {
            $query->where('distrito', $request->distrito);
        }
        if ($request->filled('buscar')) {
            $search = $request->buscar;
            $query->where(function($q) use ($search) {
                $q->where('codigo_seguimiento', 'like', "%{$search}%")
                  ->orWhere('nombre_contribuyente', 'like', "%{$search}%")
                  ->orWhere('nombre_propietario', 'like', "%{$search}%")
                  ->orWhere('nit_dui', 'like', "%{$search}%")
                  ->orWhere('dui_nit_inmueble', 'like', "%{$search}%")
                  ->orWhere('correo', 'like', "%{$search}%");
            });
        }

        $estadosCuenta = $query->paginate(15);

        return view('declaracion.admin-estados-cuenta', [
            'estadosCuenta' => $estadosCuenta,
            'user'          => $user,
        ])->with(NotifBadgesService::get());
    }

    /**
     * Actualizar estado de la solicitud
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|in:pendiente,en_proceso,aprobado,rechazado,observado,subsanado,emision_recibos,envio_recibos,finalizado',
            'observaciones' => 'nullable|string|max:1000',
            'archivo_adjunto' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $estadoCuenta = EstadoCuenta::findOrFail($id);
        
        // Verificar permisos
        $user = auth()->user();
        if (!$user->canViewDistrito($estadoCuenta->distrito)) {
            abort(403, 'No tiene permisos para modificar este registro.');
        }

        $estadoAnterior = $estadoCuenta->estado;

        $estadoCuenta->update([
            'estado' => $request->estado,
            'observaciones' => $request->observaciones,
        ]);

        // Guardar archivo adjunto si existe
        $archivoPath = null;
        if ($request->hasFile('archivo_adjunto')) {
            $archivo = $request->file('archivo_adjunto');
            $nombreArchivo = 'adjunto_ec_' . $id . '_' . time() . '.pdf';
            $archivoPath = $archivo->storeAs('adjuntos', $nombreArchivo, 'public');
        }

        // Registrar en historial
        \App\Models\HistorialEstadoCuenta::create([
            'estado_cuenta_id' => $estadoCuenta->id,
            'user_id' => auth()->id(),
            'estado_anterior' => $estadoAnterior,
            'estado_nuevo' => $request->estado,
            'observaciones' => $request->observaciones,
            'archivo_adjunto' => $archivoPath,
        ]);

        // Enviar email de notificación
        try {
            $archivoAdjunto = $archivoPath ? Storage::disk('public')->path($archivoPath) : null;

            $copias = array_filter(array_map('trim', explode(',', config('mail.jefes'))));
            $copias = array_map('trim', $copias);

                $copias = array_filter(array_map('trim', explode(',', config('mail.notificaciones_admin'))));

            SendMailJob::dispatch(
                new \App\Mail\EstadoCuentaEstadoActualizado($estadoCuenta, $archivoAdjunto),
                $estadoCuenta->correo,
                $copias,
            );

            \Log::info('Job de email despachado para: ' . $estadoCuenta->correo);
        } catch (\Exception $e) {
            \Log::error("Error enviando email de actualización de estado de cuenta: " . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString(),
            ]);
        }

        return back()->with('success', 'Estado actualizado correctamente.');
    }

    /**
     * Servir archivo adjunto del admin para usuario externo
     */
    public function verAdjuntoAdminEC(Request $request, $id)
    {
        $historial = \App\Models\HistorialEstadoCuenta::findOrFail($id);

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
        $estadoCuenta = EstadoCuenta::findOrFail($id);
        
        // Verificar permisos
        $user = auth()->user();
        if (!$user->canViewDistrito($estadoCuenta->distrito)) {
            abort(403, 'No tiene permisos para ver este archivo.');
        }

        $campo = "archivo_{$tipo}";
        $path = $estadoCuenta->$campo;

        if (!$path || !Storage::disk('public')->exists($path)) {
            abort(404, 'Archivo no encontrado.');
        }

        return response()->file(Storage::disk('public')->path($path));
    }

    /**
     * Exportar estados de cuenta a CSV
     */
    public function exportCsv(Request $request)
    {
        $user = auth()->user();
        
        $query = EstadoCuenta::query()->orderBy('created_at', 'desc');

        // Si es delegado, filtrar por su distrito
        if ($user->isDelegado()) {
            $query->where('distrito', $user->distrito);
        }

        // Aplicar mismos filtros que en adminIndex
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }
        if ($request->filled('tipo')) {
            $query->where('tipo_consulta', $request->tipo);
        }
        if ($request->filled('distrito') && $user->isAdmin()) {
            $query->where('distrito', $request->distrito);
        }
        if ($request->filled('buscar')) {
            $search = $request->buscar;
            $query->where(function($q) use ($search) {
                $q->where('codigo_seguimiento', 'like', "%{$search}%")
                  ->orWhere('nombre_contribuyente', 'like', "%{$search}%")
                  ->orWhere('nombre_propietario', 'like', "%{$search}%")
                  ->orWhere('nit_dui', 'like', "%{$search}%")
                  ->orWhere('dui_nit_inmueble', 'like', "%{$search}%")
                  ->orWhere('correo', 'like', "%{$search}%");
            });
        }

        $estados = $query->get();

        $filename = 'estados_cuenta_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($estados) {
            $file = fopen('php://output', 'w');
            
            // BOM para UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Encabezados
            fputcsv($file, [
                'ID',
                'Código',
                'Tipo',
                'Nombre',
                'Razón Social/Dirección',
                'NIT/DUI',
                'Distrito',
                'Correo',
                'Estado',
                'Fecha'
            ]);

            foreach ($estados as $ec) {
                $nombre = $ec->tipo_consulta === 'empresa' ? $ec->nombre_contribuyente : $ec->nombre_propietario;
                $razonSocial = $ec->tipo_consulta === 'empresa' ? $ec->denominacion_comercial : $ec->direccion_inmueble;
                $nitDui = $ec->tipo_consulta === 'empresa' ? $ec->nit_dui : $ec->dui_nit_inmueble;

                fputcsv($file, [
                    $ec->id,
                    $ec->codigo_seguimiento,
                    ucfirst($ec->tipo_consulta),
                    $nombre,
                    $razonSocial,
                    $nitDui,
                    $ec->distrito,
                    $ec->correo,
                    ucfirst(str_replace('_', ' ', $ec->estado)),
                    $ec->created_at->format('d/m/Y H:i')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
