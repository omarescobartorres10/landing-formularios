<?php

namespace App\Http\Controllers;

use App\Models\Declaracion;
use App\Models\CorreccionDeclaracion;
use App\Models\Tramite;
use App\Models\EstadoCuenta;
use App\Models\RespuestaDeclaracion;
use App\Models\RespuestaTramite;
use App\Models\RespuestaEstadoCuenta;
use App\Services\SolicitudResolver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SeguimientoController extends Controller
{
    /**
     * Mostrar formulario de consulta
     */
    public function index()
    {
        return view('seguimiento.consulta');
    }

    public function formularioCorreccion()
    {
        return view('seguimiento.consulta', ['correccion' => true]);
    }

    public function verificarCorreccion(Request $request)
    {
        $request->validate([
            'nit_dui' => 'required|string|max:20',
            'codigo_seguimiento' => 'required|string|max:30',
        ], [
            'nit_dui.required' => 'El DUI es obligatorio.',
            'codigo_seguimiento.required' => 'El código de seguimiento es obligatorio.',
        ]);

        $codigo = strtoupper(trim($request->codigo_seguimiento));
        $nitDui = trim($request->nit_dui);
        $declaracion = Declaracion::where('codigo_seguimiento', $codigo)
            ->where('nit_dui', $nitDui)
            ->first();

        if (!$declaracion) {
            return back()->withErrors([
                'error' => 'No se encontró una declaración con el código de seguimiento y DUI proporcionados.',
            ])->withInput();
        }

        if ($declaracion->estado !== 'observado') {
            return back()->withErrors([
                'error' => 'La corrección solo está disponible cuando la declaración se encuentra observada.',
            ])->withInput();
        }

        if ($declaracion->correcciones()->exists()) {
            return back()->withErrors([
                'error' => 'El proceso de corrección ya fue utilizado y solo se permite una vez.',
            ])->withInput();
        }

        $autorizados = session('seguimiento_autorizado', []);
        if (!in_array($codigo, $autorizados, true)) {
            $autorizados[] = $codigo;
        }
        session(['seguimiento_autorizado' => $autorizados]);

        return redirect()->route('seguimiento.editar', ['codigo' => $codigo]);
    }

    /**
     * Verificar código y mostrar detalles
     * Busca en declaraciones, trámites y estados de cuenta
     */
    public function verificar(Request $request)
    {
        $request->validate([
            'nit_dui'            => 'required|string',
            'codigo_seguimiento' => 'required|string',
        ], [
            'nit_dui.required'            => 'El NIT/DUI es obligatorio.',
            'codigo_seguimiento.required' => 'El código de seguimiento es obligatorio.',
        ]);

        $codigo = strtoupper(trim($request->codigo_seguimiento));
        $nitDui = trim($request->nit_dui);

        // Usar SolicitudResolver para encontrar el registro verificando documento
        $solicitud = SolicitudResolver::findByCodigoYDocumento($codigo, $nitDui);

        if ($solicitud) {
            // Registrar el código como autorizado en la sesión
            $autorizados = session('seguimiento_autorizado', []);
            if (!in_array($codigo, $autorizados)) {
                $autorizados[] = $codigo;
            }
            session(['seguimiento_autorizado' => $autorizados]);

            return redirect()->route('seguimiento.detalle', ['codigo' => $codigo]);
        }

        return back()->withErrors([
            'error' => 'No se encontró ningún trámite, declaración o estado de cuenta con los datos proporcionados. Verifica tu NIT/DUI y código de seguimiento.'
        ])->withInput();
    }

    /**
     * Mostrar detalles según el tipo de solicitud
     */
    public function detalle($codigo)
    {
        // Verificar que el código haya sido autorizado en esta sesión
        // Esto previene acceso directo por URL sin haber ingresado NIT/DUI
        $codigosAutorizados = session('seguimiento_autorizado', []);
        if (!in_array($codigo, $codigosAutorizados)) {
            return redirect()->route('seguimiento.index')
                ->with('info', 'Ingresa tu NIT/DUI y código de seguimiento para consultar el estado de tu trámite.');
        }

        // Determinar tipo por prefijo del código
        if (str_starts_with($codigo, 'DECL-')) {
            $declaracion = Declaracion::with('historial')
                ->where('codigo_seguimiento', $codigo)->firstOrFail();
            $respuestas = RespuestaDeclaracion::where('declaracion_id', $declaracion->id)
                ->orderBy('created_at', 'desc')->get();
            return view('seguimiento.detalle', compact('declaracion', 'respuestas'));
        }

        if (str_starts_with($codigo, 'TR-')) {
            $tramite = Tramite::with('historial')
                ->where('codigo_seguimiento', $codigo)->firstOrFail();
            $respuestas = RespuestaTramite::where('tramite_id', $tramite->id)
                ->orderBy('created_at', 'desc')->get();
            return view('seguimiento.detalle-tramite', compact('tramite', 'respuestas'));
        }

        if (str_starts_with($codigo, 'EC-')) {
            $estadoCuenta = EstadoCuenta::with('historial')
                ->where('codigo_seguimiento', $codigo)->firstOrFail();
            $respuestas = RespuestaEstadoCuenta::where('estado_cuenta_id', $estadoCuenta->id)
                ->orderBy('created_at', 'desc')->get();
            return view('seguimiento.detalle-estado-cuenta', compact('estadoCuenta', 'respuestas'));
        }

        abort(404, 'Código de seguimiento no reconocido.');
    }

    /**
     * Guardar respuesta del contribuyente (Declaraciones)
     */
    public function responder(Request $request, $codigo)
    {
        $request->validate([
            'respuesta_texto' => 'required|string|max:2000',
            'archivo_adjunto' => 'nullable|file|mimes:pdf|max:5120',
        ], [
            'respuesta_texto.required' => 'Debe ingresar una respuesta.',
            'archivo_adjunto.mimes' => 'El archivo debe ser PDF.',
            'archivo_adjunto.max' => 'El archivo no debe superar 5MB.',
        ]);

        // Determine type by prefix
        if (str_starts_with($codigo, 'DECL-')) {
            $declaracion = Declaracion::where('codigo_seguimiento', $codigo)->firstOrFail();
            if ($declaracion->estado !== 'observado') {
                return back()->withErrors(['error' => 'Solo puede responder cuando su declaración está en estado "Observado".']);
            }
            $archivoPath = null;
            if ($request->hasFile('archivo_adjunto')) {
                $archivoPath = $request->file('archivo_adjunto')->storeAs('respuestas', 'respuesta_' . $declaracion->id . '_' . time() . '.pdf', 'public');
            }
            RespuestaDeclaracion::create([
                'declaracion_id' => $declaracion->id,
                'respuesta_texto' => $request->respuesta_texto,
                'archivo_adjunto' => $archivoPath,
            ]);
            $declaracion->estado = 'subsanado';
            $declaracion->save();
        } elseif (str_starts_with($codigo, 'TR-')) {
            $tramite = Tramite::where('codigo_seguimiento', $codigo)->firstOrFail();
            if ($tramite->estado !== 'observado') {
                return back()->withErrors(['error' => 'Solo puede responder cuando su trámite está en estado "Observado".']);
            }
            $archivoPath = null;
            if ($request->hasFile('archivo_adjunto')) {
                $archivoPath = $request->file('archivo_adjunto')->storeAs('respuestas', 'respuesta_tramite_' . $tramite->id . '_' . time() . '.pdf', 'public');
            }
            RespuestaTramite::create([
                'tramite_id' => $tramite->id,
                'respuesta_texto' => $request->respuesta_texto,
                'archivo_adjunto' => $archivoPath,
            ]);
            $tramite->estado = 'subsanado';
            $tramite->save();
        } elseif (str_starts_with($codigo, 'EC-')) {
            $estadoCuenta = EstadoCuenta::where('codigo_seguimiento', $codigo)->firstOrFail();
            if ($estadoCuenta->estado !== 'observado') {
                return back()->withErrors(['error' => 'Solo puede responder cuando su solicitud está en estado "Observado".']);
            }
            $archivoPath = null;
            if ($request->hasFile('archivo_adjunto')) {
                $archivoPath = $request->file('archivo_adjunto')->storeAs('respuestas', 'respuesta_ec_' . $estadoCuenta->id . '_' . time() . '.pdf', 'public');
            }
            RespuestaEstadoCuenta::create([
                'estado_cuenta_id' => $estadoCuenta->id,
                'respuesta_texto' => $request->respuesta_texto,
                'archivo_adjunto' => $archivoPath,
            ]);
            $estadoCuenta->estado = 'subsanado';
            $estadoCuenta->save();
        } else {
            abort(404);
        }

        return back()->with('success', 'Su respuesta ha sido enviada correctamente. El equipo la revisará y se pondrá en contacto con usted.');
    }

    /**
     * Mostrar formulario de edición (solo si está Observado)
     */
    public function editar($codigo)
    {
        if (str_starts_with($codigo, 'DECL-')) {
            if (!in_array($codigo, session('seguimiento_autorizado', []), true)) {
                return redirect()->route('seguimiento.index')
                    ->with('info', 'Ingresa tu DUI y código de seguimiento para continuar.');
            }

            $declaracion = Declaracion::where('codigo_seguimiento', $codigo)->firstOrFail();
            if ($declaracion->estado !== 'observado' || $declaracion->correcciones()->exists()) {
                return redirect()->route('seguimiento.detalle', $codigo)
                    ->withErrors(['error' => 'La declaración debe estar observada y no haber utilizado antes el proceso de corrección.']);
            }
            return view('seguimiento.editar', compact('declaracion'));
        }

        if (str_starts_with($codigo, 'EC-')) {
            $estadoCuenta = EstadoCuenta::where('codigo_seguimiento', $codigo)->firstOrFail();
            if ($estadoCuenta->estado !== 'observado') { // Changed to lowercase for consistency
                return redirect()->route('seguimiento.detalle', $codigo)
                    ->withErrors(['error' => 'Solo puede editar solicitudes que han sido observadas.']);
            }
            return view('seguimiento.editar-estado-cuenta', compact('estadoCuenta'));
        }

        if (str_starts_with($codigo, 'TR-')) {
            $tramite = Tramite::where('codigo_seguimiento', $codigo)->firstOrFail();
            if ($tramite->estado !== 'observado') {
                return redirect()->route('seguimiento.detalle', $codigo)
                    ->withErrors(['error' => 'Solo puede editar trámites que han sido observados.']);
            }
            // Add custom attribute for view logic if needed, accessing accessor
            // $tramite->nombre_tipo is already an accessor
            return view('seguimiento.editar-tramite', compact('tramite'));
        }

        return redirect()->route('seguimiento.detalle', $codigo)
            ->withErrors(['error' => 'Código no válido.']);
    }

    /**
     * Actualizar declaración observada
     */
    public function actualizar(Request $request, $codigo)
    {
        if (str_starts_with($codigo, 'EC-')) {
            return $this->actualizarEstadoCuenta($request, $codigo);
        }

        if (str_starts_with($codigo, 'TR-')) {
            return $this->actualizarTramite($request, $codigo);
        }

        if (!in_array($codigo, session('seguimiento_autorizado', []), true)) {
            return redirect()->route('seguimiento.index')
                ->with('info', 'Ingresa tu DUI y código de seguimiento para continuar.');
        }

        $request->validate([
            'nombre_contribuyente' => 'nullable|string|max:255',
            'direccion_establecimiento' => 'required|string|max:500',
            'razon_social' => 'required|string|min:5|max:200',
            'nombre_comercial' => 'nullable|string|max:150',
            'nit_dui' => 'required|string',
            'nrc' => 'nullable|string|max:50',
            'distrito_fiscal' => 'nullable|string|max:100',
            'municipio_residencia_fiscal' => 'required|string',
            'anio' => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'monto_activo' => 'required|numeric|min:0.01',
            'correo' => 'required|email',
            'archivo_pdf' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        return DB::transaction(function () use ($request, $codigo) {
            $declaracion = Declaracion::where('codigo_seguimiento', $codigo)
                ->lockForUpdate()
                ->firstOrFail();

            if ($declaracion->estado !== 'observado' || $declaracion->correcciones()->exists()) {
                return redirect()->route('seguimiento.detalle', $codigo)
                    ->withErrors(['error' => 'La declaración debe estar observada y no haber utilizado antes el proceso de corrección.']);
            }

            $valoresAnteriores = $declaracion->getOriginal();
            $camposModificados = [
                'nombre_contribuyente' => 'Nombre del Contribuyente',
                'direccion_establecimiento' => 'Dirección del Establecimiento',
                'razon_social' => 'Nombre del contribuyente/razón social de la empresa',
                'nombre_comercial' => 'Nombre Comercial',
                'nit_dui' => 'NIT/DUI',
                'nrc' => 'NRC',
                'distrito_fiscal' => 'Distrito Fiscal',
                'municipio_residencia_fiscal' => 'Municipio',
                'anio' => 'Año',
                'monto_activo' => 'Monto del Activo',
                'correo' => 'Correo Electrónico',
            ];

            foreach ($camposModificados as $campo => $etiqueta) {
                if ($campo === 'nombre_contribuyente' && !$request->filled('nombre_contribuyente')) {
                    if (blank($declaracion->nombre_contribuyente) || $declaracion->nombre_contribuyente === ($valoresAnteriores['razon_social'] ?? null)) {
                        $declaracion->nombre_contribuyente = $request->razon_social;
                    }
                    continue;
                }

                $declaracion->$campo = $request->$campo;
            }

            if ($request->hasFile('archivo_pdf')) {
                if ($declaracion->archivo_pdf && Storage::exists($declaracion->archivo_pdf)) {
                    Storage::delete($declaracion->archivo_pdf);
                }
                $declaracion->archivo_pdf = $request->file('archivo_pdf')->store('declaraciones');
            }

            foreach ($camposModificados as $campo => $etiqueta) {
                $valorAnterior = $valoresAnteriores[$campo] ?? null;
                $valorNuevo = $declaracion->$campo;

                if ($valorAnterior != $valorNuevo) {
                    CorreccionDeclaracion::create([
                        'declaracion_id' => $declaracion->id,
                        'campo' => $etiqueta,
                        'valor_anterior' => $valorAnterior,
                        'valor_nuevo' => $valorNuevo,
                    ]);
                }
            }

            if ($request->hasFile('archivo_pdf')) {
                CorreccionDeclaracion::create([
                    'declaracion_id' => $declaracion->id,
                    'campo' => 'Archivo PDF',
                    'valor_anterior' => 'PDF anterior',
                    'valor_nuevo' => 'PDF actualizado',
                ]);
            }

            $declaracion->estado = 'subsanado';
            $declaracion->save();

            CorreccionDeclaracion::create([
                'declaracion_id' => $declaracion->id,
                'campo' => 'Proceso de corrección',
                'valor_anterior' => 'observado',
                'valor_nuevo' => 'subsanado',
            ]);

            return redirect()->route('seguimiento.detalle', $codigo)
                ->with('success', 'Declaración actualizada correctamente. Su trámite será revisado nuevamente por el equipo administrativo.');
        });
    }

    /**
     * Lógica específica para actualizar Trámite
     */
    private function actualizarTramite(Request $request, $codigo)
    {
        $tramite = Tramite::where('codigo_seguimiento', $codigo)->firstOrFail();

        if ($tramite->estado !== 'observado') {
            return redirect()->route('seguimiento.detalle', $codigo)
                ->withErrors(['error' => 'Solo puede editar trámites que han sido observados.']);
        }

        // Validación base
        $rules = [
            'nombre_solicitante' => 'required|string|max:255',
            'correo' => 'required|email|max:255',
            'distrito' => 'required|string',
        ];

        // Reglas condicionales según tipo (similares a store pero archivos nullable)
        switch ($tramite->tipo) {
            case 'acta_catastral':
            case 'constancia_no_jurisdiccion':
                $rules['nit_dui'] = 'required|string|max:20';
                $rules['direccion'] = 'required|string|max:500';
                $rules['matricula_inmueble'] = 'required|string|max:100';
                break;
            
            case 'licencia_funcionamiento':
                $rules['direccion'] = 'required|string|max:500';
                $rules['nit_dui'] = 'required|string|max:20';
                $rules['razon_social'] = 'required|string|max:200';
                $rules['actividad_economica'] = 'required|string|max:255';
                break;

            case 'licencia_bebidas':
            case 'licencia_tragamonedas':
                $rules['direccion'] = 'required|string|max:500';
                $rules['nit_dui'] = 'required|string|max:20';
                $rules['razon_social'] = 'required|string|max:200';
                break;

            case 'permiso_vallas':
                $rules['alto'] = 'required|numeric|min:0.01';
                $rules['ancho'] = 'required|numeric|min:0.01';
                $rules['metros_cuadrados'] = 'required|numeric|min:0.01';
                $rules['cantidad_caras'] = 'required|integer|min:1';
                break;

            case 'permiso_postes':
                // Validación personalizada: al menos uno requerido
                if (!$request->filled('cantidad_postes') && !$request->filled('metros_lineales_cable')) {
                    return back()->withErrors(['error' => 'Debe indicar cantidad de postes o metros lineales.']);
                }
                break;
        }

        // Archivos siempre nullable al editar
        $archivosPosibles = [
            'archivo_dui', 'archivo_escritura', 'archivo_solvencia_municipal',
            'archivo_nrc', 'archivo_solvencia_policial', 'archivo_antecedentes_penales',
            'archivo_solicitud_consejo', 'archivo_fotomontaje', 'archivo_plano'
        ];
        
        foreach ($archivosPosibles as $archivo) {
            $rules[$archivo] = 'nullable|file|mimes:pdf|max:5120';
        }

        $request->validate($rules);

        // Guardar estado anterior
        $valoresAnteriores = $tramite->getOriginal();
        
        // Actualizar campos comunes y específicos
        $campos = [
            'nombre_solicitante', 'correo', 'distrito', 'direccion', 
            'nit_dui', 'razon_social', 'nombre_comercial', 'nrc', 
            'actividad_economica', 'matricula_inmueble', 
            'alto', 'ancho', 'metros_cuadrados', 'cantidad_caras', 
            'cantidad_postes', 'metros_lineales_cable'
        ];

        foreach ($campos as $campo) {
            if ($request->has($campo)) {
                $tramite->$campo = $request->$campo;
            }
        }

        // Manejo de archivos
        foreach ($archivosPosibles as $archivo) {
            if ($request->hasFile($archivo)) {
                if ($tramite->$archivo && Storage::exists($tramite->$archivo)) {
                    Storage::delete($tramite->$archivo);
                }
                $tramite->$archivo = $request->file($archivo)->store('tramites');
                
                // Registrar cambio de archivo en historial/correcciones
                 \App\Models\CorreccionTramite::create([
                    'tramite_id' => $tramite->id,
                    'campo' => Tramite::etiquetaArchivo($archivo),
                    'valor_anterior' => 'Archivo anterior',
                    'valor_nuevo' => 'Archivo actualizado',
                ]);
            }
        }

        // Registrar cambios de campos texto
        foreach ($campos as $campo) {
            if ($request->has($campo)) {
                $valorAnterior = $valoresAnteriores[$campo] ?? null;
                $valorNuevo = $tramite->$campo;
                
                if ($valorAnterior != $valorNuevo) {
                    \App\Models\CorreccionTramite::create([
                        'tramite_id' => $tramite->id,
                        'campo' => ucfirst(str_replace('_', ' ', $campo)),
                        'valor_anterior' => $valorAnterior,
                        'valor_nuevo' => $valorNuevo,
                    ]);
                }
            }
        }

        $tramite->estado = 'subsanado';
        $tramite->save();

        return redirect()->route('seguimiento.detalle', $codigo)
            ->with('success', 'Trámite actualizado correctamente. Será revisado nuevamente por el equipo.');
    }

    /**
     * Lógica específica para actualizar Estado de Cuenta
     */
    private function actualizarEstadoCuenta(Request $request, $codigo)
    {
        $estadoCuenta = EstadoCuenta::where('codigo_seguimiento', $codigo)->firstOrFail();

        if ($estadoCuenta->estado !== 'Observado') {
            return redirect()->route('seguimiento.detalle', $codigo)
                ->withErrors(['error' => 'Solo puede editar solicitudes que han sido observadas.']);
        }

        // Validación según tipo
        $rules = [
            'tipo_consulta' => 'required|in:empresa,inmueble',
            'correo' => 'required|email',
            'telefono' => 'required|string|max:20',
            'distrito' => 'required|string',
        ];

        if ($request->tipo_consulta === 'empresa') {
            $rules = array_merge($rules, [
                'nombre_contribuyente' => 'required|string|max:255',
                'nit_dui' => 'required|string|max:20',
                'denominacion_comercial' => 'nullable|string|max:255',
                'actividad_economica' => 'nullable|string|max:255',
            ]);
        } else {
            $rules = array_merge($rules, [
                'nombre_propietario' => 'required|string|max:255',
                'dui_nit_inmueble' => 'required|string|max:20',
                'direccion_inmueble' => 'required|string|max:500',
                'num_matricula' => 'required|string|max:50',
            ]);
        }

        $request->validate($rules);

        // Guardar estado anterior
        $valoresAnteriores = $estadoCuenta->getOriginal();

        // Actualizar datos básicos
        $estadoCuenta->tipo_consulta = $request->tipo_consulta;
        $estadoCuenta->correo = $request->correo;
        $estadoCuenta->telefono = $request->telefono;
        $estadoCuenta->distrito = $request->distrito;

        if ($request->tipo_consulta === 'empresa') {
            $estadoCuenta->nombre_contribuyente = $request->nombre_contribuyente;
            $estadoCuenta->nit_dui = $request->nit_dui;
            $estadoCuenta->denominacion_comercial = $request->denominacion_comercial;
            $estadoCuenta->actividad_economica = $request->actividad_economica;
        } else {
            $estadoCuenta->nombre_propietario = $request->nombre_propietario;
            $estadoCuenta->dui_nit_inmueble = $request->dui_nit_inmueble;
            $estadoCuenta->direccion_inmueble = $request->direccion_inmueble;
            $estadoCuenta->num_matricula = $request->num_matricula;
        }

        // Manejo de archivos (reemplazar si se suben nuevos)
        $files = ['archivo_dui', 'archivo_nit', 'archivo_representante', 'archivo_escritura'];
        foreach ($files as $file) {
            if ($request->hasFile($file)) {
                if ($estadoCuenta->$file && Storage::exists($estadoCuenta->$file)) {
                    Storage::delete($estadoCuenta->$file);
                }
                $estadoCuenta->$file = $request->file($file)->store('estados_cuenta');
                
                // Registrar corrección de archivo
                 // (Opcional: crear modelo CorreccionEstadoCuenta similar a CorreccionDeclaracion si se desea historial detallado)
            }
        }

        // Cambiar estado a Subsanado
        $estadoCuenta->estado = 'subsanado';
        $estadoCuenta->save();

        return redirect()->route('seguimiento.detalle', $codigo)
            ->with('success', 'Solicitud actualizada correctamente. Será revisada nuevamente.');
    }

    /**
     * Mostrar comprobante de declaración
     */
    public function comprobante($codigo)
    {
        $declaracion = Declaracion::where('codigo_seguimiento', $codigo)->firstOrFail();
        return view('declaracion.comprobante', compact('declaracion'));
    }

    /**
     * Servir archivo adjunto del admin para usuario externo (solo archivos de adjuntos/)
     */
    public function verAdjuntoAdmin(Request $request, $id)
    {
        $historial = \App\Models\HistorialDeclaracion::findOrFail($id);

        if (!$historial->archivo_adjunto) {
            abort(404, 'No hay archivo adjunto en este registro.');
        }

        $path = $historial->archivo_adjunto;

        // Los adjuntos del admin se guardan en disco 'public'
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
}
