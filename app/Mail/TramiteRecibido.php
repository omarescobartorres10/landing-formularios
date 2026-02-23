<?php

namespace App\Mail;

use App\Models\Tramite;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TramiteRecibido extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = [30, 60, 120];

    public Tramite $tramite;

    public function __construct(Tramite $tramite)
    {
        $this->tramite = $tramite;
    }

    public function envelope(): Envelope
    {
        $tipoNombre = Tramite::TIPOS[$this->tramite->tipo] ?? 'Trámite';
        return new Envelope(
            subject: "Trámite Recibido - {$tipoNombre} - Alcaldía La Paz Este",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.tramite-recibido',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
