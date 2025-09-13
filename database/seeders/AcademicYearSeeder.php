<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AcademicYearSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $currentYear = date('Y');
        
        // Create academic years for current and next year
        $academicYears = [
            [
                'year_name' => $currentYear . '-' . ($currentYear + 1),
                'start_date' => $currentYear . '-07-01',
                'end_date' => ($currentYear + 1) . '-06-30',
                'is_active' => true,
                'is_current' => true,
            ],
            [
                'year_name' => ($currentYear + 1) . '-' . ($currentYear + 2),
                'start_date' => ($currentYear + 1) . '-07-01',
                'end_date' => ($currentYear + 2) . '-06-30',
                'is_active' => false,
                'is_current' => false,
            ],
        ];

        foreach ($academicYears as $year) {
            \App\Models\AcademicYear::create($year);
        }
    }
}
