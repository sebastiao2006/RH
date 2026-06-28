<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Cria o utilizador inicial para o primeiro acesso.
     *
     * Login inicial:
     *   Email   : admin@sistema.local
     *   Password: Admin@1234
     *
     * Após o primeiro login será obrigado a alterar os dados.
     */
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'admin@sistema.local'],
            [
                'name'           => 'Administrador',
                'password'       => Hash::make('Admin@1234'),
                'is_first_login' => true,
            ]
        );
    }
}
