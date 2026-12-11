<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mime\Email;
use Tests\TestCase;

class TestEmailRouteTest extends TestCase
{
    private const RECIPIENT = 'omaralbertoescobartorres7@gmail.com';

    public function test_test_email_route_sends_one_message_only_to_the_requested_address(): void
    {
        Mail::shouldReceive('raw')
            ->once()
            ->withArgs(function (string $text, callable $callback): bool {
                $message = new Email();
                $callback(new Message($message));

                return $text === 'Este es un correo de prueba.'
                    && array_map(static fn ($address) => $address->getAddress(), $message->getTo()) === [self::RECIPIENT]
                    && $message->getCc() === []
                    && $message->getBcc() === [];
            });

        $this->actingAs(User::factory()->create())
            ->get('/admin/test-email')
            ->assertOk()
            ->assertJson([
                'status' => 'success',
                'destinatario' => self::RECIPIENT,
            ]);
    }
}