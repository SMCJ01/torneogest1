<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Administrador TorneoGest',
            'email' => 'admin@torneogest.test',
            'telefono' => '962000001',
            'rol' => 'administrador',
            'password' => 'Admin2026*',
        ]);

        User::factory()->create([
            'name' => 'Organizador Demo',
            'email' => 'organizador@torneogest.test',
            'telefono' => '962000002',
            'rol' => 'organizador',
            'password' => 'Organiza2026*',
        ]);

        User::factory()->create([
            'name' => 'Participante Demo',
            'email' => 'participante@torneogest.test',
            'telefono' => '962000003',
            'rol' => 'participante',
            'password' => 'Participa2026*',
        ]);
    }
}
