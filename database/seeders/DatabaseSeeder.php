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
        // User::factory(10)->create();

        User::factory()->create([
        'nama' => 'Raffi Faza',
        'nim' => '102092400053',
        'prodi' => 'sistem Informasi',
        'email' => 'Raffi@telkomuniversity.ac.id',
        'password' => bcrypt('password'),
        ]);
    }
}