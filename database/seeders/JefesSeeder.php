<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class JefesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = Hash::make('123456');

        $users = [
            [
                'email' => 'delegadosubgerenciatributaria@lapazeste.gob.sv',
                'name' => 'Delegado Subgerencia Tributaria',
                'rol' => 'admin',
                'distrito' => null,
            ],
            [
                'email' => 'catastro.delegado@gmail.com',
                'name' => 'Catastro Delegado',
                'rol' => 'admin',
                'distrito' => null,
            ],
            [
                'email' => 'omaralbertoescobartorres7@gmail.com',
                'name' => 'Omar Escobar',
                'rol' => 'admin',
                'distrito' => null,
            ],
            [
                'email' => 'tributaria@lapazeste.gob.sv',
                'name' => 'Tributaria La Paz Este',
                'rol' => 'admin',
                'distrito' => null,
            ],
            // Delegados específicos por distrito
            [
                'email' => 'delegado.sanjuan@lapazeste.gob.sv',
                'name' => 'Delegado San Juan Nonualco',
                'rol' => 'delegado',
                'distrito' => 'San Juan Nonualco',
            ],
            [
                'email' => 'delegado.sanrafael@lapazeste.gob.sv',
                'name' => 'Delegado San Rafael Obrajuelo',
                'rol' => 'delegado',
                'distrito' => 'San Rafael Obrajuelo',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => $password,
                    'rol' => $user['rol'],
                    'distrito' => $user['distrito'],
                ]
            );
        }
        
        echo "Usuarios creados/actualizados exitosamente con roles y distritos.\n";
    }
}

