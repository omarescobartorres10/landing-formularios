<?php

namespace App\Http\Controllers;

use App\Services\SolicitudResolver;
use App\Jobs\SendMailJob;
use App\Mail\ComprobantePagoRecibido;
use App\Enums\EstadoSolicitud;
use Illuminate\Http\Request;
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
            'nit_dui'            => 'required|string',
            'codigo_seguimiento' => 'required|string',
            'comprobante'        => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [
            'nit_dui.required'            => 'El NIT/DUI es obligatorio.',
            'codigo_seguimiento.required' => 'El código de seguimiento es obligatorio.',
            'comprobante.required'        => 'Debe adjuntar el comprobante de pago.',
            'comprobante.mimes'           => 'El archivo debe ser PDF, JPG o PNG.',
            'comprobante.max'             => 'El archivo no debe superar 5MB.',
        ]);

        $codigo = strtoupper(trim($request->codigo_seguimiento));
        $nitDui = trim($request->nit_dui);

        // Usar SolicitudResolver — centraliza la búsqueda por prefijo y documento
        $record = SolicitudResolver::findByCodigoYDocumento($codigo, $nitDui);

        if (!$record) {
            return back()->withErrors([
                'error' => 'No se encontró ninguna solicitud con los datos proporcionados. Verifica tu NIT/DUI y código de seguimiento.',
            ])->withInput();
        }

        // Verificar que el estado sea aprobado (usando Enum)
        if ($record->estado !== EstadoSolicitud::Aprobado->value) {
            return back()->withErrors([
                'error' => 'Solo puede subir comprobante de pago cuando su solicitud ha sido aprobada.',
            ])->withInput();
        }

        // Prevenir doble subida
        if ($record->comprobante_pago) {
            return back()->withErrors([
                'error' => 'Ya se ha registrado un comprobante de pago para esta solicitud. Si necesita actualizarlo, contacte a la administración.',
            ])->withInput();
        }

        // Guardar archivo en disco privado (no accesible desde URL pública)
        $archivo      = $request->file('comprobante');
        $extension    = $archivo->getClientOriginalExtension();
        $nombreArchivo = 'comprobante_' . $record->codigo_seguimiento . '_' . time() . '.' . $extension;
        $path          = $archivo->storeAs('comprobantes', $nombreArchivo);

        // Actualizar registro y avanzar estado a emision_recibos
        $record->comprobante_pago = $path;
        $record->estado_pago      = 'recibido';
        $record->estado           = EstadoSolicitud::EmisionRecibos->value;
        $record->save();

        // Notificar al admin por email (asíncrono vía queue)
        $tipoSolicitud     = SolicitudResolver::tipoLegible($record);
        $nombreSolicitante = SolicitudResolver::nombreSolicitante($record);

        $adminEmails = array_filter(array_map('trim', explode(',', config('mail.notificaciones_admin'))));
        foreach ($adminEmails as $email) {
            SendMailJob::dispatch(
                new ComprobantePagoRecibido($record, $tipoSolicitud, $nombreSolicitante),
                $email,
            );
        }

        return view('comprobante-pago.confirmacion', [
            'codigo' => $record->codigo_seguimiento,
            'tipo'   => $tipoSolicitud,
            'nombre' => $nombreSolicitante,
        ]);
    }

    /**
     * Ver comprobante de pago (solo admin autenticado)
     */
    public function viewComprobante($tipo, $id)
    {
        $record = match ($tipo) {
            'declaracion'   => \App\Models\Declaracion::findOrFail($id),
            'tramite'       => \App\Models\Tramite::findOrFail($id),
            'estado-cuenta' => \App\Models\EstadoCuenta::findOrFail($id),
            default         => abort(404),
        };

        if (!$record->comprobante_pago) {
            abort(404, 'No hay comprobante de pago para este registro.');
        }

        $path     = $record->comprobante_pago;
        $fullPath = Storage::path($path);

        if (!file_exists($fullPath)) {
            // No exponer el path real en la respuesta
            abort(404, 'El archivo del comprobante no existe en el servidor.');
        }

        $extension = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        $mime = match ($extension) {
            'pdf'        => 'application/pdf',
            'jpg', 'jpeg' => 'image/jpeg',
            'png'        => 'image/png',
            default      => 'application/octet-stream',
        };

        return response()->file($fullPath, [
            'Content-Type'        => $mime,
            'Content-Disposition' => 'inline; filename="' . basename($fullPath) . '"',
        ]);
    }

    /**
     * Eliminar comprobante de pago
     */
    public function destroy($tipo, $id)
    {
        $record = match ($tipo) {
            'declaracion'   => \App\Models\Declaracion::findOrFail($id),
            'tramite'       => \App\Models\Tramite::findOrFail($id),
            'estado-cuenta' => \App\Models\EstadoCuenta::findOrFail($id),
            default         => abort(404),
        };

        if ($record->comprobante_pago) {
            if (Storage::exists($record->comprobante_pago)) {
                Storage::delete($record->comprobante_pago);
            }

            $record->comprobante_pago = null;
            $record->estado_pago      = null;
            $record->save();

            return back()->with('success', 'Comprobante eliminado correctamente. El usuario podrá subir uno nuevo.');
        }

        return back()->with('error', 'No se encontró ningún comprobante para eliminar.');
    }
}
