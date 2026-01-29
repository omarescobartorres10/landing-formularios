<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ChangeAdminPassword extends Command
{
    protected $signature = 'admin:change-password';
    protected $description = 'Cambiar la contraseña del administrador de forma segura';

    public function handle()
    {
        $this->info('==============================================');
        $this->info('  CAMBIO DE CONTRASEÑA DE ADMINISTRADOR');
        $this->info('==============================================');
        $this->newLine();

        // Solicitar email del admin
        $email = $this->ask('Email del administrador', env('ADMIN_EMAIL', 'admin@lapazeste.gob.sv'));

        // Buscar usuario
        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error("❌ No se encontró un usuario con el email: {$email}");
            
            if ($this->confirm('¿Desea crear un nuevo usuario administrador?', true)) {
                return $this->createAdmin($email);
            }
            
            return 1;
        }

        // Solicitar nueva contraseña
        $this->warn('La contraseña debe tener:');
        $this->line('  • Mínimo 8 caracteres');
        $this->line('  • Al menos una mayúscula');
        $this->line('  • Al menos un número');
        $this->newLine();

        $password = $this->secret('Nueva contraseña');
        $passwordConfirmation = $this->secret('Confirmar contraseña');

        // Validar contraseña
        $validator = Validator::make([
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
        ], [
            'password' => [
                'required',
                'min:8',
                'confirmed',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
            ],
        ], [
            'password.min' => 'La contraseña debe tener al menos 8 caracteres',
            'password.confirmed' => 'Las contraseñas no coinciden',
            'password.regex' => 'La contraseña debe contener al menos una mayúscula y un número',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error("❌ {$error}");
            }
            return 1;
        }

        // Cambiar contraseña
        $user->password = Hash::make($password);
        $user->save();

        $this->newLine();
        $this->info('✅ Contraseña cambiada exitosamente!');
        $this->info("Usuario: {$user->email}");
        $this->newLine();
        
        $this->warn('⚠️  IMPORTANTE:');
        $this->line('  • Guarde esta contraseña en un lugar seguro');
        $this->line('  • No la comparta con nadie');
        $this->line('  • Cambie las credenciales en .env si es necesario');
        $this->newLine();

        return 0;
    }

    private function createAdmin($email)
    {
        $this->info('Creando nuevo usuario administrador...');
        
        $name = $this->ask('Nombre completo', 'Administrador');
        $password = $this->secret('Contraseña');
        $passwordConfirmation = $this->secret('Confirmar contraseña');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
        ], [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => [
                'required',
                'min:8',
                'confirmed',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
            ],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error("❌ {$error}");
            }
            return 1;
        }

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
        ]);

        $this->newLine();
        $this->info('✅ Usuario administrador creado exitosamente!');
        $this->info("Email: {$user->email}");
        $this->newLine();

        return 0;
    }
}
