<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Lee credenciales desde .env o usa valores por defecto
        $email = env('ADMIN_EMAIL', 'admin@lapazeste.gob.sv');
        $password = env('ADMIN_PASSWORD', 'ChangeMe123!');

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => env('ADMIN_NAME', 'Administrador'),
                'password' => Hash::make($password),
                'rol' => 'admin',
            ]
        );

        // Advertencia si se están usando credenciales por defecto
        if ($password === 'ChangeMe123!') {
            echo "\n⚠️  WARNING: Usando contraseña por defecto. ";
            echo "Ejecute 'php artisan admin:change-password' para cambiarla.\n\n";
        }
    }
}
