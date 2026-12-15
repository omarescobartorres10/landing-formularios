<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;
use App\Models\Declaracion;
use App\Mail\DeclaracionRecibida;

class DeclaracionSubmissionTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function el_formulario_de_declaracion_se_carga_correctamente()
    {
        $response = $this->get(route('declaracion.create'));

        $response->assertStatus(200);
        // We verify some specific text to ensure it's the right page
        $response->assertSee('nit_dui'); 
        $response->assertSee('Persona natural');
        $response->assertSee('Persona jurídica');
        $response->assertSee('Nombre del contribuyente/razón social de la empresa');
        $response->assertDontSee('name="nombre_contribuyente"', false);
        $response->assertSeeInOrder(['Nombre Comercial de la Empresa', 'Actividad Económica']);
        $response->assertSee('01111 - Cultivo de cereales excepto arroz y para forrajes');
    }

    /** @test */
    public function no_se_puede_enviar_formulario_vacio()
    {
        $response = $this->post(route('declaracion.store'), []);

        $response->assertSessionHasErrors([
            'razon_social',
            'nombre_comercial',
            'tipo_contribuyente',
            'nit_dui',
            'archivo_pdf'
        ]);
        $response->assertSessionDoesntHaveErrors(['nombre_contribuyente']);
    }

    /** @test */
    public function tipo_contribuyente_solo_acepta_persona_natural_o_juridica()
    {
        $response = $this->post(route('declaracion.store'), [
            'tipo_contribuyente' => 'otra_categoria',
        ]);

        $response->assertSessionHasErrors(['tipo_contribuyente']);
    }

    /** @test */
    public function nombre_comercial_no_acepta_signos_de_puntuacion()
    {
        $response = $this->post(route('declaracion.store'), [
            'nombre_comercial' => 'Café-24',
        ]);

        $response->assertSessionHasErrors(['nombre_comercial']);
    }

    /** @test */
    public function valida_formato_de_archivo_pdf()
    {
        Storage::fake('local'); // The controller uses default disk, likely local or public, code says store('declaraciones') which usually goes to local app/declaraciones

        $file = UploadedFile::fake()->create('documento.txt', 100); // Not PDF

        $response = $this->post(route('declaracion.store'), [
             'razon_social' => 'Juan Perez',
             'archivo_pdf' => $file,
             'municipio_residencia_fiscal' => 'Zacatecoluca', // Valid
             'anio' => 2025,
             'monto_activo' => 100,
             'correo' => 'test@test.com',
        ]);

        $response->assertSessionHasErrors(['archivo_pdf']);
    }

    /** @test */
    public function usuario_puede_enviar_declaracion_correctamente()
    {
        Storage::fake('local'); // Controller: $request->file('archivo_pdf')->store('declaraciones'); defaults to 'local' usually or 'public' depend heavily on config. 
        // Let's assume default behavior.
        Mail::fake();

        $file = UploadedFile::fake()->create('declaracion.pdf', 1000, 'application/pdf');

        $data = [
            'municipio_residencia_fiscal' => 'Zacatecoluca',
            'distrito_fiscal' => 'Zacatecoluca',
            'razon_social' => 'Empresa Ficticia SA de CV',
            'nombre_comercial' => 'Cafetería 24',
            'actividad_economica' => '01111 - Cultivo de cereales excepto arroz y para forrajes',
            'tipo_contribuyente' => 'persona_juridica',
            'direccion_establecimiento' => 'Calle Falsa 123',
            'nit_dui' => '0614-241287-102-5', // Matches regex (\d{4}-\d{6}-\d{3}-\d{1})
            'nrc' => '123456-7',
            'anio' => 2025,
            'monto_activo' => 50000.00,
            'correo' => 'contacto@ficticia.com',
            'correo_confirmation' => 'contacto@ficticia.com',
            'archivo_pdf' => $file,
            'tipo_solicitante' => 'propietario',
        ];

        $response = $this->post(route('declaracion.store'), $data);

        $response->assertRedirect();
        $successUrl = $response->headers->get('Location');
        $this->assertDatabaseCount('declaraciones', 1);

        $this->get($successUrl)
            ->assertStatus(200)
            ->assertViewIs('declaracion.success')
            ->assertViewHas('declaracion');

        $codigoSeguimiento = Declaracion::firstOrFail()->codigo_seguimiento;
        $this->get($successUrl)
            ->assertStatus(200)
            ->assertSee($codigoSeguimiento);
        $this->assertDatabaseCount('declaraciones', 1);

        // Verify Database
        $this->assertDatabaseHas('declaraciones', [
            'nombre_contribuyente' => 'Empresa Ficticia SA de CV',
            'razon_social' => 'Empresa Ficticia SA de CV',
            'tipo_contribuyente' => 'persona_juridica',
            'actividad_economica' => '01111 - Cultivo de cereales excepto arroz y para forrajes',
            'correo' => 'contacto@ficticia.com',
            'estado' => 'Pendiente', // Default
        ]);

        // Verify Storage
        // The file is stored with a hash name in 'declaraciones' folder
        // We can't know the hash name easily, but we can check if *something* is in the directory.
        // Or better, we check the model's attribute.

        // Wait, field name in DB might be different. 
        // Controller: 'correo' => $request->correo
        $declaracion = Declaracion::where('correo', 'contacto@ficticia.com')->first();
        
        $this->assertNotNull($declaracion->archivo_pdf);
        Storage::disk('local')->assertExists($declaracion->archivo_pdf);

        // Verify Email
        Mail::assertSent(DeclaracionRecibida::class, function ($mail) use ($declaracion) {
            return $mail->declaracion->id === $declaracion->id &&
                   $mail->hasTo('contacto@ficticia.com');
        });
    }
}
