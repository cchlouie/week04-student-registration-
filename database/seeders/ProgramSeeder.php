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
        $programs = [
            'BS Computer Science',
            'BS Information Technology',
            'BS Information Systems',
            'Associate in Computer Technology',
        ];

        foreach ($programs as $name) {
            Program::firstOrCreate(['name' => $name]);
        }
    }
}
