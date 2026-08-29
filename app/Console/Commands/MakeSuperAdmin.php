<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class MakeSuperAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:make-super-admin';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Crea (o promueve) un usuario superadmin de la plataforma, sin empresa asociada';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = $this->ask('Email del superadmin');

        $validator = Validator::make(['email' => $email], ['email' => ['required', 'email']]);

        if ($validator->fails()) {
            $this->error('Email inválido.');

            return self::FAILURE;
        }

        $user = User::where('email', $email)->first();

        if ($user) {
            $user->update(['is_superadmin' => true]);
            $this->info("Usuario existente '{$email}' promovido a superadmin.");

            return self::SUCCESS;
        }

        $name = $this->ask('Nombre completo');
        $password = $this->secret('Contraseña');

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'company_id' => null,
            'is_superadmin' => true,
        ]);

        $this->info("Superadmin '{$email}' creado correctamente.");

        return self::SUCCESS;
    }
}
