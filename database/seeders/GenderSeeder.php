<?php

namespace Database\Seeders;

use App\Models\Gender;
use Illuminate\Database\Seeder;

class GenderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['Male', 'Female', 'Other'] as $name) {
            Gender::firstOrCreate(['name' => $name]);
        }
    }
}
