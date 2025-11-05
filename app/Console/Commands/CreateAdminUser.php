<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CreateAdminUser extends Command
{
    protected $signature = 'admin:create {name?} {email?}';
    protected $description = 'Create an admin user with interactive or argument input';

    public function handle()
    {
        // Obter nome (argumento ou input interativo)
        $name = $this->argument('name') ?: $this->ask('What is the admin name?');

        // Obter email (argumento ou input interativo)
        $email = $this->argument('email') ?: $this->ask('What is the admin email?');

        // Validar email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Invalid email address!');
            return 1;
        }

        // Verificar se já existe
        if (User::where('email', $email)->exists()) {
            $this->error('User with this email already exists!');
            return 1;
        }

        // Obter senha de forma segura (sempre interativo, nunca via argumento)
        $password = $this->secret('What is the admin password?');

        if (strlen($password) < 8) {
            $this->error('Password must be at least 8 characters!');
            return 1;
        }

        // Confirmar senha
        $passwordConfirmation = $this->secret('Confirm password');

        if ($password !== $passwordConfirmation) {
            $this->error('Passwords do not match!');
            return 1;
        }

        // Criar usuário
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => bcrypt($password),
            'email_verified_at' => now(),
            'is_admin' => true,
        ]);

        $this->info('Admin user created successfully!');
        $this->info('Name: ' . $user->name);
        $this->info('Email: ' . $user->email);

        return 0;
    }
}
