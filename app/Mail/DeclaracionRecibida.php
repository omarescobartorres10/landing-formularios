<?php

namespace App\Mail;

use App\Models\Declaracion;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;



class DeclaracionRecibida extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = [30, 60, 120];

    public Declaracion $declaracion;

    public function __construct(Declaracion $declaracion)
    {
        $this->declaracion = $declaracion;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Declaración Recibida - Alcaldía La Paz Este',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.declaracion-recibida',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
