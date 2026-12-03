<?php

namespace Database\Seeders;

use App\Models\Application;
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
        // admin
        User::factory()->admin()->create([
            'name' => 'Admission Officer',
            'email' => 'admin@admission.test',
            'password' => 'password',
        ]);

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // programs
        $this->call(ProgramSeeder::class);

        // 30 applications
        Application::factory()->count(30)->create();
    }
}
