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
}