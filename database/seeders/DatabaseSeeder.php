<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Application;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. One admin account
        User::factory()->admin()->create([
            'name' => 'Admission Officer',
            'email' => 'admin@admission.test',
            'password' => 'password',
        ]);

        // 2. One applicant account that has no application yet
        User::factory()->create([
            'name' => 'Juan Dela Cruz',
            'email' => 'applicant@admission.test',
            'password' => 'password',
        ]);

        // 3. Programs
        $this->call(ProgramSeeder::class);

        // 4. 30 more applicants, each with one application
        Application::factory()->count(30)->create();
    }
}