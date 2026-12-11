<?php

namespace Tests\Feature;

use App\Models\CorreccionDeclaracion;
use App\Models\Declaracion;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DeclaracionCorrectionAccessTest extends TestCase
{
    use DatabaseTransactions;

    public function test_landing_offers_correction_with_the_dropdown_item_style(): void
    {
        $this->get(route('landing'))
            ->assertOk()
            ->assertSee('Corrección de procesos')
            ->assertSee('class="dropdown-item"', false);
    }

    public function test_correction_entry_warns_that_it_can_only_be_used_once(): void
    {
        $this->get(route('declaracion.correccion'))
            ->assertOk()
            ->assertSee('solo se puede realizar una vez')
            ->assertSee('codigo_seguimiento')
            ->assertSee('Ingrese el código completo, incluyendo el prefijo DECL-.')
            ->assertSee('DUI')
            ->assertSee('nit_dui');
    }

    public function test_reported_tracking_code_and_identity_can_start_correction(): void
    {
        $declaracion = Declaracion::where('codigo_seguimiento', 'DECL-2026-00002')->first()
            ?? $this->observedDeclaration([
                'codigo_seguimiento' => 'DECL-2026-00002',
                'nit_dui' => '1111-111111-111-1',
            ]);

        $response = $this->post(route('declaracion.correccion.verificar'), [
            'codigo_seguimiento' => 'DECL-2026-00002',
            'nit_dui' => '1111-111111-111-1',
        ]);

        if ($declaracion->estado !== 'observado') {
            $response->assertSessionHasErrors([
                'error' => 'La corrección solo está disponible cuando la declaración se encuentra observada.',
            ]);
        } elseif ($declaracion->correcciones()->exists()) {
            $response->assertSessionHasErrors([
                'error' => 'El proceso de corrección ya fue utilizado y solo se permite una vez.',
            ]);
        } else {
            $response->assertRedirect(route('seguimiento.editar', $declaracion->codigo_seguimiento));
        }
    }

    public function test_valid_observed_declaration_requires_code_and_dui_before_editing(): void
    {
        $declaracion = $this->observedDeclaration();

        $this->post(route('declaracion.correccion.verificar'), [
            'codigo_seguimiento' => $declaracion->codigo_seguimiento,
            'nit_dui' => $declaracion->nit_dui,
        ])->assertRedirect(route('seguimiento.editar', $declaracion->codigo_seguimiento));

        $this->get(route('seguimiento.editar', $declaracion->codigo_seguimiento))
            ->assertOk()
            ->assertSee('Editar Declaración');

        $this->assertSame(
            [$declaracion->codigo_seguimiento],
            session('seguimiento_autorizado')
        );
    }

    public function test_declaration_edit_form_cannot_be_opened_without_identity_verification(): void
    {
        $declaracion = $this->observedDeclaration();

        $this->get(route('seguimiento.editar', $declaracion->codigo_seguimiento))
            ->assertRedirect(route('seguimiento.index'));
    }

    public function test_non_observed_or_previously_corrected_declarations_cannot_start_correction(): void
    {
        $notObserved = $this->observedDeclaration(['estado' => 'pendiente']);
        $this->postCorrectionCredentials($notObserved)
            ->assertSessionHasErrors('error');

        $alreadyCorrected = $this->observedDeclaration();
        CorreccionDeclaracion::create([
            'declaracion_id' => $alreadyCorrected->id,
            'campo' => 'Razón Social',
            'valor_anterior' => 'Antes',
            'valor_nuevo' => 'Después',
        ]);

        $this->postCorrectionCredentials($alreadyCorrected)
            ->assertSessionHasErrors('error');
    }

    public function test_wrong_dui_cannot_start_correction(): void
    {
        $declaracion = $this->observedDeclaration();

        $this->post(route('declaracion.correccion.verificar'), [
            'codigo_seguimiento' => $declaracion->codigo_seguimiento,
            'nit_dui' => '00000000-0',
        ])->assertSessionHasErrors('error');
    }

    public function test_correction_changes_status_to_subsanado_and_cannot_be_repeated(): void
    {
        $declaracion = $this->observedDeclaration();
        $this->postCorrectionCredentials($declaracion);

        $datos = $declaracion->only([
            'nombre_contribuyente',
            'direccion_establecimiento',
            'razon_social',
            'nombre_comercial',
            'nit_dui',
            'nrc',
            'distrito_fiscal',
            'municipio_residencia_fiscal',
            'anio',
            'monto_activo',
            'correo',
        ]);

        $this->post(route('seguimiento.actualizar', $declaracion->codigo_seguimiento), $datos)
            ->assertRedirect(route('seguimiento.detalle', $declaracion->codigo_seguimiento));

        $this->assertDatabaseHas('declaraciones', [
            'id' => $declaracion->id,
            'estado' => 'subsanado',
        ]);
        $this->assertDatabaseHas('correcciones_declaraciones', [
            'declaracion_id' => $declaracion->id,
            'campo' => 'Proceso de corrección',
        ]);

        $this->post(route('seguimiento.actualizar', $declaracion->codigo_seguimiento), $datos)
            ->assertRedirect(route('seguimiento.detalle', $declaracion->codigo_seguimiento))
            ->assertSessionHasErrors('error');
    }

    private function postCorrectionCredentials(Declaracion $declaracion)
    {
        return $this->post(route('declaracion.correccion.verificar'), [
            'codigo_seguimiento' => $declaracion->codigo_seguimiento,
            'nit_dui' => $declaracion->nit_dui,
        ]);
    }

    private function observedDeclaration(array $attributes = []): Declaracion
    {
        return Declaracion::factory()->create(array_merge([
            'codigo_seguimiento' => 'DECL-' . now()->year . '-' . random_int(10000, 99999),
            'nit_dui' => '0614-241287-102-5',
            'estado' => 'observado',
        ], $attributes));
    }
}