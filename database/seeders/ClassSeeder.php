<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classes = [
            [
                'class_name' => 'Grade 1',
                'section' => 'A',
                'capacity' => 30,
                'academic_year_id' => 1, // First academic year
            ],
            [
                'class_name' => 'Grade 1',
                'section' => 'B',
                'capacity' => 30,
                'academic_year_id' => 1,
            ],
            [
                'class_name' => 'Grade 2',
                'section' => 'A',
                'capacity' => 30,
                'academic_year_id' => 1,
            ],
            [
                'class_name' => 'Grade 2',
                'section' => 'B',
                'capacity' => 30,
                'academic_year_id' => 1,
            ],
            [
                'class_name' => 'Grade 3',
                'section' => 'A',
                'capacity' => 30,
                'academic_year_id' => 1,
            ],
            [
                'class_name' => 'Grade 3',
                'section' => 'B',
                'capacity' => 30,
                'academic_year_id' => 1,
            ],
        ];

        foreach ($classes as $class) {
            \App\Models\Classes::create($class);
        }
    }
}
