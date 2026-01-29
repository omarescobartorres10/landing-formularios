<?php

namespace App\Http\Controllers;

use App\Models\Declaracion;
use App\Models\RespuestaDeclaracion;
use Illuminate\Http\Request;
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

    /**
     * Verificar código y mostrar detalles
     */
    public function verificar(Request $request)
    {
        $request->validate([
            'nit_dui' => 'required|string',
            'codigo_seguimiento' => 'required|string',
        ], [
            'nit_dui.required' => 'El NIT/DUI es  obligatorio.',
            'codigo_seguimiento.required' => 'El código de seguimiento es obligatorio.',
        ]);

        $declaracion = Declaracion::where('codigo_seguimiento', $request->codigo_seguimiento)
            ->where('nit_dui', $request->nit_dui)
            ->first();

        if (!$declaracion) {
            return back()->withErrors([
                'error' => 'No se encontró ninguna declaración con los datos proporcionados. Verifica tu NIT/DUI y código de seguimiento.'
            ])->withInput();
        }

       return redirect()->route('seguimiento.detalle', ['codigo' => $declaracion->codigo_seguimiento]);
    }

    /**
     * Mostrar detalles de la declaración
     */
    public function detalle($codigo)
    {
        $declaracion = Declaracion::where('codigo_seguimiento', $codigo)->firstOrFail();
        
        // Obtener respuestas si existen
        $respuestas = RespuestaDeclaracion::where('declaracion_id', $declaracion->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('seguimiento.detalle', compact('declaracion', 'respuestas'));
    }

    /**
     * Guardar respuesta del contribuyente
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

        $declaracion = Declaracion::where('codigo_seguimiento', $codigo)->firstOrFail();

        // Solo permitir respuestas si está en estado "Observado"
        if ($declaracion->estado !== 'Observado') {
            return back()->withErrors([
                'error' => 'Solo puede responder cuando su declaración está en estado "Observado".'
            ]);
        }

        // Guardar archivo si existe
        $archivoPath = null;
        if ($request->hasFile('archivo_adjunto')) {
            $archivo = $request->file('archivo_adjunto');
            $nombreArchivo = 'respuesta_' . $declaracion->id . '_' . time() . '.pdf';
            $archivoPath = $archivo->storeAs('respuestas', $nombreArchivo, 'public');
        }

        // Crear respuesta
        RespuestaDeclaracion::create([
            'declaracion_id' => $declaracion->id,
            'respuesta_texto' => $request->respuesta_texto,
            'archivo_adjunto' => $archivoPath,
        ]);

        // Cambiar estado a "En Revisión"
        $declaracion->estado = 'En Revisión';
        $declaracion->save();

        // TODO: Enviar notificación al admin

        return back()->with('success', 'Su respuesta ha sido enviada correctamente. El equipo la revisará y se pondrá en contacto con usted.');
    }

    /**
     * Mostrar formulario de edición (solo si está Denegado)
     */
    public function editar($codigo)
    {
        $declaracion = Declaracion::where('codigo_seguimiento', $codigo)->firstOrFail();

        // Solo permitir edición si está Observado
        if ($declaracion->estado !== 'Observado') {
            return redirect()->route('seguimiento.detalle', $codigo)
                ->withErrors(['error' => 'Solo puede editar declaraciones que han sido observadas.']);
        }

        return view('seguimiento.editar', compact('declaracion'));
    }

    /**
     * Actualizar declaración denegada
     */
    public function actualizar(Request $request, $codigo)
    {
        $declaracion = Declaracion::where('codigo_seguimiento', $codigo)->firstOrFail();

        // Validar que esté Observado
        if ($declaracion->estado !== 'Observado') {
            return redirect()->route('seguimiento.detalle', $codigo)
                ->withErrors(['error' => 'Solo puede editar declaraciones que han sido observadas.']);
        }

        // Validación
        $request->validate([
            'nombre_contribuyente' => 'required|string|max:255',
            'direccion_establecimiento' => 'required|string|max:500',
            'razon_social' => 'required|string|min:5|max:200',
            'nombre_comercial' => 'nullable|string|max:150',
            'nit_dui' => 'required|string',
            'nrc' => 'required|string',
            'distrito_fiscal' => 'nullable|string|max:100',
            'municipio_residencia_fiscal' => 'required|string',
            'anio' => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'monto_activo' => 'required|numeric|min:0.01',
            'correo' => 'required|email',
            'archivo_pdf' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        // Guardar el estado anterior para comparar
        $valoresAnteriores = $declaracion->getOriginal();

        // Actualizar datos
        $declaracion->nombre_contribuyente = $request->nombre_contribuyente;
        $declaracion->direccion_establecimiento = $request->direccion_establecimiento;
        $declaracion->razon_social = $request->razon_social;
        $declaracion->nombre_comercial = $request->nombre_comercial;
        $declaracion->nit_dui = $request->nit_dui;
        $declaracion->nrc = $request->nrc;
        $declaracion->distrito_fiscal = $request->distrito_fiscal;
        $declaracion->municipio_residencia_fiscal = $request->municipio_residencia_fiscal;
        $declaracion->anio = $request->anio;
        $declaracion->monto_activo = $request->monto_activo;
        $declaracion->correo = $request->correo;

        // Si hay nuevo PDF, reemplazar el anterior
        if ($request->hasFile('archivo_pdf')) {
            // Eliminar PDF anterior si existe
            if ($declaracion->archivo_pdf && Storage::exists($declaracion->archivo_pdf)) {
                Storage::delete($declaracion->archivo_pdf);
            }
            
            $path = $request->file('archivo_pdf')->store('declaraciones');
            $declaracion->archivo_pdf = $path;
        }

        // Registrar los campos que cambiaron
        $camposModificados = [
            'nombre_contribuyente' => 'Nombre del Contribuyente',
            'direccion_establecimiento' => 'Dirección del Establecimiento',
            'razon_social' => 'Razón Social',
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
            $valorAnterior = $valoresAnteriores[$campo] ?? null;
            $valorNuevo = $declaracion->$campo;

            // Solo registrar si el valor cambió
            if ($valorAnterior != $valorNuevo) {
                \App\Models\CorreccionDeclaracion::create([
                    'declaracion_id' => $declaracion->id,
                    'campo' => $etiqueta,
                    'valor_anterior' => $valorAnterior,
                    'valor_nuevo' => $valorNuevo,
                ]);
            }
        }

        // Registrar cambio de PDF si hubo
        if ($request->hasFile('archivo_pdf')) {
            \App\Models\CorreccionDeclaracion::create([
                'declaracion_id' => $declaracion->id,
                'campo' => 'Archivo PDF',
                'valor_anterior' => 'PDF anterior',
                'valor_nuevo' => 'PDF actualizado',
            ]);
        }

        // Cambiar estado a Subsanado (no a Pendiente)
        $declaracion->estado = 'Subsanado';
        // Mantener observaciones para que el admin las pueda ver

        $declaracion->save();

        return redirect()->route('seguimiento.detalle', $codigo)
            ->with('success', 'Declaración actualizada correctamente. Su trámite será revisado nuevamente por el equipo administrativo.');
    }

    /**
     * Mostrar comprobante de declaración
     */
    public function comprobante($codigo)
    {
        $declaracion = Declaracion::where('codigo_seguimiento', $codigo)->firstOrFail();
        return view('declaracion.comprobante', compact('declaracion'));
    }
}
