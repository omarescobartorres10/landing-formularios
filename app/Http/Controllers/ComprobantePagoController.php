<?php

namespace App\Http\Controllers;

use App\Models\Declaracion;
use App\Models\Tramite;
use App\Models\EstadoCuenta;
use App\Mail\ComprobantePagoRecibido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class ComprobantePagoController extends Controller
{
    /**
     * Mostrar formulario de subida de comprobante
     */
    public function index()
    {
        return view('comprobante-pago.index');
    }

    /**
     * Procesar subida de comprobante de pago
     */
    public function upload(Request $request)
    {
        $request->validate([
            'nit_dui' => 'required|string',
            'codigo_seguimiento' => 'required|string',
            'comprobante' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [
            'nit_dui.required' => 'El NIT/DUI es obligatorio.',
            'codigo_seguimiento.required' => 'El código de seguimiento es obligatorio.',
            'comprobante.required' => 'Debe adjuntar el comprobante de pago.',
            'comprobante.mimes' => 'El archivo debe ser PDF, JPG o PNG.',
            'comprobante.max' => 'El archivo no debe superar 5MB.',
        ]);

        $codigo = $request->codigo_seguimiento;
        $nitDui = $request->nit_dui;
        $record = null;
        $tipoSolicitud = '';
        $nombreSolicitante = '';
        $correo = '';

        // Buscar en declaraciones
        if (str_starts_with($codigo, 'DECL-')) {
            $record = Declaracion::where('codigo_seguimiento', $codigo)
                ->where('nit_dui', $nitDui)
                ->first();
            if ($record) {
                $tipoSolicitud = 'Declaración de Impuestos';
                $nombreSolicitante = $record->nombre_contribuyente;
                $correo = $record->correo;
            }
        }

        // Buscar en trámites
        if (!$record && str_starts_with($codigo, 'TR-')) {
            $record = Tramite::where('codigo_seguimiento', $codigo)
                ->where('nit_dui', $nitDui)
                ->first();
            if ($record) {
                $tipoSolicitud = 'Trámite Municipal';
                $nombreSolicitante = $record->nombre_solicitante;
                $correo = $record->correo;
            }
        }

        // Buscar en estados de cuenta
        if (!$record && str_starts_with($codigo, 'EC-')) {
            $record = EstadoCuenta::where('codigo_seguimiento', $codigo)
                ->where(function ($q) use ($nitDui) {
                    $q->where('nit_dui', $nitDui)
                      ->orWhere('dui_nit_inmueble', $nitDui);
                })
                ->first();
            if ($record) {
                $tipoSolicitud = 'Estado de Cuenta';
                $nombreSolicitante = $record->tipo_consulta === 'empresa'
                    ? $record->nombre_contribuyente
                    : $record->nombre_propietario;
                $correo = $record->correo;
            }
        }

        if (!$record) {
            return back()->withErrors([
                'error' => 'No se encontró ninguna solicitud con los datos proporcionados. Verifica tu NIT/DUI y código de seguimiento.'
            ])->withInput();
        }

        // Verificar que el estado sea aprobado
        $estadosPermitidos = ($record instanceof Declaracion) 
            ? ['aprobado'] 
            : ['aprobado', 'completado'];
        if (!in_array($record->estado, $estadosPermitidos)) {
            return back()->withErrors([
                'error' => 'Solo puede subir comprobante de pago cuando su solicitud ha sido aprobada.'
            ])->withInput();
        }

        // Verificar que no haya un comprobante previo
        if ($record->comprobante_pago) {
            return back()->withErrors([
                'error' => 'Ya se ha registrado un comprobante de pago para esta solicitud. Si necesita actualizar su comprobante, contacte a la administración.'
            ])->withInput();
        }

        // Guardar archivo
        $archivo = $request->file('comprobante');
        $extension = $archivo->getClientOriginalExtension();
        $nombreArchivo = 'comprobante_' . $record->codigo_seguimiento . '_' . time() . '.' . $extension;
        $path = $archivo->storeAs('comprobantes', $nombreArchivo, 'public');

        // Actualizar registro
        $record->comprobante_pago = $path;
        $record->estado_pago = 'recibido';
        // Cambiar estado a emisión de recibos cuando se sube voucher
        if ($record instanceof Declaracion) {
            $record->estado = 'emision_recibos';
        } else {
            $record->estado = 'emision_recibos';
        }
        $record->save();

        // Notificar al admin/delegado por email
        try {
            $adminEmails = explode(',', env('MAIL_ADMIN_RECIPIENTS', env('MAIL_FROM_ADDRESS')));
            foreach ($adminEmails as $email) {
                $email = trim($email);
                if ($email) {
                    Mail::to($email)->send(new ComprobantePagoRecibido(
                        $record,
                        $tipoSolicitud,
                        $nombreSolicitante
                    ));
                }
            }
        } catch (\Exception $e) {
            // Log but don't fail
            \Log::error('Error enviando email de comprobante: ' . $e->getMessage());
        }

        return view('comprobante-pago.confirmacion', [
            'codigo' => $record->codigo_seguimiento,
            'tipo' => $tipoSolicitud,
            'nombre' => $nombreSolicitante,
        ]);
    }

    /**
     * Ver comprobante de pago (solo admin autenticado)
     */
    public function viewComprobante($tipo, $id)
    {
        $record = null;
        
        // Buscar el registro según el tipo
        switch ($tipo) {
            case 'declaracion':
                $record = Declaracion::findOrFail($id);
                break;
            case 'tramite':
                $record = Tramite::findOrFail($id);
                break;
            case 'estado-cuenta':
                $record = EstadoCuenta::findOrFail($id);
                break;
            default:
                abort(404);
        }

        // Verificar que tenga comprobante
        if (!$record->comprobante_pago) {
            abort(404, 'No hay comprobante de pago para este registro.');
        }

        $path = $record->comprobante_pago;
        
        if (!Storage::disk('public')->exists($path)) {
            abort(404, 'El archivo del comprobante no existe.');
        }

        // Servir el archivo
        return response()->file(
            storage_path("app/public/{$path}")
        );
    }

    /**
     * Eliminar comprobante de pago
     */
    public function destroy($tipo, $id)
    {
        $record = null;
        
        // Buscar el registro
        switch ($tipo) {
            case 'declaracion':
                $record = Declaracion::findOrFail($id);
                break;
            case 'tramite':
                $record = Tramite::findOrFail($id);
                break;
            case 'estado-cuenta':
                $record = EstadoCuenta::findOrFail($id);
                break;
            default:
                abort(404);
        }

        // Verificar si tiene archivo
        if ($record->comprobante_pago) {
            // Eliminar archivo físico
            if (Storage::disk('public')->exists($record->comprobante_pago)) {
                Storage::disk('public')->delete($record->comprobante_pago);
            }

            // Limpiar registro
            $record->comprobante_pago = null;
            $record->estado_pago = null;
            $record->save();

            return back()->with('success', 'Comprobante eliminado correctamente. El usuario podrá subir uno nuevo.');
        }

        return back()->with('error', 'No se encontró ningún comprobante para eliminar.');
    }
}
