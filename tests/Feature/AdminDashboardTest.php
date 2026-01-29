<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Declaracion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function dashboard_requiere_autenticacion()
    {
        $response = $this->get(route('admin.dashboard'));
        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function admin_puede_ver_dashboard_con_estadisticas_correctas()
    {
        $user = User::factory()->create();
        
        // Seed data
        // 3 Pendientes ($100 each)
        Declaracion::factory()->count(3)->create(['estado' => 'Pendiente', 'monto_activo' => 100]);
        // 2 Aprobadas ($200 each)
        Declaracion::factory()->count(2)->create(['estado' => 'Aprobado', 'monto_activo' => 200]);
        // 1 Observada ($300)
        Declaracion::factory()->create(['estado' => 'Observado', 'monto_activo' => 300]);
        // 1 Denegada ($400)
        Declaracion::factory()->create(['estado' => 'Denegado', 'monto_activo' => 400]);

        // Total: 7 declaraciones
        // Pendientes: 3
        // Aprobadas: 2
        // Observadas: 1
        // Denegadas: 1
        // Monto Total: (3*100) + (2*200) + 300 + 400 = 300+400+300+400 = 1400
        // Monto Aprobado: 400

        $response = $this->actingAs($user)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('declaracion.admin-dashboard');
        
        // Assert View Data using the 'stats' variable from controller
        $response->assertViewHas('stats', function ($stats) {
            return $stats['total'] === 7 &&
                   $stats['pendientes'] === 3 &&
                   $stats['aprobadas'] === 2 &&
                   $stats['observadas'] === 1 &&
                   $stats['denegadas'] === 1 &&
                   $stats['monto_total'] == 1400 &&
                   $stats['monto_aprobado'] == 400;
        });

        // Assert Chart Data
        $response->assertViewHas('chartEstados', function ($chart) {
            // Data order in Controller: [pendientes, aprobadas, observadas, denegadas]
            return $chart['data'] === [3, 2, 1, 1];
        });
    }
}
