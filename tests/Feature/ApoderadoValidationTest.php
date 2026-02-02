<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use App\Models\Declaracion;

class ApoderadoValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_apoderado_requires_at_least_one_legal_document()
    {
        Storage::fake('local');

        // Case 1: Only DUI (Should Fail)
        $response = $this->post(route('declaracion.store'), [
            'nombre_contribuyente' => 'Test Contribuyente',
            'direccion_establecimiento' => 'Test Address',
            'razon_social' => 'Test Corp',
            'nit_dui' => '0614-010101-100-1',
            'nrc' => '123456',
            'distrito_fiscal' => 'La Paz Este',
            'municipio_residencia_fiscal' => 'Zacatecoluca',
            'anio' => '2025',
            'monto_activo' => 1000,
            'correo' => 'test@example.com',
            'archivo_pdf' => UploadedFile::fake()->create('declaracion.pdf', 100),
            'tipo_solicitante' => 'apoderado',
            'archivo_dui_apoderado' => UploadedFile::fake()->create('dui.pdf', 100),
            // Missing poder and autorizacion
        ]);

        $response->assertSessionHasErrors(['archivo_poder', 'archivo_autorizacion']);

        // Case 2: DUI + Poder (Should Success)
        $response = $this->post(route('declaracion.store'), [
            'nombre_contribuyente' => 'Test Contribuyente',
            'direccion_establecimiento' => 'Test Address',
            'razon_social' => 'Test Corp',
            'nit_dui' => '0614-010101-100-1',
            'nrc' => '123456',
            'distrito_fiscal' => 'La Paz Este',
            'municipio_residencia_fiscal' => 'Zacatecoluca',
            'anio' => '2025',
            'monto_activo' => 1000,
            'correo' => 'test@example.com',
            'archivo_pdf' => UploadedFile::fake()->create('declaracion.pdf', 100),
            'tipo_solicitante' => 'apoderado',
            'archivo_dui_apoderado' => UploadedFile::fake()->create('dui.pdf', 100),
            'archivo_poder' => UploadedFile::fake()->create('poder.pdf', 100),
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertStatus(200);

        // Case 3: DUI + Autorizacion (Should Success)
        $response = $this->post(route('declaracion.store'), [
            'nombre_contribuyente' => 'Test Contribuyente',
            'direccion_establecimiento' => 'Test Address',
            'razon_social' => 'Test Corp',
            'nit_dui' => '0614-010101-100-1',
            'nrc' => '123456',
            'distrito_fiscal' => 'La Paz Este',
            'municipio_residencia_fiscal' => 'Zacatecoluca',
            'anio' => '2025',
            'monto_activo' => 1000,
            'correo' => 'test2@example.com',
            'archivo_pdf' => UploadedFile::fake()->create('declaracion.pdf', 100),
            'tipo_solicitante' => 'apoderado',
            'archivo_dui_apoderado' => UploadedFile::fake()->create('dui.pdf', 100),
            'archivo_autorizacion' => UploadedFile::fake()->create('autorizacion.pdf', 100),
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertStatus(200);
    }
}
