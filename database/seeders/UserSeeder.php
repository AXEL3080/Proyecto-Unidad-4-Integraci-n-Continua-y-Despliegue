<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Crea los usuarios de prueba: un administrador y usuarios
 * con los roles gerente, vendedor y comprador.
 */

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Administrador (el modelo hashea la contraseña automáticamente)
        User::create([
            'name' => 'Administrador',
            'email' => 'pikegerard795@gmail.com',
            'password' => env('ADMIN_PASSWORD', 'nimda'),
            'role' => User::ROLE_ADMIN,
        ]);

        // 2 gerentes
        foreach (range(1, 2) as $i) {
            User::create([
                'name' => "Gerente {$i}",
                'email' => "gerente{$i}@ecommerce.test",
                'password' => 'password',
                'role' => User::ROLE_MANAGER,
            ]);
        }

        // 6 vendedores (clientes que publican productos)
        foreach (range(1, 6) as $i) {
            User::create([
                'name' => fake()->name(),
                'email' => "vendedor{$i}@ecommerce.test",
                'password' => 'password',
                'role' => User::ROLE_CUSTOMER,
            ]);
        }

        // 10 compradores (clientes que compran)
        foreach (range(1, 10) as $i) {
            User::create([
                'name' => fake()->name(),
                'email' => "comprador{$i}@ecommerce.test",
                'password' => 'password',
                'role' => User::ROLE_CUSTOMER,
            ]);
        }
    }
}
