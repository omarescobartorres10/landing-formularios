<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Declaracion;
use App\Models\HistorialDeclaracion;
use App\Enums\EstadoSolicitud;
use App\Mail\EstadoActualizado;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminDeclarationManagementTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function admin_puede_filtrar_declaraciones()
    {
        $user = User::factory()->create();
        
        Declaracion::factory()->create(['estado' => 'Pendiente']);
        Declaracion::factory()->create(['estado' => 'Aprobado']);
        Declaracion::factory()->create(['estado' => 'Pendiente']);

        $response = $this->actingAs($user)->get(route('admin.index', ['estado' => 'Pendiente']));

        $response->assertStatus(200);
        $response->assertViewHas('declaraciones', function ($declaraciones) {
            return $declaraciones->count() === 2;
        });
    }

    /** @test */
    public function admin_puede_buscar_declaraciones()
    {
        $user = User::factory()->create();
        
        Declaracion::factory()->create(['nit_dui' => '12345678-9', 'nombre_contribuyente' => 'Juan']);
        Declaracion::factory()->create(['nit_dui' => '98765432-1', 'nombre_contribuyente' => 'Pedro']);

        $response = $this->actingAs($user)->get(route('admin.index', ['search' => '123456']));

        $response->assertStatus(200);
        $response->assertViewHas('declaraciones', function ($declaraciones) {
            return $declaraciones->count() === 1 && $declaraciones->first()->nombre_contribuyente === 'Juan';
        });
    }

    /** @test */
    public function admin_puede_aprobar_declaracion()
    {
        Mail::fake();
        $user = User::factory()->create();
        $declaracion = Declaracion::factory()->create(['estado' => 'Pendiente', 'correo' => 'test@test.com']);

        $response = $this->actingAs($user)->post(route('admin.status', $declaracion->id), [
            'estado' => 'Aprobado',
            'observaciones' => 'Todo correcto',
        ]);

        $response->assertRedirect();
        
        // Verify DB
        $this->assertDatabaseHas('declaraciones', [
            'id' => $declaracion->id,
            'estado' => 'Aprobado',
            'observaciones' => 'Todo correcto',
        ]);

        // Verify Historial
        $this->assertDatabaseHas('historial_declaraciones', [
            'declaracion_id' => $declaracion->id,
            'estado_nuevo' => 'Aprobado',
            'user_id' => $user->id,
        ]);

        // Verify Email
        Mail::assertSent(EstadoActualizado::class, function ($mail) use ($declaracion) {
            return $mail->declaracion->id === $declaracion->id &&
                   $mail->hasTo('test@test.com');
        });
    }

    /** @test */
    public function fiscalizacion_es_un_estado_intermedio_y_notifica_al_contribuyente()
    {
        Mail::fake();
        $user = User::factory()->create(['rol' => 'admin']);
        $declaracion = Declaracion::factory()->create([
            'estado' => 'en_revision',
            'correo' => 'contribuyente@test.com',
        ]);

        $response = $this->actingAs($user)->patch(route('admin.status', $declaracion->id), [
            'estado' => 'fiscalizacion',
            'observaciones' => 'La declaración pasa a fiscalización.',
        ]);

        $response->assertRedirect();
        $this->actingAs($user)
            ->get(route('admin.index'))
            ->assertOk()
            ->assertSeeInOrder(['En Revisión', 'Fiscalización', 'En Proceso']);
        $this->assertDatabaseHas('declaraciones', [
            'id' => $declaracion->id,
            'estado' => 'fiscalizacion',
        ]);
        $this->assertTrue(EstadoSolicitud::EnRevision->puedeTransicionarA(EstadoSolicitud::Fiscalizacion));
        $this->assertTrue(EstadoSolicitud::Fiscalizacion->puedeTransicionarA(EstadoSolicitud::EnProceso));

        Mail::assertQueued(EstadoActualizado::class, function ($mail) use ($declaracion) {
            return $mail->declaracion->id === $declaracion->id
                && $mail->hasTo('contribuyente@test.com')
                && str_contains($mail->render(), 'FISCALIZACIÓN');
        });
    }

    /** @test */
    public function admin_puede_observar_declaracion_con_archivo_adjunto()
    {
        Mail::fake();
        Storage::fake('public');
        $user = User::factory()->create();
        $declaracion = Declaracion::factory()->create(['estado' => 'Pendiente']);
        $file = UploadedFile::fake()->create('correcciones.pdf', 500, 'application/pdf');

        $response = $this->actingAs($user)->post(route('admin.status', $declaracion->id), [
            'estado' => 'Observado',
            'observaciones' => 'Favor corregir el monto.',
            'archivo_adjunto' => $file,
        ]);

        $response->assertRedirect();

        // Verify DB update
        $this->assertDatabaseHas('declaraciones', [
            'id' => $declaracion->id,
            'estado' => 'Observado',
        ]);

        // Verify Email with attachment logic 
        // Note: Testing attachments in Mailable assertions can be tricky, 
        // usually we trust the controller passed the path to the Mailable.
        Mail::assertSent(EstadoActualizado::class, function ($mail) use ($declaracion) {
            return $mail->declaracion->id === $declaracion->id;
        });

        // Verify File Stored
        // Controller stores in 'adjuntos' disk 'public'
        // $archivoPath = $archivo->storeAs('adjuntos', $nombreArchivo, 'public');
        // We need to check if ANY file exists in adjuntos directory since name is dynamic
        $files = Storage::disk('public')->files('adjuntos');
        $this->assertCount(1, $files);
    }
}
