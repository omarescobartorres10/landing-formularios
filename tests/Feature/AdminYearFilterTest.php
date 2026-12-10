<?php

namespace Tests\Feature;

use App\Models\Declaracion;
use App\Models\EstadoCuenta;
use App\Models\Tramite;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AdminYearFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_puede_filtrar_declaraciones_por_anio_declarado(): void
    {
        $admin = User::factory()->create(['rol' => 'admin']);
        Declaracion::factory()->create(['anio' => 2024]);
        Declaracion::factory()->create(['anio' => 2025]);

        $response = $this->actingAs($admin)->get(route('admin.index', ['anio' => 2024]));

        $response->assertOk();
        $response->assertViewHas('declaraciones', function ($declaraciones) {
            return $declaraciones->total() === 1 && $declaraciones->first()->anio === 2024;
        });
    }

    public function test_admin_puede_filtrar_tramites_por_anio_de_creacion(): void
    {
        $admin = User::factory()->create(['rol' => 'admin']);
        $this->crearTramite('TR-YEAR-2024', '2024-06-15');
        $this->crearTramite('TR-YEAR-2025', '2025-06-15');

        $response = $this->actingAs($admin)->get(route('admin.tramites', ['anio' => 2024]));

        $response->assertOk();
        $response->assertViewHas('tramites', function ($tramites) {
            return $tramites->total() === 1 && $tramites->first()->created_at->year === 2024;
        });
    }

    public function test_admin_puede_filtrar_estados_de_cuenta_por_anio_de_creacion(): void
    {
        $admin = User::factory()->create(['rol' => 'admin']);
        $this->crearEstadoCuenta('2024-06-15');
        $this->crearEstadoCuenta('2025-06-15');

        $response = $this->actingAs($admin)->get(route('admin.estados-cuenta', ['anio' => 2024]));

        $response->assertOk();
        $response->assertViewHas('estadosCuenta', function ($estadosCuenta) {
            return $estadosCuenta->total() === 1 && $estadosCuenta->first()->created_at->year === 2024;
        });
    }

    private function crearTramite(string $codigo, string $createdAt): void
    {
        $date = Carbon::parse($createdAt);

        $tramite = Tramite::create([
            'codigo_seguimiento' => $codigo,
            'tipo' => 'acta_catastral',
            'estado' => 'pendiente',
            'nombre_solicitante' => 'Solicitante de prueba',
            'correo' => 'solicitante@example.test',
            'distrito' => 'Zacatecoluca',
        ]);

        $tramite->forceFill(['created_at' => $date, 'updated_at' => $date])->save();
    }

    private function crearEstadoCuenta(string $createdAt): void
    {
        $date = Carbon::parse($createdAt);
        $estadoCuenta = EstadoCuenta::factory()->create();

        $estadoCuenta->forceFill(['created_at' => $date, 'updated_at' => $date])->save();
    }
}