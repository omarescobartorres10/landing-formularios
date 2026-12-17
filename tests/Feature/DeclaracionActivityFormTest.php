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
            ->assertSee('Nombre del contribuyente/razón social de la empresa')
            ->assertDontSee('name="nombre_contribuyente"', false)
            ->assertSeeInOrder(['Nombre del contribuyente/razón social de la empresa', 'Nombre Comercial de la Empresa', 'Actividad Económica'])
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

    public function test_empty_submission_requires_unified_razon_social_and_not_nombre_contribuyente(): void
    {
        $response = $this->post(route('declaracion.store'), []);

        $response->assertSessionHasErrors(['razon_social', 'nombre_comercial', 'actividad_economica'])
            ->assertSessionDoesntHaveErrors(['nombre_contribuyente']);
    }

    public function test_correction_edit_view_uses_unified_label_and_preserves_legacy_fallback(): void
    {
        $legacyDeclaracion = new \App\Models\Declaracion([
            'codigo_seguimiento' => 'DECL-2026-99999',
            'nombre_contribuyente' => 'Juan Perez Legacy',
            'razon_social' => '',
            'direccion_establecimiento' => 'Calle Central 1',
            'nit_dui' => '0614-241287-102-5',
            'municipio_residencia_fiscal' => 'Zacatecoluca',
            'anio' => 2026,
            'monto_activo' => 1000,
            'correo' => 'juan@example.com',
            'estado' => 'observado',
        ]);

        $html = $this->withViewErrors([])
            ->view('seguimiento.editar', ['declaracion' => $legacyDeclaracion])
            ->__toString();

        $this->assertStringContainsString('Nombre del contribuyente/razón social de la empresa', $html);
        $this->assertStringNotContainsString('name="nombre_contribuyente"', $html);
        $this->assertStringContainsString('value="Juan Perez Legacy"', $html);
    }

    public function test_optional_nrc_is_accepted_by_declaration_validation(): void
    {
        $request = new \App\Http\Requests\StoreDeclaracionRequest();
        $validator = \Illuminate\Support\Facades\Validator::make([
            'direccion_establecimiento' => 'Calle Principal 123',
            'razon_social' => 'Empresa Sin NRC SA',
            'nombre_comercial' => 'Comercio Sin NRC',
            'actividad_economica' => '01111 - Cultivo de cereales excepto arroz y para forrajes',
            'tipo_contribuyente' => 'persona_natural',
            'nit_dui' => '0614-241287-102-5',
            'nrc' => null,
            'distrito_fiscal' => 'La Paz Este',
            'municipio_residencia_fiscal' => 'Zacatecoluca',
            'anio' => 2026,
            'monto_activo' => 1500,
            'correo' => 'sin.nrc@example.com',
            'correo_confirmation' => 'sin.nrc@example.com',
            'archivo_pdf' => UploadedFile::fake()->create('declaracion.pdf', 100, 'application/pdf'),
            'tipo_solicitante' => 'propietario',
        ], $request->rules(), $request->messages());

        $this->assertFalse($validator->fails());
    }

    public function test_comprobante_view_renders_na_when_nrc_is_null(): void
    {
        $declaracion = new \App\Models\Declaracion([
            'codigo_seguimiento' => 'DECL-2026-00001',
            'nombre_contribuyente' => 'Contribuyente Prueba',
            'razon_social' => 'Contribuyente Prueba',
            'nit_dui' => '0614-241287-102-5',
            'nrc' => null,
            'municipio_residencia_fiscal' => 'Zacatecoluca',
            'anio' => 2026,
            'monto_activo' => 500,
            'correo' => 'test@example.com',
            'estado' => 'pendiente',
        ]);
        $declaracion->created_at = now();

        $html = $this->withViewErrors([])
            ->view('declaracion.comprobante', ['declaracion' => $declaracion])
            ->__toString();

        $this->assertStringContainsString('<label>NRC</label>', $html);
        $this->assertStringContainsString('<span>N/A</span>', $html);
    }
}