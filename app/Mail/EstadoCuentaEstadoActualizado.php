<?php

namespace App\Mail;

use App\Models\EstadoCuenta;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;

class EstadoCuentaEstadoActualizado extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = [30, 60, 120];

    public EstadoCuenta $estadoCuenta;
    public ?string $archivoAdjunto;

    public function __construct(EstadoCuenta $estadoCuenta, ?string $archivoAdjunto = null)
    {
        $this->estadoCuenta = $estadoCuenta;
        $this->archivoAdjunto = $archivoAdjunto;
    }

    public function envelope(): Envelope
    {
        $subject = 'Actualización de Estado de Cuenta - Alcaldía La Paz Este';

        if ($this->estadoCuenta->estado === 'envio_recibos') {
            $subject = 'Documentos Adjuntos - Alcaldía La Paz Este';
        }

        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        $view = 'emails.estado-cuenta-estado-actualizado';

        if ($this->estadoCuenta->estado === 'envio_recibos') {
            $view = 'emails.estado-cuenta-envio-archivos';
        }

        return new Content(
            view: $view,
        );
    }

    public function attachments(): array
    {
        if ($this->archivoAdjunto && file_exists($this->archivoAdjunto)) {
            return [
                Attachment::fromPath($this->archivoAdjunto)
                    ->as('Documento_Adjunto.pdf')
                    ->withMime('application/pdf'),
            ];
        }

        return [];
    }
}
