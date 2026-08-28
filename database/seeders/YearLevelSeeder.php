<?php

namespace Database\Seeders;

use App\Models\YearLevel;
use Illuminate\Database\Seeder;

class YearLevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $yearLevels = [
            '1st Year',
            '2nd Year',
            '3rd Year',
            '4th Year',
        ];

        foreach ($yearLevels as $sortOrder => $name) {
            YearLevel::firstOrCreate(['name' => $name], ['sort_order' => $sortOrder + 1]);
        }
    }
}
