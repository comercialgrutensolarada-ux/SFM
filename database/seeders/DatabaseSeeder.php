<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Cria o utilizador administrador
        User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@gmail.com',
        ]);

        // Adiciona a chamada para o Seeder dos Serviços
        $this->call([
            ServiceSeeder::class,
        ]);
    }
}