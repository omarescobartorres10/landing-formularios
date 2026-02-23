<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ComprobantePagoRecibido extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = [30, 60, 120];

    public $record;
    public string $tipoSolicitud;
    public string $nombreSolicitante;

    public function __construct($record, string $tipoSolicitud, string $nombreSolicitante)
    {
        $this->record = $record;
        $this->tipoSolicitud = $tipoSolicitud;
        $this->nombreSolicitante = $nombreSolicitante;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Comprobante de Pago Recibido - ' . $this->record->codigo_seguimiento,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.comprobante-pago-recibido',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
