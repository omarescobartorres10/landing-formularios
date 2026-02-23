<?php

namespace App\Mail;

use App\Models\Tramite;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;

class TramiteEstadoActualizado extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = [30, 60, 120];

    public Tramite $tramite;
    public ?string $archivoAdjunto;

    public function __construct(Tramite $tramite, ?string $archivoAdjunto = null)
    {
        $this->tramite = $tramite;
        $this->archivoAdjunto = $archivoAdjunto;
    }

    public function envelope(): Envelope
    {
        $subject = 'Actualización de Estado de Trámite - Alcaldía La Paz Este';

        if ($this->tramite->estado === 'envio_recibos') {
            $subject = 'Documentos Adjuntos - Alcaldía La Paz Este';
        }

        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        $view = 'emails.tramite-estado-actualizado';

        if ($this->tramite->estado === 'envio_recibos') {
            $view = 'emails.tramite-envio-archivos';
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
