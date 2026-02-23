<?php

namespace App\Mail;

use App\Models\Declaracion;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;

class DeclaracionFinalizadaMailable extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = [30, 60, 120];

    public Declaracion $declaracion;
    public ?string $archivoAdjunto;

    public function __construct(Declaracion $declaracion, ?string $archivoAdjunto = null)
    {
        $this->declaracion = $declaracion;
        $this->archivoAdjunto = $archivoAdjunto;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Proceso Finalizado - Alcaldía La Paz Este',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.declaracion-finalizada',
        );
    }

    public function attachments(): array
    {
        // También permitimos adjuntar archivo final si es necesario (ej. constancia final)
        if ($this->archivoAdjunto && file_exists($this->archivoAdjunto)) {
            return [
                Attachment::fromPath($this->archivoAdjunto)
                    ->as('Constancia_Final.pdf')
                    ->withMime('application/pdf'),
            ];
        }

        return [];
    }
}
