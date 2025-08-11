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
        // User::factory(10)->create();

        // Utilisateur personnalisé pour la connexion
        User::create([
            'name' => 'Bardock',
            'email' => 'ekloucorneille03@gmail.com',
            'password' => bcrypt('FOOT9504'),
        ]);
    }
}
