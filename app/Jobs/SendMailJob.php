<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Mail\Mailable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

/**
 * Job genérico para enviar cualquier Mailable de forma asíncrona.
 *
 * Uso:
 *   SendMailJob::dispatch($mailable, $to, $bcc);
 *
 * Ventajas sobre Mail::queue():
 *  - Captura excepciones y las loguea correctamente
 *  - Reintenta automáticamente en caso de fallo SMTP (3 intentos)
 *  - Libera el request del usuario inmediatamente
 */
class SendMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /** Número de reintentos en caso de fallo */
    public int $tries = 3;

    /** Tiempo de espera entre reintentos (segundos) */
    public int $backoff = 30;

    public function __construct(
        public readonly Mailable $mailable,
        public readonly string   $to,
        public readonly array    $bcc = [],
    ) {}

    public function handle(): void
    {
        try {
            $mail = Mail::to($this->to);

            if (!empty($this->bcc)) {
                $mail->bcc($this->bcc);
            }

            $mail->send($this->mailable);
        } catch (\Exception $e) {
            Log::error('SendMailJob: Error enviando email.', [
                'to'        => $this->to,
                'mailable'  => get_class($this->mailable),
                'error'     => $e->getMessage(),
                'attempt'   => $this->attempts(),
            ]);

            // Re-throw para que el sistema de colas registre el fallo
            throw $e;
        }
    }

    /**
     * Manejo del fallo definitivo (agotados todos los intentos).
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('SendMailJob: Fallo definitivo tras ' . $this->tries . ' intentos.', [
            'to'       => $this->to,
            'mailable' => get_class($this->mailable),
            'error'    => $exception->getMessage(),
        ]);
    }
}
