<?php

namespace Tests\Feature;

use App\Providers\AppServiceProvider;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;
use Tests\TestCase;

class LocalMailRedirectTest extends TestCase
{
    private const REDIRECT_ADDRESS = 'omaralbertoescobartorres7@gmail.com';

    public function test_local_mail_is_sent_only_to_the_configured_redirect_address(): void
    {
        $this->configureMail('local');

        $this->sendMailWithMultipleRecipients();

        $sentMessage = Mail::mailer()->getSymfonyTransport()->messages()->first();
        $message = $sentMessage->getOriginalMessage();

        $this->assertInstanceOf(Email::class, $message);
        $this->assertSame(
            [self::REDIRECT_ADDRESS],
            array_map(static fn (Address $address) => $address->getAddress(), $sentMessage->getEnvelope()->getRecipients())
        );
        $this->assertSame([], $message->getCc());
        $this->assertSame([], $message->getBcc());
    }

    public function test_production_mail_recipients_are_not_redirected(): void
    {
        $this->configureMail('production');

        $this->sendMailWithMultipleRecipients();

        $sentMessage = Mail::mailer()->getSymfonyTransport()->messages()->first();
        $recipients = array_map(
            static fn (Address $address) => $address->getAddress(),
            $sentMessage->getEnvelope()->getRecipients()
        );

        $this->assertEqualsCanonicalizing(
            ['solicitante@example.test', 'copia@example.test', 'oculta@example.test'],
            $recipients
        );
    }

    public function test_local_queued_mailable_is_sent_only_to_the_configured_redirect_address(): void
    {
        $this->configureMail('local');

        Mail::to('solicitante@example.test')
            ->cc('copia@example.test')
            ->bcc('oculta@example.test')
            ->send(new LocalMailRedirectTestMailable());

        $sentMessage = Mail::mailer()->getSymfonyTransport()->messages()->first();
        $message = $sentMessage->getOriginalMessage();

        $this->assertInstanceOf(Email::class, $message);
        $this->assertSame(
            [self::REDIRECT_ADDRESS],
            array_map(static fn (Address $address) => $address->getAddress(), $sentMessage->getEnvelope()->getRecipients())
        );
        $this->assertSame([], $message->getCc());
        $this->assertSame([], $message->getBcc());
    }

    private function configureMail(string $environment): void
    {
        $this->app['env'] = $environment;
        config([
            'mail.default' => 'array',
            'mail.mailers.array.transport' => 'array',
            'mail.redirect_to' => self::REDIRECT_ADDRESS,
        ]);

        (new AppServiceProvider($this->app))->boot();
    }

    private function sendMailWithMultipleRecipients(): void
    {
        Mail::raw('Correo de prueba', static function (Message $message): void {
            $message->to('solicitante@example.test')
                ->cc('copia@example.test')
                ->bcc('oculta@example.test');
        });
    }
}

class LocalMailRedirectTestMailable extends Mailable implements ShouldQueue
{
    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Correo de prueba');
    }

    public function content(): Content
    {
        return new Content(htmlString: 'Correo de prueba');
    }
}