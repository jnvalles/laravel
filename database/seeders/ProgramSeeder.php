<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $college = 'College of Computing and Information Technology';

        /*$programs = [
            [
                'id'=> 1,
                'code'    => 'BSIT',
                'name'    => 'Bachelor of Science in Information Technology',
                'college' => $college,
                'slots'   => 120,
            ],
            [
                'id'=> 2,
                'code'    => 'BSCS',
                'name'    => 'Bachelor of Science in Computer Science',
                'college' => $college,
                'slots'   => 80,
            ],
            [
                'id'=> 3,
                'code'    => 'BSN',
                'name'    => 'Bachelor of Science in Nursing',
                'college' => $college,
                'slots'   => 100,
            ],
        ];

        foreach ($programs as $program) {
            Program::updateOrCreate(
                ['code' => $program['code']], 
                $program + ['is_active' => true]
            );
        }*/
        Program::factory()->count(30)->create();
    }
}