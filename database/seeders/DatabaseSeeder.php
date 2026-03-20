<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->administrador()->create([
            'name' => 'Admin Ferreteria ALA',
            'email' => 'admin@ferreteriaala.com',
        ]);

        User::factory()->vendedor()->create([
            'name' => 'Vendedor Ferreteria ALA',
            'email' => 'vendedor@ferreteriaala.com',
        ]);

        User::factory()->cliente()->create([
            'name' => 'Cliente Ferreteria ALA',
            'email' => 'cliente@ferreteriaala.com',
        ]);
    }
}
