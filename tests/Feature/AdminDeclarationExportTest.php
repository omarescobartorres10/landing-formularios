<?php

namespace Tests\Feature;

use App\Models\Declaracion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use ZipArchive;

class AdminDeclarationExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_excel_declaraciones_incluye_nombre_comercial_y_actividad_economica(): void
    {
        Declaracion::factory()->create([
            'anio' => now()->year,
            'nombre_comercial' => 'Empresa de Prueba',
            'actividad_economica' => '01111 - Cultivo de cereales excepto arroz y para forrajes',
        ]);

        $response = $this->actingAs(User::factory()->create())
            ->get(route('admin.export', ['anio' => now()->year]));

        $response->assertOk();
        $path = $response->baseResponse->getFile()->getPathname();
        $archive = new ZipArchive();

        try {
            $this->assertTrue($archive->open($path) === true);
            $worksheet = $archive->getFromName('xl/worksheets/sheet1.xml');

            $this->assertIsString($worksheet);
            $this->assertStringContainsString('Nombre Comercial', $worksheet);
            $this->assertStringContainsString('Actividad Económica', $worksheet);
            $this->assertStringContainsString('Empresa de Prueba', $worksheet);
            $this->assertStringContainsString('01111 - Cultivo de cereales excepto arroz y para forrajes', $worksheet);
        } finally {
            $archive->close();
            @unlink($path);
        }
    }

    public function test_csv_declaraciones_descarga_los_resultados_filtrados(): void
    {
        Declaracion::factory()->create([
            'anio' => now()->year,
            'nombre_contribuyente' => 'Contribuyente buscado',
        ]);
        Declaracion::factory()->create([
            'anio' => now()->year,
            'nombre_contribuyente' => 'Otro contribuyente',
        ]);

        $response = $this->actingAs(User::factory()->create())
            ->get(route('admin.export', [
                'anio' => now()->year,
                'search' => 'buscado',
                'formato' => 'csv',
            ]));

        $response->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $csv = $response->streamedContent();
        $this->assertStringContainsString('Contribuyente buscado', $csv);
        $this->assertStringNotContainsString('Otro contribuyente', $csv);
    }

    public function test_panel_y_reporteria_muestran_la_eleccion_de_formato_en_una_modal(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.index'))
            ->assertOk()
            ->assertSee('<dialog class="export-modal" id="exportModal"', false)
            ->assertSee('id="openExportModal"', false)
            ->assertSee('¿En qué formato prefieres descargar?')
            ->assertSee('Excel (.xlsx)')
            ->assertSee('CSV (.csv)')
            ->assertSee('Descargar');

        $response = $this->actingAs($admin)
            ->get(route('admin.reportes'));

        $response->assertOk()
            ->assertSee('<dialog class="export-modal" id="exportModal"', false)
            ->assertSee('id="openExportModal"', false)
            ->assertSee('¿En qué formato prefieres descargar?')
            ->assertSee('Excel (.xlsx)')
            ->assertSee('CSV (.csv)')
            ->assertSee('Descargar');
    }
}