<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminPanelTest extends TestCase
{
    // We don't want to wipe the database since we are testing against existing state/seed data
    // use RefreshDatabase; 

    public function test_public_routes_are_accessible()
    {
        $routes = [
            '/',
            '/declaracion',
            '/tramites',
            '/estados-cuenta',
            '/seguimiento',
            '/comprobante-pago',
            '/login',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
        }
    }

    public function test_admin_routes_require_authentication()
    {
        $routes = [
            '/admin',
            '/admin/declaraciones',
            '/admin/tramites',
            '/admin/estados-cuenta',
            '/admin/usuarios',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertRedirect('/login');
        }
    }

    public function test_admin_can_access_dashboard_and_sections()
    {
        // Create a temporary admin user for testing if one doesn't exist, 
        // or just use the factory. 
        // Since we are running on a persistent DB, let's try to find the standard admin
        // or create a temp one.
        
        $user = User::where('email', 'admin@lapazeste.gob.sv')->first();
        
        if (!$user) {
            $user = User::factory()->create([
                'email' => 'admin_test_'.time().'@lapazeste.gob.sv',
                'rol' => 'admin',
                'password' => bcrypt('password'),
            ]);
        }

        $this->actingAs($user);

        $routes = [
            '/admin',
            '/admin/declaraciones',
            '/admin/tramites', // This was 'admin.tramites' check in web.php
            '/admin/estados-cuenta',
            '/admin/usuarios',
            '/admin/tramites/dashboard',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            if ($response->status() !== 200) {
                echo "Failed route: $route (Status: " . $response->status() . ")\n";
            }
            $response->assertStatus(200);
        }
    }
}
