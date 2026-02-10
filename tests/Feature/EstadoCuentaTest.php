<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\EstadoCuenta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EstadoCuentaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Crear usuario admin para tests
        $this->admin = User::factory()->create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'rol' => 'admin',
        ]);
        
        // Crear usuario delegado
        $this->delegado = User::factory()->create([
            'name' => 'Delegado Test',
            'email' => 'delegado@test.com',
            'password' => bcrypt('password'),
            'rol' => 'delegado',
            'distrito' => 'San Rafael Obrajuelo',
        ]);
        
        Storage::fake('public');
    }

    /** @test */
    public function test_puede_ver_formulario_estados_cuenta()
    {
        $response = $this->get(route('estados-cuenta.create'));
        
        $response->assertStatus(200);
        $response->assertSee('Estados de Cuenta en Línea');
    }

    /** @test */
    public function test_puede_enviar_solicitud_empresa_sin_matricula()
    {
        $data = [
            'tipo_consulta' => 'empresa',
            'distrito' => 'San Rafael Obrajuelo',
            'nombre_contribuyente' => 'Test Empresa SRL',
            'tipo_persona' => 'propietario',
            'direccion' => 'Calle Test 123',
            'denominacion_comercial' => 'Test Comercial',
            'nit_dui' => '0614-200501-015-0',
            'correo' => 'empresa@test.com',
            // matricula_inmueble NO se envía (opcional para empresa)
        ];

        $response = $this->post(route('estados-cuenta.store'), $data);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('estados_cuenta', [
            'tipo_consulta' => 'empresa',
            'correo' => 'empresa@test.com',
            'matricula_inmueble' => null, // Debe ser null
        ]);
    }

    /** @test */
    public function test_puede_enviar_solicitud_empresa_con_matricula()
    {
        $data = [
            'tipo_consulta' => 'empresa',
            'distrito' => 'San Rafael Obrajuelo',
            'nombre_contribuyente' => 'Test Empresa SRL',
            'tipo_persona' => 'propietario',
            'direccion' => 'Calle Test 123',
            'denominacion_comercial' => 'Test Comercial',
            'nit_dui' => '0614-200501-015-0',
            'matricula_inmueble' => 'MAT-2024-001', // Opcional pero se provee
            'correo' => 'empresa@test.com',
        ];

        $response = $this->post(route('estados-cuenta.store'), $data);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('estados_cuenta', [
            'tipo_consulta' => 'empresa',
            'matricula_inmueble' => 'MAT-2024-001', // Debe guardarse
        ]);
    }

    /** @test */
    public function test_solicitud_inmueble_requiere_matricula()
    {
        $data = [
            'tipo_consulta' => 'inmueble',
            'distrito' => 'San Rafael Obrajuelo',
            'nombre_propietario' => 'Juan Pérez',
            'dui_nit' => '01234567-8',
            'direccion_inmueble' => 'Colonia Las Flores #456',
            'correo' => 'juan@test.com',
            // matricula_inmueble NO se envía (obligatorio para inmueble)
        ];

        $response = $this->post(route('estados-cuenta.store'), $data);

        $response->assertSessionHasErrors('matricula_inmueble');
    }

    /** @test */
    public function test_puede_enviar_solicitud_inmueble_con_matricula()
    {
        $data = [
            'tipo_consulta' => 'inmueble',
            'distrito' => 'San Rafael Obrajuelo',
            'nombre_propietario' => 'Juan Pérez',
            'dui_nit' => '01234567-8',
            'direccion_inmueble' => 'Colonia Las Flores #456',
            'matricula_inmueble' => 'CNR-2024-12345',
            'correo' => 'juan@test.com',
        ];

        $response = $this->post(route('estados-cuenta.store'), $data);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('estados_cuenta', [
            'tipo_consulta' => 'inmueble',
            'matricula_inmueble' => 'CNR-2024-12345',
        ]);
    }

    /** @test */
    public function test_apoderado_empresa_requiere_archivo_dui()
    {
        $data = [
            'tipo_consulta' => 'empresa',
            'distrito' => 'San Rafael Obrajuelo',
            'nombre_contribuyente' => 'Test Empresa SRL',
            'tipo_persona' => 'apoderado', // Apoderado requiere DUI
            'direccion' => 'Calle Test 123',
            'denominacion_comercial' => 'Test Comercial',
            'nit_dui' => '0614-200501-015-0',
            'correo' => 'empresa@test.com',
            // No se envía archivo_dui (requerido para apoderado)
        ];

        $response = $this->post(route('estados-cuenta.store'), $data);

        $response->assertSessionHasErrors('archivo_dui');
    }

    /** @test */
    public function test_apoderado_empresa_puede_enviar_con_archivos()
    {
        $data = [
            'tipo_consulta' => 'empresa',
            'distrito' => 'San Rafael Obrajuelo',
            'nombre_contribuyente' => 'Test Empresa SRL',
            'tipo_persona' => 'apoderado',
            'direccion' => 'Calle Test 123',
            'denominacion_comercial' => 'Test Comercial',
            'nit_dui' => '0614-200501-015-0',
            'correo' => 'empresa@test.com',
            'archivo_dui' => UploadedFile::fake()->create('dui.pdf', 1024),
            'archivo_poder' => UploadedFile::fake()->create('poder.pdf', 1024),
        ];

        $response = $this->post(route('estados-cuenta.store'), $data);

        $response->assertSessionHas('success');
        
        $estadoCuenta = EstadoCuenta::latest()->first();
        $this->assertNotNull($estadoCuenta->archivo_dui);
        $this->assertNotNull($estadoCuenta->archivo_poder);
    }

    /** @test */
    public function test_admin_puede_ver_panel_estados_cuenta()
    {
        $this->actingAs($this->admin);

        $response = $this->get(route('admin.estados-cuenta'));

        $response->assertStatus(200);
        $response->assertSee('Estados de Cuenta');
    }

    /** @test */
    public function test_delegado_solo_ve_su_distrito()
    {
        // Crear solicitudes en diferentes distritos
        EstadoCuenta::factory()->create([
            'distrito' => 'San Rafael Obrajuelo',
            'correo' => 'test1@example.com',
        ]);
        
        EstadoCuenta::factory()->create([
            'distrito' => 'San Juan Nonualco',
            'correo' => 'test2@example.com',
        ]);

        $this->actingAs($this->delegado); // Distrito: San Rafael Obrajuelo

        $response = $this->get(route('admin.estados-cuenta'));

        $response->assertStatus(200);
        $response->assertSee('test1@example.com'); // Su distrito
        $response->assertDontSee('test2@example.com'); // Otro distrito
    }

    /** @test */
    public function test_admin_puede_actualizar_estado()
    {
        $this->actingAs($this->admin);

        $estadoCuenta = EstadoCuenta::factory()->create([
            'estado' => 'pendiente',
        ]);

        $response = $this->patch(route('admin.estados-cuenta.update-status', $estadoCuenta->id), [
            'estado' => 'completado',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('estados_cuenta', [
            'id' => $estadoCuenta->id,
            'estado' => 'completado',
        ]);
    }

    /** @test */
    public function test_delegado_no_puede_modificar_otro_distrito()
    {
        $this->actingAs($this->delegado); // Distrito: San Rafael Obrajuelo

        $estadoCuenta = EstadoCuenta::factory()->create([
            'distrito' => 'San Juan Nonualco', // Otro distrito
        ]);

        $response = $this->patch(route('admin.estados-cuenta.update-status', $estadoCuenta->id), [
            'estado' => 'completado',
        ]);

        $response->assertStatus(403); // Forbidden
    }

    /** @test */
    public function test_filtros_en_panel_admin_funcionan()
    {
        $this->actingAs($this->admin);

        EstadoCuenta::factory()->create([
            'tipo_consulta' => 'empresa',
            'estado' => 'pendiente',
        ]);
        
        EstadoCuenta::factory()->create([
            'tipo_consulta' => 'inmueble',
            'estado' => 'completado',
        ]);

        // Filtrar por tipo
        $response = $this->get(route('admin.estados-cuenta', ['tipo' => 'empresa']));
        $response->assertStatus(200);

        // Filtrar por estado
        $response = $this->get(route('admin.estados-cuenta', ['estado' => 'pendiente']));
        $response->assertStatus(200);
    }

    /** @test */
    public function test_busqueda_funciona_correctamente()
    {
        $this->actingAs($this->admin);

        EstadoCuenta::factory()->create([
            'codigo_seguimiento' => 'EC-2024-00001',
            'nombre_contribuyente' => 'Empresa Especial',
        ]);

        $response = $this->get(route('admin.estados-cuenta', ['buscar' => 'Especial']));
        
        $response->assertStatus(200);
        $response->assertSee('Empresa Especial');
    }
}
