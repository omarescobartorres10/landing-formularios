<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DeclaracionActivityFormTest extends TestCase
{
    public function test_form_shows_the_activity_list_below_the_commercial_name(): void
    {
        $this->get(route('declaracion.create'))
            ->assertOk()
            ->assertSeeInOrder(['Nombre Comercial de la Empresa', 'Actividad Económica'])
            ->assertSee('01111 - Cultivo de cereales excepto arroz y para forrajes');
    }

    public function test_form_includes_searchable_activity_combobox(): void
    {
        $this->get(route('declaracion.create'))
            ->assertOk()
            ->assertSee('id="actividad_economica_search"', false)
            ->assertSee('id="actividad_economica_listbox"', false)
            ->assertSee('id="actividad_economica_clear"', false);
    }

    public function test_form_explains_browser_validation_and_accepts_dropped_files(): void
    {
        $this->get(route('declaracion.create'))
            ->assertOk()
            ->assertSee('id="client-validation-alert"', false)
            ->assertSee('fileInput.files = event.dataTransfer.files', false)
            ->assertSee('input.files = event.dataTransfer.files', false);
    }

    public function test_form_displays_a_message_when_saving_the_declaration_fails(): void
    {
        Log::spy();

        DB::shouldReceive('connection')
            ->once()
            ->andThrow(new \RuntimeException('Database unavailable'));

        $response = $this->followingRedirects()
            ->from(route('declaracion.create'))
            ->post(route('declaracion.store'), [
                'nombre_contribuyente' => 'Empresa de Prueba',
                'direccion_establecimiento' => 'Calle Principal 123',
                'razon_social' => 'Empresa de Prueba SA',
                'nombre_comercial' => 'Empresa Prueba',
                'actividad_economica' => '01111 - Cultivo de cereales excepto arroz y para forrajes',
                'tipo_contribuyente' => 'persona_juridica',
                'nit_dui' => '0614-241287-102-5',
                'distrito_fiscal' => 'La Paz Este',
                'municipio_residencia_fiscal' => 'Zacatecoluca',
                'anio' => 2025,
                'monto_activo' => 50000,
                'correo' => 'prueba@example.com',
                'correo_confirmation' => 'prueba@example.com',
                'archivo_pdf' => UploadedFile::fake()->create('declaracion.pdf', 100, 'application/pdf'),
                'tipo_solicitante' => 'propietario',
            ]);

        $response->assertOk()
            ->assertSee('Ocurrió un error interno al procesar su declaración.');

        Log::shouldHaveReceived('error')
            ->once()
            ->withArgs(function (...$arguments): bool {
                [$message, $context] = $arguments + [null, []];

                return $message === 'Error crítico guardando declaración.'
                    && ($context['exception'] ?? null) instanceof \RuntimeException
                    && $context['exception']->getMessage() === 'Database unavailable';
            });
    }
}